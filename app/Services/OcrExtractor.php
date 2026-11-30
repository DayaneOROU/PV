<?php

namespace App\Services;

use App\Models\Etudiant;
use RuntimeException;
use thiagoalessio\TesseractOCR\TesseractOCR;

/**
 * Extraction des matricules depuis un PDF de PV.
 *
 * Choix mesurés sur un banc d'essai (scan dégradé + matricules réels) :
 *  - deux passes Tesseract (psm 3 « auto » et psm 11 « texte épars ») : les tableaux
 *    sont mieux découpés en psm 11, le texte courant en psm 3 ;
 *  - whitelist de chiffres uniquement sur la page entière = à proscrire (transforme
 *    les lettres en chiffres et noie le résultat) ;
 *  - nettoyage par mot + levée des confusions O/0, I/1, S/5… puis rapprochement
 *    avec le répertoire des étudiants (distance de Levenshtein).
 */
class OcrExtractor
{
    /** Caractères que Tesseract confond couramment avec des chiffres. */
    private const CONFUSIONS = [
        'O' => '0', 'o' => '0', 'Q' => '0', 'D' => '0',
        'I' => '1', 'i' => '1', 'l' => '1', 'L' => '1', '|' => '1', '!' => '1',
        'Z' => '2', 'z' => '2', 'S' => '5', 's' => '5',
        'G' => '6', 'b' => '6', 'T' => '7', 'B' => '8', 'g' => '9', 'q' => '9',
    ];

    /** Modes de segmentation Tesseract utilisés pour chaque page. */
    private const MODES = [3, 11];

    public function __construct(
        private readonly string $ghostscript = '"C:\Program Files\gs\gs10.08.0\bin\gswin64c.exe"',
        private readonly int $dpi = 300,
    ) {
    }

    /**
     * @return array{texte: string, matricules: array<string, array{page: int, confiance: float, etudiant_id: int|null}>}
     */
    public function analyser(string $pdfPath, string $prefixeImages): array
    {
        $images = $this->convertir($pdfPath, $prefixeImages);

        $reference = Etudiant::pluck('id', 'matricule')->all();

        $texteComplet = '';
        $candidats = [];

        foreach ($images as $index => $image) {
            $page = $index + 1;
            $candidatsPage = [];

            foreach (self::MODES as $rang => $psm) {
                $texte = $this->lire($image, $psm);

                // Le texte lisible provient de la première passe (mise en page naturelle).
                if ($rang === 0) {
                    $texteComplet .= "\n--- Page {$page} ---\n" . $texte;
                }

                foreach ($this->matriculesDe($texte) as $candidat) {
                    $candidatsPage[$candidat] = true;
                }
            }

            foreach (array_keys($candidatsPage) as $candidat) {
                if (! isset($candidats[$candidat])) {
                    $candidats[$candidat] = ['page' => $page, 'passes' => 1];
                } else {
                    $candidats[$candidat]['passes']++;
                }
            }

            unlink($image);
        }

        return [
            'texte' => $texteComplet,
            'matricules' => $this->rapprocher($candidats, $reference),
        ];
    }

    /** @return list<string> chemins des pages converties */
    private function convertir(string $pdfPath, string $prefixe): array
    {
        $commande = $this->ghostscript
            . ' -dNOSAFER -sDEVICE=pnggray -r' . $this->dpi
            . ' -dTextAlphaBits=4 -dGraphicsAlphaBits=4'
            . ' -o "' . $prefixe . '%d.png"'
            . ' "' . $pdfPath . '" 2>&1';

        exec($commande, $sortie, $codeRetour);

        if ($codeRetour !== 0) {
            throw new RuntimeException("Ghostscript a échoué (code {$codeRetour}).", $codeRetour);
        }

        $images = glob($prefixe . '*.png') ?: [];

        if ($images === []) {
            throw new RuntimeException("Aucune page n'a pu être générée depuis le PDF.");
        }

        sort($images, SORT_NATURAL);

        return $images;
    }

    private function lire(string $image, int $psm): string
    {
        return (new TesseractOCR($image))
            ->lang('fra')
            ->psm($psm)
            ->run();
    }

    /**
     * Candidats d'une page : un mot de 6 à 10 caractères majoritairement chiffrés,
     * ou deux mots numériques collés (« 1212 3100 »).
     *
     * @return list<string>
     */
    public function matriculesDe(string $texte): array
    {
        $trouves = [];

        foreach (preg_split('/\R/u', $texte) as $ligne) {
            $mots = preg_split('/\s+/u', trim($ligne)) ?: [];

            foreach ($mots as $mot) {
                if ($candidat = $this->motCandidat($mot)) {
                    $trouves[$candidat] = true;
                }
            }

            $nombre = count($mots);

            for ($i = 0; $i < $nombre - 1; $i++) {
                if (preg_match('/^\d{2,6}$/', $mots[$i]) && preg_match('/^\d{2,6}$/', $mots[$i + 1])) {
                    $colle = $mots[$i] . $mots[$i + 1];

                    if (preg_match('/^\d{6,10}$/', $colle)) {
                        $trouves[$colle] = true;
                    }
                }
            }
        }

        return array_keys($trouves);
    }

    private function motCandidat(string $mot): ?string
    {
        $propre = preg_replace('/^[\s.,;:()\[\]\/\-]+|[\s.,;:()\[\]\/\-]+$/u', '', $mot);

        if (! preg_match('/^[\dOoQDIilL|!ZzSsGgbTBq]{6,10}$/u', $propre)) {
            return null;
        }

        $chiffres = preg_match_all('/\d/', $propre);

        // Sans majorité de chiffres, on risquerait de transformer un nom en matricule.
        if ($chiffres / strlen($propre) < 0.6) {
            return null;
        }

        $normalise = strtr($propre, self::CONFUSIONS);

        return preg_match('/^\d{6,10}$/', $normalise) ? $normalise : null;
    }

    /**
     * Rapproche les candidats du répertoire : exact, puis à une faute de frappe près.
     *
     * Un candidat inconnu du répertoire n'est conservé que s'il a été lu par les deux
     * passes : c'est un bon filtre à bruit (le bruit ne se répète pas à l'identique).
     *
     * @param  array<string, array{page: int, passes: int}>  $candidats
     * @param  array<string, int>  $reference  matricule => id étudiant
     * @return array<string, array{page: int, confiance: float, etudiant_id: int|null}>
     */
    private function rapprocher(array $candidats, array $reference): array
    {
        $resultat = [];

        foreach ($candidats as $candidat => $donnees) {
            $candidat = (string) $candidat;
            $page = $donnees['page'];

            if (isset($reference[$candidat])) {
                $resultat[$candidat] = ['page' => $page, 'confiance' => 1.0, 'etudiant_id' => $reference[$candidat]];
                continue;
            }

            $meilleur = null;
            $distanceMin = PHP_INT_MAX;

            foreach ($reference as $matricule => $id) {
                $matricule = (string) $matricule;

                if (abs(strlen($matricule) - strlen($candidat)) > 1) {
                    continue;
                }

                $distance = levenshtein($candidat, $matricule);

                if ($distance < $distanceMin) {
                    $distanceMin = $distance;
                    $meilleur = $matricule;
                }
            }

            if ($meilleur !== null && $distanceMin <= 1) {
                $resultat[$meilleur] = ['page' => $page, 'confiance' => 0.85, 'etudiant_id' => $reference[$meilleur]];
            } elseif ($donnees['passes'] >= count(self::MODES)) {
                $resultat[$candidat] = ['page' => $page, 'confiance' => 0.4, 'etudiant_id' => null];
            }
        }

        return $resultat;
    }
}
