// Créer une nouvelle table
php make:migration create_clients_table

// migration avec l'ajout d'un table
php artisan make:migration add_fulltext_index_to_articles
php artisan make:migration add_fulltext_index_to_articles
    -> Puis déclenchez la migration

// Créer une nouvelle migration pour modifier les clés étrangères
php artisan make:migration update_article_category_foreign_keys

// Déclencher une migration
php artisan migrate

// php Créer un controller avec son déclencheur
php artisan make:controller ApiBlade/ArticleController

// Démmarer le serveur.
php artisan serve

// Tinker: Pour tester une realtion Eloquent many-to-many
php artisan tinker

// Créer un model avec la table (si avec -m)
php artisan make:model Category -m

// Créer une formRequest
php artisan make:request StoreRelationtRequest

// Créer un sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

// Déclencher le Laravel Sanctum
composer require laravel/sanctum


/******** TRES IMPORTANT ********/
php artisan cahche:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear


/**** Policy et Gate ****/
php artisan make:policy ArticlePolicy --model=Article
/** pour teste **/
$user = App\Models\User::first();
Gate::forUser($user)->allows('create', App\Models\Article::class);