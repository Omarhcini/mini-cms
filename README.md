# Mini-CMS

Projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13, PHP 8.3+), 3e année MDW, ISET Sidi Bouzid.

Auteur : Omar Hcini, groupe MDW32.

Mini-CMS évoluera au fil du semestre vers une petite plateforme de publication : pages publiques, back-office authentifié, API JSON et tests Pest. Chaque session se termine par un tag Git (`lab-01`, `lab-01b`, puis un tag par session).

## État actuel (tag lab-08b)

- API JSON en lecture seule des articles, catégories et tags, avec filtres, pagination et Resources.
- Authentification Sanctum avec jetons Bearer pour créer, modifier et supprimer des articles.
- Brouillons, rôles, back-office administrateur et autorisations protégés par le middleware, les Gates et `PostPolicy`.
- Tests Pest couvrant le site, les autorisations et les API en lecture et en écriture.

## Données de démonstration

Après un clone, reconstruire la base avec `php artisan migrate:fresh --seed`. Attention : cette commande vide la base avant de la remplir.

## Routes disponibles

| Méthode | URI | Nom | Action |
|---|---|---|---|
| GET | `/` | `home` | `PageController@home` |
| GET | `/a-propos` | `about` | `PageController@about` |
| GET | `/heure` | `time` | `PageController@time` |
| GET | `/posts` | `posts.index` | `PostController@index` |
| GET | `/posts/archive/{year}` | `posts.archive` | `PostController@archive` |
| GET | `/posts/categorie/{category:slug}` | `posts.category` | `PostController@byCategory` |
| GET | `/posts/tag/{tag:slug}` | `posts.tag` | `PostController@byTag` |
| GET | `/posts/create` | `posts.create` | `PostController@create` |
| POST | `/posts` | `posts.store` | `PostController@store` |
| GET | `/posts/{post}` | `posts.show` | `PostController@show` |
| GET | `/posts/{post}/edit` | `posts.edit` | `PostController@edit` |
| PUT | `/posts/{post}` | `posts.update` | `PostController@update` |
| DELETE | `/posts/{post}` | `posts.destroy` | `PostController@destroy` |
| PATCH | `/posts/{post}/publication` | `posts.publication` | `PostController@togglePublication` |
| GET | `/admin/categories` | `admin.categories.index` | `CategoryController@index` |
| GET | `/admin/categories/create` | `admin.categories.create` | `CategoryController@create` |
| POST | `/admin/categories` | `admin.categories.store` | `CategoryController@store` |
| GET | `/admin/categories/{category}/edit` | `admin.categories.edit` | `CategoryController@edit` |
| PUT | `/admin/categories/{category}` | `admin.categories.update` | `CategoryController@update` |
| DELETE | `/admin/categories/{category}` | `admin.categories.destroy` | `CategoryController@destroy` |
| GET | `/admin/tags` | `admin.tags.index` | `TagController@index` |
| GET | `/admin/tags/create` | `admin.tags.create` | `TagController@create` |
| POST | `/admin/tags` | `admin.tags.store` | `TagController@store` |
| GET | `/admin/tags/{tag}/edit` | `admin.tags.edit` | `TagController@edit` |
| PUT | `/admin/tags/{tag}` | `admin.tags.update` | `TagController@update` |
| DELETE | `/admin/tags/{tag}` | `admin.tags.destroy` | `TagController@destroy` |
| GET | `/admin/utilisateurs` | `admin.users.index` | `UserController@index` |
| PATCH | `/admin/utilisateurs/{user}/role` | `admin.users.role` | `UserController@updateRole` |
| GET | `/inscription` | `register` | `Auth\RegisterController@create` |
| POST | `/inscription` | `register.store` | `Auth\RegisterController@store` |
| GET | `/connexion` | `login` | `Auth\LoginController@create` |
| POST | `/connexion` | `login.store` | `Auth\LoginController@store` |
| POST | `/deconnexion` | `logout` | `Auth\LoginController@destroy` |
| GET | `/api/posts` | `api.posts.index` | `Api\PostController@index` |
| GET | `/api/posts/{post}` | `api.posts.show` | `Api\PostController@show` |
| GET | `/api/categories` | `api.categories.index` | `Api\CategoryController@index` |
| GET | `/api/categories/{category}` | `api.categories.show` | `Api\CategoryController@show` |
| GET | `/api/tags` | `api.tags.index` | `Api\TagController@index` |
| GET | `/api/tags/{tag}` | `api.tags.show` | `Api\TagController@show` |
| POST | `/api/login` | `api.login` | `Api\AuthController@login` |
| POST | `/api/logout` | `api.logout` | `Api\AuthController@logout` |
| POST | `/api/posts` | `api.posts.store` | `Api\PostController@store` |
| PUT/PATCH | `/api/posts/{post}` | `api.posts.update` | `Api\PostController@update` |
| DELETE | `/api/posts/{post}` | `api.posts.destroy` | `Api\PostController@destroy` |
## Prérequis

