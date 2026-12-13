# Recette fonctionnelle - Jour 5

Recette réalisée le 13/12/2026 sur WAMP (PHP 8.5.13, MySQL 9.7.4), avec la base `helpdesk` et les comptes fictifs de `database/seed.php` (mot de passe `MotDePasseTest123!`) :

- camille@example.test et alice@example.test : rôle user
- thomas@example.test : rôle technician

URL : http://localhost/helpdesk-php-j1/public/login.php

Statuts possibles : PASS, FAIL, BLOCKED, N/A.

## Pages et actions disponibles

| Page | Action |
|---|---|
| login.php | Connexion (e-mail + mot de passe) |
| index.php | Liste des tickets, changement de statut (technicien ou admin) |
| create.php | Création d'un ticket |
| show.php?id=X | Détail d'un ticket |
| logout.php | Déconnexion |

## Scénarios

Passage 1 : version du jour 4, avant corrections. Passage 2 : version finale, après corrections. Les captures viennent d'un troisième passage manuel dans Firefox, sur les tickets 18 et 19.

| ID | Scénario | Données et action | Résultat attendu | Résultat observé (passage 2) | Passage 1 | Passage 2 | Preuve |
|---|---|---|---|---|---|---|---|
| REC-01 | Ouverture de l'application | Ouvrir login.php | La page s'affiche sans erreur | Page de connexion Bootstrap affichée (HTTP 200). Un mauvais mot de passe affiche « Identifiants invalides. » | PASS | PASS | Captures/3.1-rec-01-connexion.png |
| REC-02 | Affichage de la liste | Se connecter avec thomas | Les tickets existants sont affichés | Tous les tickets sont listés avec badges de priorité et de statut. Camille ne voit que ses tickets | PASS | PASS | Captures/3.1-rec-02-liste.png |
| REC-03 | Création valide | Camille : titre « Recette J5 - ecran qui clignote », description de 40 caractères, priorité normal | Le ticket est enregistré et identifiable | Redirection vers la liste avec « Le ticket n°10 a été créé. ». En base : ticket 10, statut open, user_id 1 | PASS (ticket 8) | PASS (ticket 10) | Captures/3.1-rec-03-creation-valide.png |
| REC-04 | Création invalide | Titre vide ou en espaces, description « Cassee », priorité « critique », titre de 200 caractères | Les champs sont signalés et aucun ticket invalide n'est créé | Messages « Le titre est obligatoire. », « La description est trop courte. », « Priorité invalide. », « Le titre ne doit pas dépasser 180 caractères. ». Aucun ticket créé | FAIL (ANO-02) | PASS | Captures/3.1-rec-04-creation-invalide.png |
| REC-05 | Détail d'un ticket | Cliquer sur « Consulter » du ticket 8 | Les données du ticket sélectionné sont affichées | Titre, priorité, statut, description et dates du ticket 8 | FAIL (ANO-01) | PASS | Captures/3.1-rec-05-detail.png |
| REC-06 | Identifiant inexistant | Ouvrir show.php?id=999999, ?id=abc et sans id | Une réponse contrôlée est présentée | Page « Erreur » avec « Ticket introuvable. » (HTTP 404) et bouton de retour | BLOCKED (ANO-01) | PASS | Captures/3.1-rec-06-ticket-inexistant.png |
| REC-07 | Changement de statut | Thomas passe le ticket 8 à waiting | Le statut est modifié selon les règles prévues | « Le statut du ticket n°8 a été modifié. », badge mis à jour, statut waiting en base. Un statut inconnu est refusé (« Statut invalide. »), Camille est refusée (« Seuls les techniciens et les administrateurs peuvent modifier le statut. ») | PASS | PASS | Captures/3.1-rec-07-changement-statut.png |
| REC-08 | Accès non autorisé | Ouvrir index.php, create.php ou show.php sans être connecté. Alice ouvre le ticket 8 de Camille | Une page protégée n'est pas accessible sans autorisation | Redirection vers login.php. Alice obtient « Accès refusé à ce ticket. » (HTTP 403). Un formulaire sans jeton CSRF valide est refusé (HTTP 403) | PASS | PASS | Captures/3.1-rec-08-acces-refuse.png |

## Anomalies

