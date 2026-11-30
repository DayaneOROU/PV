<?php

namespace App\Providers;

use App\Models\AnneeAcademique;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\JournalAcces;
use App\Models\Niveau;
use App\Models\Pv;
use App\Models\User;
use App\Observers\AuditObserver;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([
            Pv::class,
            Filiere::class,
            Departement::class,
            Niveau::class,
            AnneeAcademique::class,
            User::class,
        ] as $model) {
            $model::observe(AuditObserver::class);
        }

        Event::listen(Login::class, function (Login $event) {
            JournalAcces::enregistrer(
                'connexion',
                null,
                'Connexion à la plateforme',
                $event->user->getAuthIdentifier()
            );
        });

        View::composer('pvs.bulk-import', function ($view) {
            $user = Auth::user();
            $isAdmin = $user && $user->role && $user->role->code === 'admin';
            $isChef = $user && $user->role && str_contains(strtolower($user->role->code), 'chef') && (bool) $user->departement_id;

            $view->with([
                'bulkAllowed' => $isAdmin || $isChef,
                'bulkIsChef' => (bool) $isChef,
                'bulkUserDepartementId' => $isChef ? $user->departement_id : null,
                'bulkDepartements' => ($isAdmin || $isChef) ? Departement::with('filieres.classes')->get() : collect(),
                'bulkNiveaux' => ($isAdmin || $isChef) ? Niveau::orderBy('ordre')->get() : collect(),
                'bulkAnnees' => ($isAdmin || $isChef) ? AnneeAcademique::orderBy('libelle', 'desc')->get() : collect(),
            ]);
        });

        Event::listen(Logout::class, function (Logout $event) {
            if ($event->user) {
                JournalAcces::enregistrer(
                    'deconnexion',
                    null,
                    'Déconnexion de la plateforme',
                    $event->user->getAuthIdentifier()
                );
            }
        });
    }
}
