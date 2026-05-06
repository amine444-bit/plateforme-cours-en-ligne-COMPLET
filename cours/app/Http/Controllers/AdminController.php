<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

/**
 * Diagramme cas d'utilisation - admin :
 *   gérer compte → ajouter compte | modifier compte | supprimer compte | consulter compte
 */
class AdminController extends Controller
{
    /** consulter compte - liste des utilisateurs */
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.index', compact('users'));
    }

    /** consulter compte - détail */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.show', compact('user'));
    }

    /** ajouter compte - formulaire */
    public function create()
    {
        return view('admin.create');
    }

    /** ajouter compte - enregistrement */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:etudiant,enseignant,admin',
            'statu'    => 'required|in:actif,suspendu,inactif',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => $request->role,
            'statu'    => $request->statu,
        ]);

        return redirect()->route('admin.index')
            ->with('success', "Compte de « {$user->name} » créé avec succès.");
    }

    /** modifier compte - formulaire */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit', compact('user'));
    }

    /** modifier compte - enregistrement */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => "required|email|unique:users,email,{$id}",
            'role'  => 'required|in:etudiant,enseignant,admin',
            'statu' => 'required|in:actif,suspendu,inactif',
        ]);

        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email', 'role', 'statu']));

        return redirect()->route('admin.index')
            ->with('success', 'Compte modifié avec succès.');
    }

    /** supprimer compte */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Compte supprimé avec succès.');
    }
}
