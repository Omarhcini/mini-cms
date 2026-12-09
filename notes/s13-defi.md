# Session 13 - Défi

/api/posts/3 affiche tags avec des noms : oui
/api/posts ne contient aucun body, /api/posts/3 en contient un : oui
Aucune LazyLoadingViolationException : oui

Pourquoi ne pas envoyer body dans la liste, et qui en profite ?

La liste reste légère : moins d’octets sont transmis et le téléphone ou le navigateur charge rapidement plusieurs articles. Le client demande ensuite le `body` seulement quand il ouvre un article.

Un brouillon renvoie 403. Quel avantage aurait un 404 pour un brouillon ?

Un 404 ne révèle pas qu’un brouillon existe pour ce numéro, alors que 403 confirme son existence. Mini-CMS conserve toutefois la même règle que la page web grâce à `PostPolicy::view`, conformément à la session 12.
