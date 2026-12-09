# Helpdesk
Application interne de gestion des incidents informatiques, en PHP orienté objet.

# Jour 1

## Prérequis
Le TP demande d'être écrit en PHP 8.4, pour des raisons pratiques ma version de PHP est PHP 8.5

## Exécution 
php index.php
php tests/test-ticket.php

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

# Exécution
php index.php
php tests/test-ticket.php
php tests/UserTest.php avec "php -d zend.assertions=1 tests/TicketTest.php"

# Remarques jour 2
L'activité 1 ne contient pas de modidifications en dehors des consignes à part la vérification qui renvoie "Tout les tests sont passés" si toutes les assertions sont vérifiées. Plus rapide qe de vérifier asserttion par assertion.

Le fichier /Entity/UserOld.php est le fichier correspondant à l'activité 1 tandis que User.php correspond à la classe User à partir de l'activité 2.
La conséquence est que tout les fichiers /.../---old.- sont des fichiers correspondant à l'activité 1 et cassés par l'activité 2 (toujours fonctionnels sur la branche j1 du gitHub)

Dans l'activité 2, mes  méthodes sont nommées légérement différemment car je les avaient crées plus tôt et pas envie de les changer pour ne rien casser donc :
- getName() s'appelle getFullName
- getDisplayName() affiche aussi l'email (j'ai trouvé que ça pouvait être pratique)
