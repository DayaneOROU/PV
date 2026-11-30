# Module OCR des Procès-Verbaux — Documentation technique

**Application** : gestion des procès-verbaux de délibération (ENEAM)
**Stack** : Laravel 13 · PHP 8.3.30 · MySQL 8 (base `pv`) · Tesseract OCR 5.5.3 · Ghostscript 10.08.0
**Dernière mise à jour** : 30 novembre 2026

---

## Résumé exécutif

Le module OCR transforme un **PV au format PDF** (souvent un scan) en **données
interrogeables** : la liste des matricules des étudiants qui figurent dans ce PV, chaque
matricule étant rattaché à un étudiant du répertoire officiel.

Autrement dit, après l'import d'un PDF, l'application sait répondre automatiquement à
deux questions :

1. *« Quels étudiants apparaissent dans ce PV ? »*
2. *« Dans quels PV apparaît l'étudiant X ? »*

Le résultat mesuré sur un PV réel de l'école (GRH, niveau 1) :

| | Ancienne version | Version actuelle |
|---|---|---|
| Matricules lus | 41 | 53 |
| Dont vrais étudiants du répertoire | **9** | **50** |
| Dont bruit (chiffres sans étudiant) | 32 | **3** (désormais rejetés, donc 0 en base) |

---

## 1. Vue d'ensemble du fonctionnement

```
                      ┌──────────────────────────────────────────────┐
   Agent importe      │  PDF stocké dans storage/app/public/pvs/     │
   un PV (upload)  ──▶│  + ligne créée dans la table `pvs`           │
                      └──────────────────┬───────────────────────────┘
                                         │  clic « Lancer la transcription »
                                         ▼
                      ┌──────────────────────────────────────────────┐
                      │ POST /pvs/{pv}/ocr  →  PvController@lancerOcr│
                      │ statut = « en_attente » + job mis en file     │
                      └──────────────────┬───────────────────────────┘
                                         │  file d'attente (table `jobs`)
                                         ▼
                      ┌──────────────────────────────────────────────┐
                      │ php artisan queue:work  →  ProcessOcrJob      │
                      │ statut = « en_cours »                         │
                      └──────────────────┬───────────────────────────┘
                                         ▼
   ┌──────────────────────────────────────────────────────────────────────────┐
   │  OcrExtractor::analyser()                                                │
   │                                                                          │
   │  1. Ghostscript : PDF ──▶ PNG (300 dpi, niveaux de gris)                 │
   │  2. Tesseract passe A (--psm 3, langue fra)  ──┐                         │
   │     Tesseract passe B (--psm 11, langue fra) ──┤─▶ texte des pages       │
   │  3. Extraction des candidats (mots 6–10 caractères majoritairement       │
   │     chiffrés, levée des confusions O/0, I/1, S/5…)                       │
   │  4. Rapprochement avec la table `etudiants` (exact puis Levenshtein ≤ 1) │
   │  5. Filtre : un candidat inconnu n'est gardé que s'il est lu 2 fois      │
   └──────────────────────────────────┬───────────────────────────────────────┘
                                      ▼
                      ┌──────────────────────────────────────────────┐
                      │ Écriture en base :                           │
                      │  pv_ocr            → texte brut + statut     │
                      │  pv_ocr_matricules → 1 ligne par matricule   │
                      │                      vérifié (etudiant_id)   │
                      │ suppression des PNG temporaires              │
                      │ statut = « termine »                         │
                      └──────────────────────────────────────────────┘
                                      ▼
                      ┌──────────────────────────────────────────────┐
                      │ Exploitation : fiche PV, fiches étudiants,   │
                      │ recherche par matricule/nom, statistiques    │
                      └──────────────────────────────────────────────┘
```

**Fichiers du module** (tous les chemins sont relatifs à la racine du projet) :

| Fichier | Rôle |
|---|---|
| `app/Services/OcrExtractor.php` | Cœur du module : conversion, lecture, extraction, rapprochement |
| `app/Jobs/ProcessOcrJob.php` | Tâche de fond : statuts, écriture en base, nettoyage |
| `app/Http/Controllers/PvController.php` (`lancerOcr`, `recherche`) | Déclenchement et recherche |
| `app/Models/PvOcr.php`, `app/Models/PvOcrMatricule.php`, `app/Models/Etudiant.php` | Modèles Eloquent |
| `database/seeders/EtudiantSeeder.php` + `etudiants_a_importer.csv` | Import du répertoire (199 étudiants) |
| `resources/views/pvs/show.blade.php` | Affichage du résultat de la transcription |
| `resources/views/pvs/recherche.blade.php` | Page « Recherche PV » |

---

## 2. Installation des prérequis

### 2.1 PHP et Laravel

