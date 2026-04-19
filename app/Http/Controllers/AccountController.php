<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Client;
use App\Models\Vendeur;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\User; // Assurez-vous d'importer le modèle User
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    // Afficher la page de connexion
    public function login()
    {
        return view("account.login");
    }

    // Afficher la page d'inscription
    public function register()
    {
        $roles = Role::all();
        $categories = Category::all();
        return view("account.register", compact("roles", "categories"));
    }

    public function storeRegister(Request $request)
{
    // Validation des données
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'numero' => 'required|string|max:255',
        'adresse' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'role_id' => 'required|exists:roles,id',
        'categories_id' => 'array',
        'categories_id.*' => 'exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
    ]);

    if ($validator->fails()) {
        return redirect()->route('register')
            ->withErrors($validator)
            ->withInput();
    }

    // Création de l'utilisateur avec role_id
    $data = [
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role_id' => $request->role_id,
    ];

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $path = $file->store('profile_images', 'public');
        $data['image'] = $path;
    }

    // Créer l'utilisateur
    $user = User::create($data);

    // Ajout dans la table vendeurs ou clients en fonction du rôle
    if ($request->role_id == 1) { // Assurez-vous que 1 correspond au rôle 'Vendeur'
        $vendeur = Vendeur::create([
            'name' => $request->name,
            'email' => $request->email,
            'adresse' => $request->adresse ?? '',
            'numero' => $request->numero ?? '',
            'roles_id' => $request->role_id,
        ]);

        // Mettre à jour l'utilisateur avec l'ID du vendeur
        $user->update(['vendeurs_id' => $vendeur->id]);
    } elseif ($request->role_id == 3) { // Assurez-vous que 3 correspond au rôle 'Clients'
        $client = Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'adresse' => $request->adresse ?? '',
            'numero' => $request->numero ?? '',
            'roles_id' => $request->role_id,
            'categories_id' => json_encode($request->categories_id),
        ]);

        // Mettre à jour l'utilisateur avec l'ID du client
        $user->update(['clients_id' => $client->id]);
    }

    // Redirection après l'inscription
    return redirect()->route('login')->with('success', 'Votre compte a été créé avec succès ! Vous pouvez vous connecter.');
}







    // Gérer la connexion
    public function storeLogin(Request $request)
    {
        // Validation des données de connexion
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Tentative de connexion
        if (Auth::attempt($credentials)) {
            // Si la connexion réussit, récupérez le rôle de l'utilisateur
            $user = Auth::user();
            $role = $user->role; // Assurez-vous que la relation user-role est correctement configurée

            // Redirection en fonction du rôle de l'utilisateur
            if ($role->role == 'Vendeur' || $role->role == 'Clients') {
                return redirect()->route('front')->with('success', 'Vous êtes connecté avec succès.');
            } else {
                return redirect()->intended('/dashboard')->with('success', 'Vous êtes connecté avec succès.');
            }
        }

        // Si la connexion échoue, redirection vers la page de connexion avec un message d'erreur
        return back()->withErrors([
            'email' => 'Les informations d\'identification fournies ne correspondent pas à nos enregistrements.',
        ]);
    }

    public function updateProfile(Request $request, $id)
    {
    $request->validate([
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
    ]);

    $user = User::findOrFail($id);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $path = $file->store('profile_images', 'public');
        $data['image'] = $path;

        $user->update(['image' => $data['image']]);
    }

    return redirect()->route('profile.show', ['id' => $id])->with('success', 'Image de profil mise à jour avec succès!');
}





}
