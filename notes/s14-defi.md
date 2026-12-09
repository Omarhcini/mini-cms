# Session 14 - Défi

Connexion enregistre le jeton toute seule : oui
Créer un article répond 201 sans copier le jeton : oui
Le fichier exporté ne contient aucun jeton : oui

Le dépôt est public. Que risquez-vous si le fichier exporté contient un jeton, et comment l'annuler ?

N’importe qui peut agir comme l’utilisateur tant que le jeton reste valable. Il faut appeler `/api/logout` avec ce jeton ou supprimer sa ligne dans `personal_access_tokens`.

Pourquoi les écritures de l’API passent-elles par les Form Requests et PostPolicy plutôt que par des règles écrites dans Api\PostController ?

Les Form Requests et la PostPolicy centralisent les règles pour le site et l’API. Une modification est ainsi appliquée aux deux portes sans contradiction ni duplication.