```bash
php -v        # PHP 8.3.30 attendu
composer -V
cd "C:/Cour L3/FRAMEWORK  LARAVEL/PV"
composer install
```

### 2.2 Tesseract OCR (le moteur de reconnaissance de caractères)

Tesseract est le logiciel libre (maintenu par Google) qui « lit » le texte contenu dans
une image.

**Installation sous Windows**

1. Télécharger l'installateur maintenu pour Windows :
   <https://github.com/UB-Mannheim/tesseract/wiki>
2. Lancer l'installateur. **Point crucial** : à l'écran « Choose Components », cocher la
   langue **French** (elle sera écrite dans `tessdata/fra.traineddata`). Sans ce fichier,
   Tesseract ne reconnaît pas les accents (`é`, `è`, `à`) et produit des erreurs en cascade.
3. Laisser le chemin d'installation par défaut : `C:\Program Files\Tesseract-OCR\`.
4. Cocher « Add to PATH » si l'option est proposée.

**Vérification**

```bash
"C:/Program Files/Tesseract-OCR/tesseract.exe" --version
# tesseract v5.5.3.20260724
#  leptonica-1.87.0

"C:/Program Files/Tesseract-OCR/tesseract.exe" --list-langs
# List of available languages in "C:\Program Files\Tesseract-OCR/tessdata/" (3):
# eng
# fra        <-- indispensable
# osd
```

Si `fra` manque :

```bash
# télécharger uniquement le modèle français (rapide et suffisant)
curl -L -o "C:/Program Files/Tesseract-OCR/tessdata/fra.traineddata" \
  https://github.com/tesseract-ocr/tessdata_fast/raw/main/fra.traineddata
```

> Le paquet PHP `thiagoalessio/tesseract_ocr` appelle simplement la commande `tesseract`.
> Si le dossier n'est pas dans le `PATH`, on peut forcer le chemin dans le code avec
> `->executable('C:\Program Files\Tesseract-OCR\tesseract.exe')`.

### 2.3 Ghostscript (conversion PDF → image)

Tesseract ne sait lire que des **images**. Ghostscript sert donc à « rasteriser » le PDF :
transformer chaque page en une image que Tesseract peut analyser.

**Installation** : <https://www.ghostscript.com/releases/gsdnld.html> (version 10.08.0,
installateur 64 bits), chemin par défaut `C:\Program Files\gs\gs10.08.0\`.

```bash
"C:/Program Files/gs/gs10.08.0/bin/gswin64c.exe" --version
# 10.08.0
```

Le chemin est paramétrable en un seul endroit : le constructeur de
`app/Services/OcrExtractor.php`.

```php
public function __construct(
    private readonly string $ghostscript = '"C:\Program Files\gs\gs10.08.0\bin\gswin64c.exe"',
    private readonly int $dpi = 300,
) {}
```

### 2.4 Le pont PHP ↔ Tesseract

```bash
composer require thiagoalessio/tesseract_ocr
```

Cette bibliothèque ne fait qu'emballer l'appel système ; elle fournit une API fluide :

```php
(new TesseractOCR($cheminImage))
    ->lang('fra')     // langue française
    ->psm(3)          // mode de segmentation
    ->run();          // renvoie le texte détecté
```

### 2.5 Configuration de l'application

Fichier `.env` :

```ini
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_DATABASE=pv
QUEUE_CONNECTION=database      # les traitements OCR passent par une file d'attente
```

Deux commandes d'installation uniques :

```bash
php artisan storage:link       # rend les PDF accessibles sur /storage/...
php artisan migrate            # crée pvs, pv_ocr, pv_ocr_matricules, etudiants, ...
php artisan db:seed --class=EtudiantSeeder   # charge le répertoire des étudiants
```

---

## 3. La base de données

Trois tables suffisent. Les voici avec leurs colonnes réelles
(`SHOW COLUMNS FROM ...`).

### 3.1 `etudiants` — le répertoire officiel

| Colonne | Type | Rôle |
|---|---|---|
| `id` | bigint unsigned, PK | identifiant interne |
| `matricule` | varchar(255), **unique** | numéro officiel de l'étudiant (clé de rapprochement) |
| `nom` | varchar(255) | nom de famille |
| `prenoms` | varchar(255) | prénoms |
| `date_naissance` | date, null | facultatif |
| `sexe` | enum('M','F'), null | facultatif |
| `filiere_id` | FK → `filieres`, null | filière d'inscription |
| `created_at`, `updated_at` | timestamps | — |

C'est la **référence de vérité** : tout matricule lu par l'OCR est confronté à cette table.

### 3.2 `pv_ocr` — l'état de la transcription d'un PV

| Colonne | Type | Rôle |
|---|---|---|
| `id` | bigint unsigned, PK | — |
| `pv_id` | FK → `pvs` | un PV = au plus une transcription |
| `statut` | enum(`en_attente`,`en_cours`,`termine`,`echoue`) | état affiché sur la fiche |
| `texte_brut` | text, null | texte complet produit par Tesseract (archive lisible) |
| `traite_le` | datetime, null | date de fin de traitement |
| `created_at`, `updated_at` | timestamps | — |

Le cycle est strictement linéaire : `en_attente` → `en_cours` → `termine` (ou `echoue`).
C'est cette colonne que la fiche PV utilise pour afficher la bonne icône et le bon
message.

### 3.3 `pv_ocr_matricules` — le résultat exploitable

| Colonne | Type | Rôle |
|---|---|---|
| `id` | bigint unsigned, PK | — |
| `pv_ocr_id` | FK → `pv_ocr` | rattachement à la transcription |
| `matricule` | varchar(255) | matricule tel qu'il a été retenu après rapprochement |
| `etudiant_id` | FK → `etudiants`, **null** | étudiant reconnu, ou `NULL` si inconnu |
| `page` | int, null | page du PDF où le matricule a été lu |
| `confiance` | double, null | 1.0 = exact, 0.85 = à une faute de frappe près, 0.4 = inconnu |
| `valide` | tinyint(1) | vrai quand le matricule correspond exactement au répertoire |
| `created_at`, `updated_at` | timestamps | — |

**Relations Eloquent**

```php
// app/Models/Pv.php
public function ocr()      { return $this->hasOne(PvOcr::class); }

