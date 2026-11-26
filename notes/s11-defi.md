# Session 11 - Défi

/mes-articles ne montre que mes articles, brouillons compris : oui
Un visiteur qui ouvre /mes-articles arrive sur /connexion : oui
Le cookie remember_web_ apparaît quand la case est cochée : oui
Les deux nouveaux tests passent et php artisan test est vert : oui

Pourquoi partir de $request->user()->posts() plutôt que de Post::all() filtré à la main ?
Parce que la relation applique déjà le filtre sur user_id, et que l'identité vient de la
session, jamais d'un paramètre de l'URL ou d'un champ de formulaire que l'on pourrait
modifier. Il n'y a pas de filtre à oublier, donc pas de risque de montrer les articles
d'un autre utilisateur.