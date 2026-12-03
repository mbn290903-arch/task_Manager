<?php
// Indique l'emplacement de ce contrôleur dans Laravel
namespace App\Http\Controllers;

// Importe le modèle User pour gérer les utilisateurs
use App\Models\User;

// Importe Request pour récupérer les données envoyées par Postman
use Illuminate\Http\Request;

// Importe Hash pour sécuriser et vérifier les mots de passe
use Illuminate\Support\Facades\Hash;

// Déclare la classe AuthController
// Elle hérite du contrôleur principal de Laravel
class AuthController extends Controller
{
    // ==================================================
    // MÉTHODE REGISTER : INSCRIPTION D'UN UTILISATEUR
    // ==================================================

    // public : la méthode peut être appelée depuis l'extérieur
    // function : déclare une méthode
    // register : nom de la méthode
    // Request $request : reçoit les données de la requête HTTP
    public function register(Request $request)
    {
        // Vérifie les données envoyées par l'utilisateur
        // Les données validées seront stockées dans $validated
        $validated = $request->validate([
            // Le nom est obligatoire et doit être une chaîne
            "name" => "required|string",

            // L'email est obligatoire, valide et unique dans la table users
            "email" => "required|email|unique:users,email",

            // Le mot de passe est obligatoire et doit avoir au moins 8 caractères
            "password" => "required|min:8"
        ]);

        // Hache le mot de passe avant de l'enregistrer
        // Hash::make() transforme le mot de passe en une valeur sécurisée
        $validated['password'] = Hash::make($validated['password']);

        // Crée l'utilisateur dans la base de données
        // User::create() utilise le modèle User
        // $user reçoit l'utilisateur qui vient d'être créé
        $user = User::create($validated);

        // Génère un token Sanctum pour cet utilisateur
        // plainTextToken récupère le token utilisable dans Postman
        $token = $user->createToken('auth_token')->plainTextToken;

        // Retourne une réponse JSON contenant l'utilisateur et son token
        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }


    // ==================================================
    // MÉTHODE LOGIN : CONNEXION D'UN UTILISATEUR
    // ==================================================

    // Reçoit les données envoyées lors de la connexion
    public function login(Request $request)
    {
        // Vérifie que l'email et le mot de passe sont présents
        $validated = $request->validate([
            "email" => "required|email",
            "password" => "required",
        ]);

        // Recherche l'utilisateur correspondant à l'email
        // first() récupère le premier résultat
        // Si aucun utilisateur n'existe, $user vaut null
        $user = User::where('email', $validated['email'])->first();

        // Vérifie si l'utilisateur n'a pas été trouvé
        if (!$user) {

            // Retourne une erreur HTTP 401
            return response()->json('Identifiants incorrects', 401);
        }

        // Vérifie si le mot de passe saisi correspond au mot de passe haché
        // Hash::check() compare les deux valeurs
        if (!Hash::check($validated["password"], $user->password)) {

            // Si le mot de passe est incorrect, retourne une erreur 401
            return response()->json('Email ou mot de passe incorrect', 401);
        }

        // Si les identifiants sont corrects, crée un token Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // Retourne l'utilisateur et le token au format JSON
        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }


    // ==================================================
    // MÉTHODE LOGOUT : DÉCONNEXION D'UN UTILISATEUR
    // ==================================================

    // Reçoit la requête de déconnexion
    public function logout(Request $request)
    {
        // Récupère l'utilisateur authentifié
        // Récupère le token utilisé pour cette requête
        // Supprime ce token de la base de données
        $request->user()->currentAccessToken()->delete();

        // Retourne un message de confirmation au format JSON
        return response()->json('Déconnexion réussie');
    }
}