// app/Models/PvOcr.php
public function matricules() { return $this->hasMany(PvOcrMatricule::class); }

// app/Models/Etudiant.php
public function matricules() { return $this->hasMany(PvOcrMatricule::class); }
```

C'est la chaîne `Pv → ocr → matricules` qui rend possible la recherche :

```php
Pv::whereHas('ocr.matricules', fn ($q) => $q->where('matricule', 'like', "%{$q1}%"))->get();
```

### 3.4 Pourquoi une table séparée plutôt qu'une colonne dans `pvs` ?

Parce qu'un PV contient **plusieurs** matricules (50 dans notre exemple) et qu'un même
matricule apparaît dans **plusieurs** PV : c'est une relation plusieurs-à-plusieurs, donc
une table de jointure. Cette structure permet la requête inverse — *« tous les PV d'un
étudiant »* — sans parcourir ni relire les PDF.

---

## 4. Le répertoire des étudiants (donnée d'entrée indispensable)

L'OCR seul ne peut pas décider si une suite de chiffres est un vrai matricule ou un
artefact. Il faut donc un **répertoire de référence**. Celui-ci est fourni par
l'administration des scolarités sous forme de CSV.

**Fichier** : `database/seeders/etudiants_a_importer.csv` (UTF-8, séparateur `;`)

```csv
matricule;nom;prenoms;filiere;niveau;groupe;annee_academique
12009171;IDOHOU;Axel;GFC;L1;A;2026-2027
...
```

**Import** : `database/seeders/EtudiantSeeder.php`

```bash
php artisan db:seed --class=EtudiantSeeder
```

Le seeder :

1. lit le CSV ligne par ligne (`fgetcsv($handle, 0, ';')`) ;
2. ignore la ligne d'en-tête ;
3. convertit le libellé de filière en code interne (`GRH`, `STAT`, `IG`, `GFC`) ;
4. fait un `updateOrInsert` sur le matricule — donc **rejouable sans doublon** ;
5. remplit `etudiants.matricule`, `nom`, `prenoms`, `filiere_id`.

Résultat mesuré : **199 étudiants** en base, répartis en STAT (52), IG (50), GRH (50),
GFC (47).

> Le CSV contient aussi `niveau`, `groupe` et `annee_academique`, volontairement non
> stockés : ces informations sont portées par le PV lui-même (filière + niveau + classe +
> année), et les dupliquer sur l'étudiant créerait des contradictions.

---

## 5. Le pipeline OCR, étape par étape

### Étape 1 — Le déclenchement

`routes/web.php` :

```php
Route::post('/pvs/{pv}/ocr', [PvController::class, 'lancerOcr'])->name('pvs.ocr');
```

`app/Http/Controllers/PvController.php` :

```php
public function lancerOcr(Pv $pv)
{
    // Statut visible immédiatement, avant même que le worker ne prenne le job.
    $pv->ocr()->updateOrCreate(
        ['pv_id' => $pv->id],
        ['statut' => 'en_attente']
    );

    ProcessOcrJob::dispatch($pv);

    return redirect()->back()->with('success', 'La transcription a été lancée en arrière-plan');
}
```

Deux points importants :

- le statut est écrit **tout de suite** (`en_attente`) : l'utilisateur voit que sa demande
  est prise en compte, même si le worker est occupé ;
- la réponse HTTP est immédiate : on ne bloque pas la navigation pendant une minute.

### Étape 2 — La file d'attente

`QUEUE_CONNECTION=database` : le job est stocké dans la table `jobs`, puis consommé par un
processus séparé.

```bash
php artisan queue:work          # démarre le travailleur
php artisan queue:restart       # OBLIGATOIRE après toute modification du code du job
```

> ⚠️ **Piège rencontré et documenté** : un `queue:work` déjà lancé garde les classes PHP
> en mémoire. Après un changement dans `ProcessOcrJob` ou `OcrExtractor`, il continue
> d'exécuter l'**ancienne** version. C'est exactement ce qui a produit un résultat
> incohérent (41 matricules au lieu de 53) : le `queue:restart` manquait.

Le job déclare un délai généreux, car un PV de 30 pages peut demander plusieurs minutes :

```php
public $timeout = 3600;   // 1 heure
public $tries = 1;        // pas de nouvelle tentative automatique
```

### Étape 3 — La conversion PDF → images (Ghostscript)

`app/Services/OcrExtractor.php` :

```php
$commande = $this->ghostscript
    . ' -dNOSAFER -sDEVICE=pnggray -r' . $this->dpi          // 300 dpi, niveaux de gris
    . ' -dTextAlphaBits=4 -dGraphicsAlphaBits=4'             // anticrénelage du texte
    . ' -o "' . $prefixe . '%d.png"'
    . ' "' . $pdfPath . '" 2>&1';