| ID | Comportement observé | Comportement attendu | Reproduction | Couche | Correction | Non-régression |
|---|---|---|---|---|---|---|
| ANO-01 | Aucune page de détail : show.php renvoie une erreur 404 d'Apache | Le détail d'un ticket est consultable | Ouvrir show.php?id=8 | Controller, View | `public/show.php`, `TicketController::show()`, `views/errors/error.php` et `TicketNotFoundException` (404 si le ticket n'existe pas, 403 si l'accès est refusé) | REC-05, REC-06, REC-08 et tests/security.php OK |
| ANO-02 | Un titre de 200 caractères est accepté et tronqué à 180 en base (ticket 9), car MySQL de WAMP n'est pas en mode strict | Le titre trop long est refusé | Envoyer un titre de 200 caractères (le `maxlength` HTML se contourne) | Service | Contrôle de la longueur avec `mb_strlen()` dans `TicketService::createTicket()` | 181 caractères refusés, 180 caractères accentués acceptés (ticket 12), création normale OK |
| ANO-03 | La liste des statuts présélectionne toujours « open » | Le statut actuel est présélectionné | Ouvrir la liste avec thomas : le ticket 7 (in_progress) affiche « open » | View | Attribut `selected` sur le statut actuel dans `index.php` | REC-07 OK |
| ANO-04 | Aucun message après une création ou un changement de statut | Un message de confirmation s'affiche une fois | Créer un ticket : retour silencieux à la liste | Controller, View | `$_SESSION['success']` dans le Controller, affiché puis supprimé dans `index.php` | REC-03 et REC-07 OK, le message disparaît au rechargement |
| ANO-05 | Page sans mise en forme, sans navigation, erreur de création affichée en haut de la page | Interface Bootstrap cohérente, erreur près des champs | Ouvrir index.php | View | Layout `views/layout/`, Bootstrap 5, page `create.php`, labels `for`/`id`, badges | Navigation liste, création, détail vérifiée, affichage mobile (375 px) vérifié |
| ANO-06 | Une requête forgée avec `title[]=x` ou `status[]=x` provoque une erreur PHP qui affiche le chemin des fichiers | Message contrôlé, détail dans le journal | Envoyer le formulaire avec un champ en tableau (curl ou outils de développement) | Controller | `catch (Throwable $e)` + `error_log()` dans `store()` et `updateStatus()` | Message « Erreur technique… », erreur écrite dans c:/wamp64/logs/php_error.log, création et changement de statut normaux OK |

## Tests automatisés rejoués

Après les corrections, depuis la racine du projet :

- php tests/connection.php : connexion réussie
- php -d zend.assertions=1 tests/ticket-crud.php : tous les tests passés
- php -d zend.assertions=1 tests/authentication.php : tous les tests passés
- php -d zend.assertions=1 tests/security.php : tous les tests passés

## Limites connues

- L-01 : sur login.php, un champ e-mail envoyé en tableau (`email[]=x`) provoque encore une erreur PHP visible, car `display_errors` est activé dans la configuration de développement de WAMP. En production, `display_errors` doit être désactivé.
- L-02 : MySQL de WAMP n'est pas en mode strict (`sql_mode` vide). Un texte non UTF-8 envoyé par une requête forgée est enregistré vide (ticket 11). Un navigateur envoie toujours de l'UTF-8. Le mode strict doit être activé en production.
- L-03 : les erreurs de validation s'affichent une par une dans une alerte en haut du formulaire, pas sous chaque champ, et les valeurs saisies ne sont pas conservées.
- L-04 : `database/seed.php` ne peut être lancé qu'une fois (e-mails uniques) et `database/schema.sql` doit être importé dans une base vide.
- L-05 : l'attribution d'un ticket à un technicien, la recherche et la pagination ne sont pas réalisées.
- L-06 : tests/TicketServiceTest.php et examples/demo_controller.php ne fonctionnent plus depuis le jour 4 (TicketService utilise MySQL). Ils fonctionnent sur la branche j3.

## Données créées pendant la recette

Tickets 8 à 12 de la base locale `helpdesk` (données fictives). Les tickets 9 (titre tronqué), 11 (titre vide) et 12 (180 « é »), traces des tests d'anomalies, ont été supprimés après la recette.
