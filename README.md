# Helpdesk
Application interne de gestion des incidents informatiques, en PHP orienté objet.

# Jour 1

## Prérequis
Le TP demande d'être écrit en PHP 8.4, pour des raisons pratiques ma version de PHP est PHP 8.5

## Exécution 
- php index.php
- php tests/test-ticket.php

## Fonctionnalités
- Créer et afficher un ticket
- Modifier son titre et sa priorité
- Changer son état et le fermer
- Refuser les valeurs invalides

## Remarques jour 1
J'ai préféré paufiné les activités obligatoires plutôt que de passer aux complémentaires de manière à ce qu'un maximum de bugs soient évités d'office.
Par exemple j'ai rajouté des valeurs par défaut pour que si un ticket posséde des objets vides il y est quand même une valeur par défaut
Le compte-rendu de mon j1 est déjà disponible sur la branche compte-rendu-J1 du github : https://github.com/ArtieGC/helpdesk-php-j1

De plus mes fichiers modélisations et bilan-j1 sont disponibles en .md et en .pdf dans le dossier /docs

# Jour 2

## Exécution

Depuis la racine du projet :

- php index.php
- php examples/demo_relations.php
- php examples/demo_inheritance.php
- php examples/demo_polymorphism.php

## Tests

- php tests/test-ticket.php
- php -d zend.assertions=1 tests/TicketTest.php
- php -d zend.assertions=1 tests/UserTest.php
- php -d zend.assertions=1 tests/NotificationTest.php


## Remarques jour 2
L'activité 1 ne contient pas de modidifications en dehors des consignes à part la vérification qui renvoie "Tout les tests sont passés" si toutes les assertions sont vérifiées. Plus rapide qe de vérifier asserttion par assertion.

Tout les fichiers /.../---old.php sont des fichiers correspondant à l'activité 1 et cassés par l'activité 2 ou par le TP2 en général (toujours fonctionnels sur la branche j1 du gitHub)

Dans l'activité 2, mes  méthodes sont nommées légérement différemment car je les avaient crées plus tôt et pas envie de les changer pour ne rien casser donc :
- getName() s'appelle getFullName
- getDisplayName() affiche aussi l'email (j'ai trouvé que ça pouvait être pratique)

## Activité 3 : interface et polymorphisme
J'ai créé l'interface NotifiableInterface (dossier src/Contract) qui impose la méthode getNotificationMessage(). Ticket et Comment l'implémentent.

La fonction displayNotification() accepte un NotifiableInterface : elle fonctionne avec un ticket ou un commentaire sans connaître leur classe, et sans instanceof. On pourrait ajouter une nouvelle classe notifiable sans la modifier.

Le message d'un commentaire n'indique pas le numéro du ticket, car Comment ne connaît pas son ticket. J'ai préféré ne pas modifier son constructeur pour ne rien casser.

# Jour 3

## Prérequis d'exécution
Dans le bash à la racine du projet (je suis sur linux) :
- sudo dnf install composer
- git clone
- cd helpdesk-php-j1
- composer dump-autoload
J'ai aussi crée le fichier composer.json pour la configuration de composer
Passage à PHP 8.5 et WAMP à partir du jour 3 activité 2, étant en cours sur Nice j'étais à la base sur mon ordi portable tournant sur Linux avec LAMP. Etant maintenant chez moi je tourne sur mon PC principal sous windows. (Donc pas de changement majeur étant donné que nous ne nécessitions pas l'utilisation dee wamp jusque là)