exec($commande, $sortie, $codeRetour);
```

Choix justifiés :

| Paramètre | Valeur | Pourquoi |
|---|---|---|
| `-sDEVICE=pnggray` | niveaux de gris | Tesseract travaille en noir et blanc : la couleur n'apporte rien, et le gris réduit le bruit du scanner |
| `-r300` | 300 dpi | seuil de lisibilité des chiffres (en dessous de 200 dpi, les `0`/`8`/`6` se confondent) |
| `TextAlphaBits=4` | anticrénelage | adoucit les contours des lettres, gain net sur les scans de mauvaise qualité |

Un test à 600 dpi a été réalisé : **aucun gain de précision** par rapport à 300 dpi, pour un
temps de traitement multiplié par ~4. Le 600 dpi a donc été abandonné.

Une page = un fichier PNG nommé `temp_{id du PV}_page_{n}.png` dans
`storage/app/public/`. Ces fichiers sont **systématiquement supprimés** après traitement
(dans un bloc `finally`, donc même en cas d'erreur).

### Étape 4 — La lecture par Tesseract (deux passes)

```php
private const MODES = [3, 11];   // --psm 3 puis --psm 11

private function lire(string $image, int $psm): string
{
    return (new TesseractOCR($image))
        ->lang('fra')
        ->psm($psm)
        ->run();
}
```

`psm` = *Page Segmentation Mode*, la façon dont Tesseract découpe l'image.

| Mode | Comportement | Adapté à |
|---|---|---|
| `--psm 3` | analyse automatique de la page (défaut) | texte courant, paragraphes, en-têtes |
| `--psm 11` | « texte épars » : cherche des blocs isolés partout | **tableaux**, colonnes, cellules |

Un PV est un **tableau** (matricule | nom | prénoms | décision) : le mode 11 y est
nettement meilleur. Mais il perd parfois le fil du texte courant. D'où la stratégie :
**les deux passes sur chaque page, et on réunit les résultats**.

C'est ce qui explique la configuration `MODES = [3, 11]`.

### Étape 5 — L'extraction des candidats

À ce stade on dispose de texte brut, par exemple :

```
N° MATRICULE   NOM ET PRENOMS           DECISION
1  12009171    IDOHOU Axel              ADMIS
2  10127220    GBAGUIDI Ornella         ADMIS
3  i0r47919    AHOUANDJINOU L.          AJOURNE
```

Le travail consiste à en sortir les matricules **sans ramasser de bruit**. Trois règles,
appliquées **mot par mot** (jamais sur un bloc) :

**Règle 1 — format d'un mot candidat**

```php
if (! preg_match('/^[\dOoQDIilL|!ZzSsGgbTBq]{6,10}$/u', $propre)) return null;
```

Longueur 6 à 10 caractères, composés uniquement de chiffres ou de lettres qui ressemblent
à des chiffres.

**Règle 2 — majorité de chiffres**

```php
$chiffres = preg_match_all('/\d/', $propre);
if ($chiffres / strlen($propre) < 0.6) return null;
```

Au moins 60 % de chiffres. C'est le garde-fou qui empêche de transformer un nom
(`GBAGUIDI` → `68106`) en matricule. Sans cette règle, le nombre de faux positifs explosait
(2 matricules trouvés sur 20, et 12 fausses détections).

**Règle 3 — levée des confusions classiques de l'OCR**

```php
private const CONFUSIONS = [
    'O' => '0', 'o' => '0', 'Q' => '0', 'D' => '0',
    'I' => '1', 'i' => '1', 'l' => '1', 'L' => '1', '|' => '1', '!' => '1',
    'Z' => '2', 'z' => '2', 'S' => '5', 's' => '5',
    'G' => '6', 'b' => '6', 'T' => '7', 'B' => '8', 'g' => '9', 'q' => '9',
];

