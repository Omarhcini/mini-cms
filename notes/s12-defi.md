# Session 12 - Défi

1. Pourquoi role n'est-il pas dans #Fillable, et comment votre contrôleur le modifie-t-il quand même ?

La propriété `role` est protégée hors de `#[Fillable]` pour empêcher l'inscription ou une requête contenant un champ `role` de lui attribuer un rôle arbitraire. Le contrôleur de gestion des rôles prend uniquement une valeur validée par `UpdateUserRoleRequest`, affecte directement `$user->role`, puis appelle `save()`.

2. Pourquoi le callback de Gate::before doit-il renvoyer null, et non false, pour un auteur ?

`false` refuse définitivement toute autorisation avant que Laravel puisse consulter un Gate ou une méthode de Policy. `null` signifie qu'il n'y a pas d'avis : Laravel continue ensuite avec les règles normales, ce qui permet à un auteur de modifier ses propres articles.
