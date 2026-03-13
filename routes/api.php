<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RelationEloquentController;
use App\Http\Controllers\Api\ArticleCategoryController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route pour l'article
Route::get('/articles', [ArticleController::class, 'index']);

Route::post('/articles', [ArticleController::class, 'store']);

// Route ---- TRIAGE DES ARTICLES ----
Route::get('/articles/latest', [ArticleController::class, 'latestArticles']);

Route::get('/articles/parAlpha', [ArticleController::class, 'alphaArticles']);

Route::get('/articles/user/{id}', [ArticleController::class, 'userArticles']);

// Route ---- FILTRAGE DES ARTICLES ----
Route::get('/articles/filtrer/category', [ArticleController::class, 'filtrerParCategory']);

Route::get('/articles/filtrer/motCle', [ArticleController::class, 'filtrerParMotCle']);

Route::get('/articles/filtrer/date', [ArticleController::class, 'filtrerParDate']);

// Route ----- COMBINE[FILTRAGE + TRIAGE + PAGINANTION] -----
Route::get('/articles/recherche/', [ArticleController::class, 'recherche']);

// Route ---- RECHERCHE FullText ----
Route::get('/articles/fullText', [ArticleController::class, 'rechercheFullText']);

// Route ---- SUITE DE FULLTEXT AVEC EAGER LOADING ----
Route::get('/articles/eagerRecherche', [ArticleController::class, 'eagerRecherche']);

Route::get('/articles/eagerRecherche_2', [ArticleController::class, 'eagerRecherche_2']);

Route::get('/articles/eagerArticleUserCategory', [ArticleController::class, 'eagerArticleUserCategory']);

// Route avec       -----EAGER LOADING WITH MAP ----
Route::get('/articles/eagerMap', [ArticleController::class, 'eagerMap']);

//          --------------------------------------      //
// Trouver un article avec son id
Route::get('/articles/{id}', [ArticleController::class, 'show']);

Route::put('/articles/{id}', [ArticleController::class, 'update']);

Route::delete('/articles/{id}', [ArticleController::class, 'delete']);


// Route pour l'étape 2: l'authentification par Token avec Laravel Sanctum 😋
Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'Login']);

Route::middleware('auth:sanctum')->group(function (){
    
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user_connected', [AuthController::class, 'user_connected']);

    //              ||| ------  AUTHENTIFICATION POUR L'INSERTION DES ARTICLES  😈 ------ |||      \\
    Route::post('/userIsertArticle', [AuthController::class, 'InsertArticleAuth']);

    //              ||| ------  AUTHENTIFICATION POUR L'INSERTION D'UN PROFILE  😈 ------ |||      \\
    Route::post('/userIsertProfile', [AuthController::class, 'storeProfileAuth']);
});

// Route pour les relations Eloquent 😊
Route::get('/test_relation/{id}', [RelationEloquentController::class, 'getUserOwnProfile']);

Route::post('/test_relation', [RelationEloquentController::class, 'store']);

Route::get('/user/{id}/articles', [RelationEloquentController::class, 'userArticles']);

Route::get('/articles/{id}/user', [RelationEloquentController::class, 'articleAuthor']);

// Route relation Eloquent de l'article et catégorie
Route::get('/article/{id}/categories', [ArticleCategoryController::class, 'articleCategories']);

Route::get('/category/{id}/articles', [ArticleCategoryController::class, 'CategoryArticles']);

// Route relation Eloquent de l'article et catégorie par une insertion
Route::post('articles/storeArticleCategory', [ArticleCategoryController::class, 'storeArticleCategory']);