$normalise = strtr($propre, self::CONFUSIONS);
```

Exemple concret : `i0r47919` → `1047919`… puis rapprochement avec `10147919` (un `0` lu
`r`/`4`). C'est ce mécanisme qui récupère les matricules abîmés.

**Bonus — matricules coupés en deux**

Un scanner coupe parfois un matricule en deux cellules (`1200 9171`). Une règle
supplémentaire réunit deux mots purement numériques adjacents si le total fait 6 à 10
chiffres.

### Étape 6 — Le rapprochement avec le répertoire

C'est l'étape décisive. Chaque candidat est comparé à la liste des 199 matricules réels :

```php
if (isset($reference[$candidat])) {
    // correspondance exacte
    $resultat[$candidat] = ['confiance' => 1.0, 'etudiant_id' => $reference[$candidat]];
} else {
    // on cherche le matricule le plus proche, à 1 faute de frappe maximum
    $distance = levenshtein($candidat, $matriculeReference);
    if ($distance <= 1) {
        $resultat[$meilleur] = ['confiance' => 0.85, 'etudiant_id' => $reference[$meilleur]];
    }
}
```

La **distance de Levenshtein** compte le nombre minimal de caractères à ajouter, retirer
ou remplacer pour passer d'une chaîne à une autre :

| Candidat OCR | Matricule réel | Distance | Verdict |
|---|---|---|---|
| `12009171` | `12009171` | 0 | exact — confiance 100 % |
| `1200917l` | `12009171` | 1 | accepté — confiance 85 % |
| `12009172` | `12009171` | 1 | accepté — confiance 85 % |
| `12009170` | `12009171` | 1 | accepté — confiance 85 % |
| `12345678` | quelconque | ≥ 2 | rejeté |

On tolère une seule faute, pas deux : au-delà, le risque de rattacher un étudiant à la
place d'un autre devient trop élevé (deux matricules réels peuvent différer d'un seul
chiffre).

### Étape 7 — Le filtre à bruit

Un candidat **absent** du répertoire peut être :

- soit un vrai étudiant manquant dans le CSV ;
- soit un simple artefact (numéro de page, somme, code de salle…).

Pour distinguer les deux, on utilise la **redondance des passes** : un vrai matricule est lu
de la même façon par `psm 3` **et** par `psm 11` ; un artefact, non (il dépend du découpage).

```php
} elseif ($donnees['passes'] >= count(self::MODES)) {
    $resultat[$candidat] = ['page' => $page, 'confiance' => 0.4, 'etudiant_id' => null];
}
// sinon : candidat simplement ignoré
```

Effet mesuré sur un scan volontairement dégradé : **8 candidats aberrants supprimés, aucun
matricule réel perdu**.

### Étape 8 — La décision finale retenue

Depuis la dernière version, la règle est volontairement stricte :

> **Seuls les matricules présents au répertoire sont écrits en base.**

```php
// app/Jobs/ProcessOcrJob.php
$retenus = array_filter($resultat['matricules'], fn ($d) => $d['etudiant_id'] !== null);
$ecartes = count($resultat['matricules']) - count($retenus);