- PHP et Composer (PHP 8.3 ou plus depuis https://www.php.net/downloads, avec les extensions curl, fileinfo, mbstring, openssl, pdo_sqlite, sqlite3 et zip activées dans php.ini, et Composer depuis https://getcomposer.org).
- Node.js LTS et npm.
- Git.

## Installation

### Bash (Git Bash, macOS, Linux)

```bash
git clone https://github.com/Omarhcini/mini-cms.git
cd mini-cms
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
composer run dev
```

### PowerShell (Windows)

```powershell
git clone https://github.com/Omarhcini/mini-cms.git
cd mini-cms
composer install
npm install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate
composer run dev
```

Ouvrir ensuite http://localhost:8000 (adresse de l'application, différente de l'adresse de Vite sur le port 5173).

## Captures d'écran

### Page d'accueil

![Page d'accueil de Mini-CMS](screenshots/s01-accueil.png)

### Liste des routes

![Sortie de php artisan route:list](screenshots/s01-route-list.png)

### Page À propos

![Page A propos](screenshots/s02-a-propos.png)

### Accueil avec le layout

![Page d'accueil avec le layout](screenshots/s03-accueil.png)

### Liste des articles

![Liste des articles](screenshots/s03-articles.png)

### Détail d'un article

![Détail d'un article](screenshots/s03-article.png)

### Session 04

![Liste des articles](screenshots/s04-articles.png)

### Session 05

![Liste paginée des articles](screenshots/s05-articles.png)

![Formulaire avec erreurs de validation](screenshots/s05-formulaire.png)

### Session 06

![Formulaire de modification prérempli](screenshots/s06-modification.png)

![Confirmation de suppression](screenshots/s06-suppression.png)

### Session 07

![Liste des articles avec leur catégorie, leur auteur et leurs tags](screenshots/s07-liste-relations.png)

![Page d'un article avec ses tags et les articles de la même catégorie](screenshots/s07-detail-tags.png)

### Session 08

![Formulaire de modification avec la catégorie et les tags](screenshots/s08-formulaire-relations.png)

![Page des articles d'une catégorie](screenshots/s08-page-categorie.png)

### Session 09

![Page d'un article avec le message flash « Article créé. »](screenshots/s09-message-flash.png)

![Page Article introuvable pour un identifiant inexistant](screenshots/s09-article-introuvable.png)

### Session 10

Back-office des catégories et des tags, messages de validation en français, pages 404 et 503 dans le layout du site.

![Formulaire de catégorie envoyé vide, avec les messages de validation en français](screenshots/s10-validation.png)

![Page 404 du site pour une adresse inconnue](screenshots/s10-404.png)

### Session 11

![Barre de navigation d'un utilisateur connecté, avec le message « Vous êtes connecté. »](screenshots/s11-connexion.png)

![Page 403 quand un auteur ouvre la modification de l'article d'un autre auteur](screenshots/s11-interdit.png)

## Comparaison avec le starter kit Livewire

| Critère | Mini-CMS (authentification manuelle) | Starter kit Livewire |
|---|---|---|
| Routes d'authentification | Routes `/inscription`, `/connexion` et `/deconnexion` dans `routes/web.php`, gérées par les contrôleurs `Auth\RegisterController` et `Auth\LoginController`. | Routes fournies par Laravel Fortify avec les écrans Livewire du kit. |
| Inscription | `Auth\RegisterController` utilise `Hash::make` et crée l'utilisateur. | `app/Actions/Fortify/CreateNewUser.php` valide les données puis crée l'utilisateur. |
| Connexion | `Auth\LoginController::store` utilise `Auth::attempt` puis `regenerate()`. | Contrôleur Fortify avec l'écran Livewire dédié. |
| Déconnexion | `Auth\LoginController::destroy` appelle `logout`, `invalidate()` et `regenerateToken()`. | Route Fortify et `app/Livewire/Actions/Logout.php` exécutent les mêmes opérations. |
| Limitation des tentatives | Absente dans Mini-CMS. | Cinq tentatives par minute par e-mail et adresse IP avec Fortify. |
| Mot de passe oublié | Absent dans Mini-CMS. | Fonctionnalité prévue par Fortify selon la configuration du kit. |
| Vérification de l'e-mail | Absente dans Mini-CMS. | Désactivée par défaut dans cette version si elle n'est pas cochée à l'installation ; Fortify peut fournir les fonctions. |
| Double authentification | Absente dans Mini-CMS. | Prise en charge disponible dans le starter kit selon les fonctionnalités activées. |
| Rôles et autorisations | Colonne `role`, Gates `manage-*`, `PostPolicy`, middleware `admin` et tests Pest écrits dans l'application. | Aucun rôle ni aucune règle métier automatique : Middleware, Gates et Policies restent à écrire. |
| Tests | Tests Pest pour l'authentification et les autorisations : `AuthTest`, `AuthorizationTest`, `AdminAccessTest` et `PostVisibilityTest`. | Tests PHPUnit du kit pour l'authentification, les réglages et le tableau de bord. |

Ce que je garderais du kit dans un vrai projet : les écrans, les routes et les protections d'authentification déjà fournies par Fortify permettraient d'éviter des erreurs courantes. Je garderais aussi une implémentation explicite des rôles et des Policies propres au projet, que le starter kit ne fournit pas.

### Session 12

![Page 403 « Réservé aux administrateurs. » pour un compte auteur sur /admin/tags](screenshots/s12-admin-interdit.png)

![Barre de navigation d'un compte auteur, sans les liens Catégories et Tags](screenshots/s12-menu-auteur.png)

### Session 13

![Postman : réponse JSON de GET /api/posts?per_page=2, avec data, links et meta](screenshots/s13-postman-liste.png)

![Postman : réponse 422 de GET /api/posts?per_page=500, avec le message en français](screenshots/s13-postman-422.png)

### Session 14

![Postman : POST /api/posts avec un jeton Bearer, onglet Body, réponse 201 Created](screenshots/s14-postman-201.png)

![Postman : PUT sur l'article d'un autre auteur, réponse 403](screenshots/s14-postman-403.png)

## Description

Mini-CMS est une application Laravel de publication contenant des articles, catégories, tags, comptes utilisateurs et rôles. Elle offre un site web, un back-office administrateur et une API JSON en lecture/écriture.

## Fonctionnalités

- Lecture publique des articles publiés.
- Création, modification et suppression des articles par les utilisateurs autorisés.
- Gestion des brouillons, des catégories et des tags.
- API paginée avec filtres par catégorie et par tag.
- Authentification Sanctum par jeton Bearer.

## API

### Endpoints

| Méthode | URI | Description |
|---|---|---|
| GET | `/api/posts` | Liste paginée des articles publiés |
| GET | `/api/posts/{post}` | Détail d'un article |
| POST | `/api/posts` | Créer un article |
| PUT/PATCH | `/api/posts/{post}` | Modifier un article |
| DELETE | `/api/posts/{post}` | Supprimer un article |
| GET | `/api/categories` | Liste des catégories avec le nombre d'articles publiés |
| GET | `/api/categories/{category}` | Détail d'une catégorie |
| GET | `/api/tags` | Liste des tags avec le nombre d'articles publiés |
| GET | `/api/tags/{tag}` | Détail d'un tag |
| POST | `/api/login` | Obtenir un jeton Sanctum |
| POST | `/api/logout` | Révoquer le jeton courant |

### Authentification par jeton

Envoyer `Accept: application/json` pour les réponses JSON. Pour une route protégée, envoyer aussi :

```text
Authorization: Bearer VOTRE_JETON
```

### Codes d'erreur

- `401` : jeton absent ou invalide.
- `403` : utilisateur authentifié mais non autorisé.
- `404` : ressource introuvable.
- `422` : données invalides ou slug inexistant.

### Exemple curl.exe

```bash
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

## Comptes de test

Après `php artisan migrate:fresh --seed`, le compte administrateur est `test@example.com` avec le mot de passe `password`. Deux autres comptes auteurs sont créés par la fabrique du seeder ; leurs adresses sont disponibles dans la base.

## Choix d'architecture

### Pourquoi les écritures de l'API passent par PostPolicy

La `PostPolicy` centralise les droits de lecture, modification et suppression. Le site et l'API utilisent donc la même règle : un auteur ne peut gérer que ses articles, tandis qu'un administrateur peut gérer tous les articles. Une modification de la règle s'applique aux deux portes sans duplication.

### Pourquoi preventLazyLoading est activé

`preventLazyLoading` est activé hors production pour détecter immédiatement une relation lue sans chargement anticipé. Une boucle qui affiche un auteur ou une catégorie sans `with()` produit alors une erreur visible au lieu d'une séquence de requêtes N+1 silencieuse.

### Pourquoi l'API utilise des jetons et non la session

Le groupe `api` ne dépend pas d'un cookie de session. Les applications mobiles, scripts et outils comme Postman présentent donc un jeton Bearer à chaque requête. Le jeton peut être révoqué à la déconnexion sans invalider une autre connexion ou appareil.