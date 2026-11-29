<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pv;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;

/**
 * Corbeille des éléments supprimés en douceur (soft delete) :
 * procès-verbaux et comptes utilisateurs.
 */
class CorbeilleController extends Controller
{
    public function index()
    {
        $pvs = Pv::onlyTrashed()
            ->with(['filiere.departement', 'niveau', 'classe', 'anneeAcademique', 'uploader'])
            ->orderByDesc('deleted_at')
            ->paginate(10, ['*'], 'pvs_page');

        $users = User::onlyTrashed()
            ->with(['role', 'departement'])
            ->orderByDesc('deleted_at')
            ->paginate(10, ['*'], 'users_page');

        return view('admin.corbeille.index', compact('pvs', 'users'));
    }

    public function restorePv($id)
    {
        $pv = Pv::onlyTrashed()->findOrFail($id);
        $pv->restore();

        $message = 'Le PV « ' . $pv->reference . ' » a été restauré.';

        if (! Storage::disk('public')->exists($pv->fichier_path)) {
            $message .= ' Attention : son fichier PDF est introuvable sur le disque.';
        }

        return redirect()->route('admin.corbeille.index')->with('success', $message);
    }

    public function purgePv($id)
    {
        $pv = Pv::onlyTrashed()->findOrFail($id);

        Storage::disk('public')->delete($pv->fichier_path);
        $pv->forceDelete();

        return redirect()->route('admin.corbeille.index')
            ->with('success', 'Le PV « ' . $pv->reference . ' » a été supprimé définitivement.');
    }

    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('admin.corbeille.index')
            ->with('success', 'Le compte « ' . $user->name . ' » a été restauré.');
    }

    public function purgeUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $name = $user->name;

        try {
            $user->forceDelete();
        } catch (QueryException $e) {
            return redirect()->route('admin.corbeille.index')
                ->with('error', 'Suppression définitive impossible : le compte « ' . $name . ' » est référencé dans le journal d\'activité. Désactivez-le plutôt que de le supprimer.');
        }

        return redirect()->route('admin.corbeille.index')
            ->with('success', 'Le compte « ' . $name . ' » a été supprimé définitivement.');
    }
}