foreach ($retenus as $matricule => $donnees) {
    $ocr->matricules()->create([
        'matricule'   => (string) $matricule,
        'etudiant_id' => $donnees['etudiant_id'],
        'page'        => $donnees['page'],
        'confiance'   => $donnees['confiance'],
        'valide'      => $donnees['confiance'] >= 1.0,
    ]);
}
```

Conséquence : la base ne contient **que des données vérifiées**. Un artefact reste visible
dans le journal (`storage/logs/laravel.log`) sous la forme
`OCR PV 2 : 50 matricule(s) vérifié(s) retenu(s), 3 écarté(s).` mais n'entre jamais dans les
tables.

---

## 6. Comment le résultat arrive concrètement dans la base

Déroulé complet de l'écriture, tel qu'il se produit pendant un traitement :

```php
// app/Jobs/ProcessOcrJob.php — handle()
public function handle(OcrExtractor $extracteur): void
{
    // 1. On marque le début du traitement
    $ocr = $this->pv->ocr()->updateOrCreate(
        ['pv_id' => $this->pv->id],
        ['statut' => 'en_cours', 'traite_le' => now()]
    );

    try {
        // 2. Extraction complète (voir étapes 3 à 7)
        $resultat = $extracteur->analyser($pdfPath, $prefixe);

        // 3. Archivage du texte brut + fin de traitement
        $ocr->update(['texte_brut' => $resultat['texte'], 'statut' => 'termine']);

        // 4. Une relance ne doit pas dupliquer : on efface les anciennes lignes
        $ocr->matricules()->delete();

        // 5. On n'écrit que les matricules vérifiés
        foreach ($retenus as $matricule => $donnees) { /* create(...) */ }
    } catch (\Throwable $e) {
        Log::error(...);
        $ocr->update(['statut' => 'echoue']);
    } finally {
        // 6. Aucune image temporaire ne reste sur le disque
        foreach (glob($prefixe . '*.png') ?: [] as $reste) { @unlink($reste); }
    }
}
```

**Requêtes SQL équivalentes** (pour la soutenance) :

```sql
-- état du traitement
INSERT INTO pv_ocr (pv_id, statut, created_at, updated_at)
VALUES (2, 'en_cours', NOW(), NOW())
ON DUPLICATE KEY UPDATE statut = 'en_cours', traite_le = NOW();

-- résultat
DELETE FROM pv_ocr_matricules WHERE pv_ocr_id = 1;

INSERT INTO pv_ocr_matricules
    (pv_ocr_id, matricule, etudiant_id, page, confiance, valide, created_at, updated_at)
VALUES
    (1, '12009171', 42, 1, 1.0,  1, NOW(), NOW()),
    (1, '10127220', 87, 1, 1.0,  1, NOW(), NOW()),
    (1, '1200917l', 43, 1, 0.85, 0, NOW(), NOW());

-- exploitation : les PV d'un étudiant
SELECT pvs.*
FROM pvs
JOIN pv_ocr        ON pv_ocr.pv_id = pvs.id
JOIN pv_ocr_matricules ON pv_ocr_matricules.pv_ocr_id = pv_ocr.id
WHERE pv_ocr_matricules.matricule = '12009171';
```

---

## 7. Ce que voit l'utilisateur (exploitation des données)

### 7.1 Sur la fiche du PV (`/pvs/{id}`)

Le bloc « Transcription » adapte son affichage aux cinq états possibles du champ
`pv_ocr.statut` :

| Statut en base | Ce qui s'affiche |
|---|---|
| *(aucune ligne)* | « Transcription non lancée » + bouton **Lancer la transcription** |
| `en_attente` | « Analyse en attente » (le worker n'a pas encore pris la tâche) |
| `en_cours` | « Analyse en cours… » |
| `termine` | « Transcription réussie ! *N* détectés · *M* vérifiés » + grille de matricules + bouton **Relancer l'analyse** |
| `echoue` | message d'erreur + bouton de relance |

Chaque matricule du résultat s'affiche dans une pastille :

```
┌─────────────────┐
│  12009171  100 %│   ← indice de confiance
│  IDOHOU Axel    │   ← nom de l'étudiant (lu dans la table etudiants)
└─────────────────┘
```

Les pastilles vérifiées sont triées en tête de liste ; le pourcentage est vert (100 %),
orange (85 %) ou rouge (40 %).

### 7.2 Sur la fiche étudiant (`/etudiants/{id}`)

La page affiche « PV où cet étudiant apparaît », calculée par la relation
`$etudiant->matricules()` (donc uniquement les lignes où `etudiant_id` pointe sur lui).

C'est **la** démonstration de bout en bout : on part d'un PDF scanné, on arrive à la liste
des délibérations d'une personne précise.

### 7.3 Sur la liste des étudiants (`/etudiants`)

Recherche (matricule ou nom), filtre par filière, pagination 20 lignes, et compteur
« repérés par l'OCR » :

```php
'reconnus' => PvOcrMatricule::whereNotNull('etudiant_id')->distinct()->count('etudiant_id'),
```

Ce compteur prouve qu'on ne compte **que** les étudiants effectivement rapprochés.

### 7.4 Sur la page Recherche (`/recherche`)

Une seule saisie interroge deux sources :

```php
// 1. le répertoire (matricule, nom ou prénoms)
$etudiants = Etudiant::where('matricule', 'like', $motif)
    ->orWhere('nom', 'like', $motif)
    ->orWhere('prenoms', 'like', $motif)
    ->limit(50)->get();

// 2. les transcriptions OCR
$pvs = Pv::whereHas('ocr.matricules', fn ($q) => $q->where('matricule', 'like', $motif))
    ->with(['filiere', 'niveau', 'classe', 'anneeAcademique'])->get();
