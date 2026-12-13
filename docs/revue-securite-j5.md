# Revue de sécurité - Jour 5

Revue réalisée le 13/12/2026 sur la version finale du jour 5.

## Checklist

| N° | Contrôle | État | Où / comment |
|---|---|---|---|
| 1 | Les requêtes PDO avec des données saisies sont préparées | OK | `TicketRepository` et `UserRepository` utilisent `prepare()` et `execute()` avec des paramètres nommés. Seul `findAll()` utilise `query()`, sans donnée saisie. `PDO::ATTR_EMULATE_PREPARES` est à `false` dans `Database` |
| 2 | Les données affichées sont échappées avec htmlspecialchars | OK | Toutes les valeurs texte des pages (`index.php`, `show.php`, `create.php`, `login.php`, `views/`) passent par `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. Les identifiants sont convertis avec `(int)`. Les classes des badges viennent de tableaux fixes |
| 3 | Les champs obligatoires sont contrôlés côté serveur | OK | `TicketService::createTicket()` refuse un titre vide, un titre de plus de 180 caractères et une description de moins de 10 caractères, même si l'attribut `required` est retiré du formulaire |
| 4 | Statut et priorité appartiennent à une liste autorisée | OK | `in_array(..., true)` sur `$priorities` et `$statuses` dans `TicketService`, plus les `ENUM` de `schema.sql` |
| 5 | Les erreurs techniques ne sont pas affichées | Corrigé | Erreur de connexion : message « Connexion à la base impossible. », détail dans le journal. `PDOException` et erreurs inattendues interceptées dans le Controller avec un message générique et `error_log()` (ANO-06). Limite : voir L-01 |
| 6 | Les identifiants MySQL ne sont pas dans le dépôt | OK | Connexion lue avec `getenv()`. `.env` est dans `.gitignore`, `.env.example` ne contient que des valeurs d'exemple. Les valeurs par défaut de `Database` sont celles de WAMP en local (root sans mot de passe) |
| 7 | Mots de passe hachés et pages réservées protégées | OK | `password_hash()` dans `seed.php`, `password_verify()` dans `AuthService`, `session_regenerate_id(true)` à la connexion. `index.php`, `create.php` et `show.php` redirigent vers `login.php` sans session. Un utilisateur simple ne voit que ses tickets et ne peut pas changer un statut |
| 8 | Modifications en POST avec protection CSRF | OK | Création, changement de statut et connexion sont en POST avec un jeton `csrf_token` vérifié par `hash_equals()`. Un jeton absent ou faux renvoie une erreur 403 |

## Tests effectués

| Test | Résultat |
|---|---|
| Titre avec apostrophes (« L'écran ne s'allume plus ») | Enregistré et affiché tel quel (tests/security.php) |
| Tentative d'injection SQL (`x' OR '1'='1`) | Enregistrée comme du texte (tests/security.php) |
| Balise HTML dans le titre (`<b>Test</b>`, ticket 7) | Affichée en texte, non interprétée (Captures/3.3-apostrophes-html.png) |
| Priorité « critique » envoyée hors formulaire | Refusée : « Priorité invalide. » (Captures/3.3-priorite-invalide.png) |
| Statut « resolu » envoyé hors formulaire | Refusé : « Statut invalide. » |
| Base inaccessible (port 9999) | « Connexion à la base impossible. », sans mot de passe ni requête |
| Champ envoyé en tableau (`title[]=x`) | « Erreur technique lors de l'enregistrement. », détail dans le journal PHP |
| Formulaire sans jeton CSRF | HTTP 403 « Requete non autorisee. » |
| Ticket d'un autre utilisateur (Alice sur le ticket 8) | HTTP 403 « Accès refusé à ce ticket. » |

## Corrections effectuées

- ANO-02 : contrôle de la longueur du titre dans le Service (le `maxlength` HTML ne suffit pas).
- ANO-06 : interception des erreurs inattendues dans `TicketController::store()` et `updateStatus()`, journalisées avec `error_log()`.
- Page de détail protégée : redirection sans session, 404 si le ticket n'existe pas, 403 si l'utilisateur n'y a pas accès.

## Limites connues

- L-01 : `display_errors` est activé dans la configuration de développement de WAMP. Une requête forgée sur login.php (`email[]=x`) affiche encore une erreur PHP. En production, `display_errors` doit être désactivé et `log_errors` activé.
- L-02 : `sql_mode` est vide sur MySQL de WAMP. Une donnée invalide peut être tronquée au lieu d'être refusée. Le mode strict doit être activé en production.
- L-03 : la déconnexion se fait par un lien GET, sans jeton CSRF.
- L-04 : pas de limite du nombre de tentatives de connexion.
- L-05 : Bootstrap est chargé depuis un CDN, sans contrôle d'intégrité.