## Structure
- src/Entities : objets métier (Ticket, User, Client, Technician, Comment)
- src/Repositories : accès aux données (TicketRepositoryInterface, InMemoryTicketRepository)
- src/Services : règles métier (TicketService)
- src/Controllers : coordination des demandes (TicketController)
- src/Exceptions : exceptions spécifiques (vide pour l'instant)
- public/index.php : point d'entrée, scénario complet

## Exécution
Depuis la racine du projet :
- php public/index.php
- php examples/demo_repository.php
- php examples/demo_controller.php
- php examples/demo_relations.php
- php examples/demo_inheritance.php
- php examples/demo_polymorphism.php

## Fonctionnalités
- Enregistrer, retrouver, lister et supprimer des tickets (repository en mémoire, sans SQL)
- Créer un ticket : titre et description obligatoires, statut initial "ouvert", demandeur obligatoire
- Consulter un ticket : erreur "Ticket introuvable : identifiant X." s'il n'existe pas
- Fermer un ticket : refusé s'il est déjà fermé
- Supprimer un ticket : erreur si le ticket n'existe pas

## Tests
- php tests/test-ticket.php
- php -d zend.assertions=1 tests/TicketTest.php
- php -d zend.assertions=1 tests/UserTest.php
- php -d zend.assertions=1 tests/NotificationTest.php
- php -d zend.assertions=1 tests/TicketServiceTest.php

## Limites connues
- Les tickets sont stockés en mémoire : ils disparaissent à la fin du script.
- Les erreurs utilisent RuntimeException et InvalidArgumentException, pas encore d'exception personnalisée (activité 7).
- Le statut est une chaîne de caractères ("ouvert", "en_cours", "ferme"), pas encore une enum (activité 8).

# Remarques jour 3
La fin de l'activité 1 est disponible comme demandé au commit `feat: organize project architecture`.
Bilan dans docs/bilan-jour-3.md.

## Fonctions PHP hors cours utilisées
| Élément | Où | Utilité |
|---|---|---|
| `??` | `InMemoryTicketRepository::findById()` | Renvoie `null` si l'id n'existe pas, sans erreur « undefined index ». Remplace un `if (isset(...))` en une ligne. |
| `isset()` / `unset()` | `InMemoryTicketRepository::delete()` | `isset()` vérifie que le ticket existe, `unset()` le retire du tableau. C'est la façon standard de supprimer une case. |
| `array_values()` | `InMemoryTicketRepository::findAll()` | Renvoie une liste indexée 0, 1, 2… au lieu du tableau indexé par id. |
| `max()` | `TicketService::createTicket()` | Calcule le prochain id (plus grand id + 1), comme un auto-incrément en mémoire. |

# Jour 4

## Prérequis d'exécution
Dans PowerShell à la racine du projet (WAMP avec PHP 8.5, MySQL 9.7 et l'extension pdo_mysql) :
- composer dump-autoload
- importer database/schema.sql dans phpMyAdmin (crée la base helpdesk et ses tables)
- php database/seed.php (crée les utilisateurs de test)

Les paramètres de connexion sont des variables d'environnement, listées dans .env.example. Par défaut ce sont ceux de WAMP (root sans mot de passe, port 3306).

## Exécution
- http://localhost/helpdesk-php-j1/public/login.php
- Comptes de test, mot de passe MotDePasseTest123! : camille@example.test et alice@example.test (user), thomas@example.test (technician)

## Tests
- php tests/connection.php
- php -d zend.assertions=1 tests/ticket-crud.php
- php -d zend.assertions=1 tests/authentication.php
- php -d zend.assertions=1 tests/security.php

## Base de données
La base helpdesk contient deux tables, users et tickets, chacune avec un id auto-incrémenté comme clé primaire. La clé étrangère tickets.user_id pointe vers users.id avec ON DELETE RESTRICT : on ne peut pas créer un ticket pour un utilisateur qui n'existe pas, ni supprimer un utilisateur qui a encore des tickets. Un ticket doit toujours avoir un auteur pour savoir qui l'a demandé et qui a le droit de le consulter. L'e-mail est unique car il sert d'identifiant de connexion : deux comptes avec le même e-mail seraient impossibles à distinguer. Les mots de passe sont stockés hachés, jamais en clair.

## Fonctionnalités
L'utilisateur se connecte avec son e-mail et son mot de passe, puis arrive sur la liste des tickets, accessible uniquement une fois connecté, avec un lien pour se déconnecter. Il peut créer un ticket avec un titre obligatoire, une description d'au moins 10 caractères et une priorité (low, normal, high, urgent) ; le ticket démarre au statut open. Un utilisateur simple ne voit que ses propres tickets. Un technicien ou un administrateur voit tous les tickets et peut changer leur statut (open, in_progress, waiting, closed).

## Tests de sécurité réalisés
Un titre avec des apostrophes et une tentative d'injection SQL sont enregistrés comme du simple texte grâce aux requêtes préparées. Une balise HTML saisie dans un ticket s'affiche en texte au lieu d'être interprétée grâce à htmlspecialchars. Un formulaire envoyé sans jeton CSRF ou avec un mauvais jeton est refusé (erreur 403 « Requete non autorisee. »). Sans être connecté, la page des tickets redirige vers login.php. Un utilisateur ne peut pas consulter le ticket d'un autre, et un utilisateur simple ne peut pas changer un statut. Ces cas sont vérifiés par tests/security.php et par les captures du dossier Captures.

# Remarques jour 4
J'ai suivi le Cours4 : le repository et le service prennent des paramètres simples plutôt que des objets Ticket, car mon entité Ticket utilise des valeurs en français ("normale", "ouvert") qui ne correspondent pas au schéma SQL du TP.
Les redirections sont relatives (login.php et pas /login.php) car WAMP sert le projet dans un sous-dossier.
AUtres :
- Le repository renvoie des tableaux, pas encore des objets Ticket (Partie 3).
- tests/TicketServiceTest.php et examples/demo_controller.php ne tournent plus car TicketService utilise maintenant MySQL. Ils restent fonctionnels sur la branche j3.
- seed.php ne peut être lancé qu'une fois (e-mails uniques).

## Fonctions PHP hors cours utilisées
| Élément | Où | Utilité |
|---|---|---|
| `getenv()` | `Database::getConnection()` | Lit les paramètres de connexion, avec une valeur par défaut grâce à `?:`. |
| `static` / `self::` | `Database` | Garde une seule connexion partagée par toute l'application. |
| `password_hash()` / `password_verify()` | `seed.php` / `AuthService` | Hache le mot de passe, puis le vérifie sans jamais le comparer en clair. |
| `session_regenerate_id()` / `session_destroy()` | `login.php` / `logout.php` | Change l'identifiant de session à la connexion et supprime la session à la déconnexion. |
| `isset()` / `strlen()` | `index.php` / `TicketService` | Vérifie qu'un utilisateur est connecté, et la longueur de la description. |
| `if (...): ... endif;` | `login.php`, `index.php` | Syntaxe du `if` plus lisible au milieu du HTML. |

# Jour 5

## Présentation
Le jour 5 stabilise, teste et livre l'application : un utilisateur dépose et suit ses tickets, un technicien les traite.

## Fonctionnalités disponibles
Connexion, liste, création, détail et changement de statut des tickets sont fonctionnels. Un utilisateur simple ne voit que ses tickets. L'attribution à un technicien, la recherche et la pagination ne sont pas réalisées.

## Technologies
PHP 8.5, MySQL avec PDO, Bootstrap 5.3 et l'autoload de Composer.

## Prérequis
PHP 8.4 ou plus avec pdo_mysql et mbstring, MySQL ou MariaDB, et Composer (WAMP fournit le reste).

## Installation
Cloner le dépôt dans C:\wamp64\www puis lancer `composer dump-autoload` à la racine.

## Configuration de la base de données
Importer database/schema.sql dans phpMyAdmin sur un serveur sans base helpdesk, puis lancer `php database/seed.php` une seule fois. La connexion utilise les variables de .env.example, sinon les valeurs de WAMP (root sans mot de passe).

## Lancement
Avec WAMP : http://localhost/helpdesk-php-j1/public/login.php. Sans WAMP : `php -S localhost:8000 -t public`, puis http://localhost:8000/login.php.

## Comptes de démonstration (fictifs uniquement)
camille@example.test et alice@example.test (user), thomas@example.test (technician), mot de passe MotDePasseTest123!.

## Tests et recette
Les tests du jour 4 se lancent toujours de la même façon. La recette, la revue de sécurité et la checklist de livraison sont dans docs/ (recette-j5.md, revue-securite-j5.md, livraison-j5.md), les captures dans Captures/.

## Limites connues
Voir docs/recette-j5.md et docs/revue-securite-j5.md.

## Auteur et contexte pédagogique
Arthur (ArtieGC), formation PHP 8 et POO de l'IPSSI.

# Remarques jour 5
La recette a révélé six anomalies, toutes corrigées, dont l'absence de page de détail et un titre trop long tronqué en base. Elles sont décrites dans docs/recette-j5.md.

## Fonctions PHP hors cours utilisées
| Élément | Où | Utilité |
|---|---|---|
| `mb_strlen()` | `TicketService` | Compte les caractères et non les octets, pour respecter la limite de 180 caractères même avec des accents. |
| `unset()` | `index.php` | Affiche le message de succès une seule fois. |
| `? :` (ternaire) | `index.php` | Présélectionne le statut actuel. |