```

Résultats affichés : cartes des étudiants trouvés (cliquables) puis tableau des PV
correspondants. Un matricule **partiel** suffit (`100091` retrouve `10009111`).

---

## 8. Démarche suivie (chronologie du travail)

Cette section décrit la méthode, car c'est elle qui a produit le gain de précision.

### Étape A — Constat du problème

L'OCR fonctionnait (le texte était bien extrait) mais le résultat était inexploitable :
beaucoup de matricules manquants et beaucoup de chiffres inventés. Sur le PV réel :
41 matricules retenus, dont **9 seulement** correspondaient à un étudiant réel.

### Étape B — Création d'un banc d'essai

Impossible d'améliorer sans mesurer. On a donc fabriqué un jeu de test reproductible :

1. génération d'une page de PV réaliste (en-tête école, tableau bordé, 20 matricules
   réels tirés de la base, police monospace) → PDF ;
2. **dégradation volontaire** du PDF en image scannée (150 dpi qualité 60, puis 110 dpi
   qualité 30 pour simuler un mauvais scanner) ;
3. fichier de vérité terrain (`verite.txt` : les 20 matricules attendus) et fichier de
   référence (les 199 matricules de la base) ;
4. script de scoring comparant, pour chaque configuration, le **rappel** (matricules
   trouvés / attendus) et les **faux positifs**.

### Étape C — Comparaison systématique des configurations

10 configurations testées, résultats mesurés :

| Configuration | Rappel | Faux positifs |
|---|---|---|
| `psm 3` seul | 18/20 | 1 |
| `psm 4` seul | 18/20 | 1 |
| `psm 6` seul | 0/20 | 0 |
| `psm 11` seul | **20/20** | **0** |
| Whitelist « chiffres uniquement » sur la page | 0/20 | 9 |
| Upscale ×2 / ×3 + niveaux de gris | ~6/20 | — |
| 600 dpi | 20/20 | 0 |
| **`psm 3` + `psm 11` (2 passes)** | **20/20** | **0** |

Enseignements :

- la whitelist de chiffres sur la page entière est **catastrophique** (elle transforme les
  lettres en chiffres et noie le résultat) ;
- `psm 6` (bloc unique) est inadapté à un tableau ;
- l'upscale ne crée pas d'information : il en dégrade même ;
- 600 dpi n'apporte rien sur 300 dpi ;
- `psm 11` est excellent sur un scan propre mais fragile sur un scan abîmé ; `psm 3`
  l'inverse → **les deux ensemble sont la seule combinaison robuste**.

### Étape D — Rapprochement au répertoire

Deuxième source de gain : arrêter de faire confiance au texte brut. Un matricule n'est
retenu que s'il **existe** dans la table `etudiants`, éventuellement à une faute près. Cela
supprime mécaniquement une grande partie du bruit et **transforme un texte OCR en donnée
métier**.

### Étape E — Mise au point du filtre à bruit

Dernier verrou pour les matricules inconnus : exigence de double lecture (`psm 3` **et**
`psm 11`). Résultat : 8 aberrants éliminés sur un scan dégradé, 0 matricule réel perdu.

### Étape F — Validation de bout en bout

Test réel sur le PV de l'école, avec le job complet (et non seulement le service) :

```
PV 2 : 53 matricules détectés | 50 vérifiés au répertoire | 3 écartés
statut : termine | images temporaires restantes : 0
pages : texte brut archivé, pastilles affichées, recherche fonctionnelle
```

Contrôles complémentaires effectués :

- `queue:restart` après modification (sinon l'ancien code reste en mémoire) ;
- relance d'un OCR déjà traité → pas de doublon (les anciennes lignes sont supprimées) ;
- PV sans transcription → affichage « non lancé » ;
- recherche `12009171` → 1 étudiant + 1 PV ; recherche `IDOHOU` → 4 étudiants.

---

## 9. Performances

| Situation | Durée mesurée |
|---|---|
| 1 page, scan propre (150 dpi d'origine) | ~3,5 s |
| 1 page, scan dégradé (110 dpi) | ~3,3 s |
| PV complet de 10 pages | ~40 à 60 s |

Consommation mémoire négligeable : chaque page est traitée puis immédiatement supprimée
du disque, il n'y a jamais plus d'une image à la fois sur le disque (hors traitement
parallèle de plusieurs PV, chacun avec son préfixe).

---

## 10. Limites connues et pistes d'amélioration

| Limite | Impact | Piste |
|---|---|---|
| Un étudiant absent du CSV ne peut pas être reconnu | son matricule n'est pas enregistré | compléter le CSV, puis `php artisan db:seed --class=EtudiantSeeder` (l'import est idempotent) |
| PDF avec photocopie très claire ou page de travers | rappel qui baisse | `--psm 1` (détection d'orientation automatique, option `osd` déjà installée) ou rotation préalable via Ghostscript |
| Matricules de 9-10 chiffres | tolérés (6 à 10), mais à surveiller | vérifier le format officiel avant d'élargir à 11-12 |
| Pas de correction manuelle dans l'interface | un matricule écarté est perdu | prévoir un écran « valider / ajouter un matricule » |
| Traitement séquentiel | un gros PV monopolise le worker | file dédiée + plusieurs workers |

---

## 11. Dépannage

### « L'analyse reste en attente indéfiniment »

Aucun worker ne tourne :

```bash
php artisan queue:work
# ou, pour tout lancer d'un coup (serveur + file + vite) :
composer run dev
```

### « Le résultat est identique à l'ancienne version »

Le worker tourne avec l'ancien code en mémoire :

```bash
php artisan queue:restart
```

### « Statut échoué »

Lire `storage/logs/laravel.log` :

```bash
tail -50 storage/logs/laravel.log
```

Causes fréquentes :

| Message | Cause | Solution |
|---|---|---|
| `Ghostscript a échoué (code …)` | chemin de `gswin64c.exe` erroné, ou PDF protégé | corriger le chemin dans le constructeur de `OcrExtractor` |
| `Aucune page n'a pu être générée` | PDF vide ou corrompu | réimporter le PDF |
| `Failed to exec: tesseract` | Tesseract absent du `PATH` | installer Tesseract ou passer `->executable(...)` |
| `fra.traineddata is missing` | langue française non installée | voir § 2.2 |
| Aucun matricule trouvé | scan illisible, ou étudiants non importés | vérifier le PDF, puis `php artisan db:seed --class=EtudiantSeeder` |

