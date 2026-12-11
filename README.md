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