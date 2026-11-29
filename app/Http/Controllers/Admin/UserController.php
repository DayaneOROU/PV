<?php
// app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['role', 'departement'])->orderBy('name')->paginate(10);
        $roles = Role::withCount('users')->get();
        $stats = [
            'total' => User::count(),
            'roles_count' => $roles->count(),
            'recent' => User::where('created_at', '>=', now()->subDays(30))->count(),
            'roles' => $roles,
        ];
        return view('admin.users.index', compact('users', 'stats'));
    }

    public function create()
    {
        $roles = Role::all();
        $departements = Departement::orderBy('nom')->get();
        return view('admin.users.create', compact('roles', 'departements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id' => ['required', 'exists:roles,id'],
            'departement_id' => ['nullable', 'exists:departements,id'],
        ]);

        $role = Role::find($request->role_id);
        $isChef = $role && (str_contains(strtolower($role->code), 'chef') || str_contains(strtolower($role->nom), 'chef'));

        if ($isChef && !$request->filled('departement_id')) {
            return back()->withErrors(['departement_id' => 'Veuillez assigner un département pour le chef de département.'])->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'departement_id' => $isChef ? $request->departement_id : null,
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $departements = Departement::orderBy('nom')->get();
        return view('admin.users.edit', compact('user', 'roles', 'departements'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role_id' => ['required', 'exists:roles,id'],
            'departement_id' => ['nullable', 'exists:departements,id'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $role = Role::find($request->role_id);
        $isChef = $role && (str_contains(strtolower($role->code), 'chef') || str_contains(strtolower($role->nom), 'chef'));

        if ($isChef && !$request->filled('departement_id')) {
            return back()->withErrors(['departement_id' => 'Veuillez assigner un département pour le chef de département.'])->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'departement_id' => $isChef ? $request->departement_id : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
                         ->with('success', 'Utilisateur mis à jour.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')
                         ->with('success', 'Utilisateur supprimé.');
    }
}