### « Je veux relancer une transcription de zéro »

Il suffit du bouton **Relancer l'analyse** sur la fiche du PV : les anciennes lignes sont
effacées (`$ocr->matricules()->delete()`) et le texte brut remplacé. Aucun doublon n'est
créé.

---

## 12. Annexes

### 12.1 Commandes utiles

```bash
php artisan migrate                              # structure de la base
php artisan db:seed --class=EtudiantSeeder       # import du répertoire (199 étudiants)
php artisan storage:link                         # accès public aux PDF
php artisan queue:work                           # travailleur OCR
php artisan queue:restart                        # à faire après toute modification du code
php artisan optimize:clear                       # vide les caches (vues, config)
```

### 12.2 Chemins à connaître

| Élément | Chemin |
|---|---|
| PDF importés | `storage/app/public/pvs/` |
| Images temporaires (éphémères) | `storage/app/public/temp_{id}_page_{n}.png` |
| Journal applicatif | `storage/logs/laravel.log` |
| Tesseract | `C:\Program Files\Tesseract-OCR\tesseract.exe` |
| Langue française | `C:\Program Files\Tesseract-OCR\tessdata\fra.traineddata` |
| Ghostscript | `C:\Program Files\gs\gs10.08.0\bin\gswin64c.exe` |
| Répertoire étudiants (CSV) | `database/seeders/etudiants_a_importer.csv` |
| Cœur du module | `app/Services/OcrExtractor.php` |
| Tâche de fond | `app/Jobs/ProcessOcrJob.php` |

### 12.3 Glossaire

| Terme | Définition |
|---|---|
| **OCR** | *Optical Character Recognition* : reconnaissance automatique de caractères dans une image |
| **Rasterisation** | transformation d'un PDF (vecteur) en image (pixels) — rôle de Ghostscript |
| **DPI** | *dots per inch* : nombre de points par pouce ; 300 dpi est le standard de numérisation |
| **PSM** | *Page Segmentation Mode* : stratégie de découpage de la page par Tesseract |
| **Confusion OCR** | erreur typique de lecture : `O`↔`0`, `I`↔`1`, `S`↔`5`, `B`↔`8`… |
| **Distance de Levenshtein** | nombre minimal d'opérations (ajout/retrait/remplacement) pour transformer une chaîne en une autre |
| **File d'attente (queue)** | mécanisme qui exécute un traitement long en arrière-plan, hors de la requête HTTP |
| **Job** | tâche unitaire placée dans la file (ici : transcrire un PV) |
| **Idempotent** | qui peut être rejoué sans créer de doublon ni de dégât |

### 12.4 Résumé en une phrase

> Le PDF est découpé en images par Ghostscript, lu deux fois par Tesseract (deux stratégies
de découpage), nettoyé mot par mot, puis confronté au répertoire officiel des étudiants —
et seuls les matricules ainsi **vérifiés** sont enregistrés en base, ce qui rend possible la
recherche « quel étudiant, dans quel PV ».

