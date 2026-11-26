<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalAcces;
use App\Models\User;
use Illuminate\Http\Request;

class JournalAccesController extends Controller
{
    public function index(Request $request)
    {
        $query = JournalAcces::with(['user.role', 'pv'])->orderByDesc('date')->orderByDesc('id');

        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('details', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                    ->orWhereHas('pv', fn ($p) => $p->where('reference', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date', '>=', $request->input('date_debut'));
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date', '<=', $request->input('date_fin'));
        }

        $journaux = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => JournalAcces::count(),
            'aujourdhui' => JournalAcces::whereDate('date', today())->count(),
            'connexions' => JournalAcces::where('action', 'connexion')->count(),
            'actifs' => JournalAcces::distinct('user_id')->count('user_id'),
        ];

        $actions = JournalAcces::select('action')->distinct()->orderBy('action')->pluck('action');
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('admin.journal.index', compact('journaux', 'stats', 'actions', 'users'));
    }
}
