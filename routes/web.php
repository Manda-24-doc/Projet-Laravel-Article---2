<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ApiBlade\ArticleController;
use App\Http\Controllers\ApiBlade\BlogClientController;
use App\Http\Controllers\ApiBlade\loginController;
use App\Http\Controllers\ApiBlade\loginClientController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('auth')->group(function () { // Mais pas 'auth::sanctum'

    // Route pour tester le résultat de la création de liste des articles dans create_article.blade.php
    Route::get('js/articles/create', [ArticleController::class, 'create'])->name('articles.create');

    // Route pour tester le résultat de la création de liste des articles dans create_article.blade.php
    Route::post('js/articles', [ArticleController::class, 'store'])->name('articles.store');

    // Route pour la'interface de la modification des articles
    Route::get('js/articles/{article}/FormArticleUpdate', [ArticleController::class, 'FormArticleUpdate'])->name('articles.FormArticleUpdate');

    // Route pour la modification des articles
    Route::put('js/articles/{article}', [ArticleController::class, 'UpdateArticle'])->name('articles.UpdateArticle');

    // Route pour la suppréssion des articles
    Route::delete('js/articles/{articleDel}', [ArticleController::class, 'DeleteArticle'])->name('articles.DeleteArticle');

    // Route pour la déconnexion (logout)
    Route::post('js/logout', [loginController::class, 'logout'])->name('logout');

    // Route pour afficher le bio et Route pour tester  l'affichage des listes des articles dans articles.blade.php
    Route::get('js/articles/Article', [ArticleController::class, 'indexBlade'])->name('articles.index');

    // Route pour la recherche des articles ou catégories ou contenu
    Route::get('js/articles/recherche/', [ArticleController::class, 'rechercher'])->name('articles.recherche');

    // Route pour l'interface de la création du profile d'un utilisateur
    Route::get('js/user/FormProfiles', [loginController::class, 'FormProfile'])->name('user.FormProfile');

    // Route pour la création des profiles utilisateurs
    Route::post('js/CreateProfile', [loginController::class, 'CreateProfile'])->name('user.CreateProfile');

    // Route pour la modification du profile de l'utilisateur
    Route::post('js/UpdateProfile', [loginController::class, 'UpdateProfile'])->name('user.UpdateProfile');

    // Route pour modifier seulemet le titre et contenu
    Route::post('js/modifierTitre/{article}', [ArticleController::class, 'ModifierArticle'])->name('articles.modfierTitre');

    // Route pour le classement
    Route::get('js/Articles/Classement', [ArticleController::class, 'classerArticle'])->name('article.classement');
});

// Route pour la formulaire login avec session
Route::get('js/user/loginForm', [loginController::class, 'showLoginForm'])->name('user.FormLogin');
// Route pour la login
Route::post('js/login', [loginController::class, 'login'])->name('user.login');

// Route pour l'interface de la création des utilisateurs
Route::get('js/user/createForm', [loginController::class, 'showCreateForm'])->name('user.FormCreate');

// Route pour la création des utilisateurs
Route::post('js/CreateUser', [loginController::class, 'CreateUser'])->name('user.CreateUser');

Route::get('/', function () {
    return view('welcome');
})->name('welcome');


Route::middleware(['auth.client'])->group(function () {
    //          ------- Route de déconnexion ------
    Route::post('js/client/deconnecter', [loginClientController::class, 'logout'])->name('client.logout');

    //          +------ Route Pour l'interface client ---------+
    Route::get('js/client/article', [BlogClientController::class, 'AfficherArticle'])->name('client.AfficherArticle');

    //          +------ Route pour la réaction  -------+
    Route::post('js/client/article/{id}/reaction/{type}', [BlogClientController::class, 'ReagirArticle'])->name('client.Reaction');

    //          +----- Route pour les commentaires  ------+
    Route::get('js/client/article/{id}/commentaire', [BlogClientController::class, 'AfficherCommentaire'])->name('client.AfficherCommentaire');

    Route::post('js/client/Ajouter/commentaire/{id}', [BlogClientController::class, 'AjouterCommentaire'])->name('client.ajouterCommentaire');
});

// Route pour l'interface de la création des comptes clients
Route::get('js/client/FormCreation', [loginClientController::class, 'FormCreerClient'])->name('client.FormCreerClient');

// Route Pour la création des comptes clients
Route::post('js/client/CreerClient', [loginClientController::class, 'CreerClient'])->name('client.CreerClient');

// Route pour la connexion
Route::get('js/client/FormConnexion', [loginClientController::class, 'FormConnexionClient'])->name('client.Formconnexion');

Route::post('js/client/connexion', [loginClientController::class, 'ConnexionClient'])->name('client.connexion');

// Route pour tester la connexion des clients
Route::get('/test-client', function () {
    dd(Auth::guard('client')->check());
});

Route::get('/debug', function () {
    dd(config('auth.guards.client'));
});
