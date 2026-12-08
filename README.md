# Contexte
Le compte-rendu de mon j1 est déjà disponible sur la branche compte-rendu-j1 du github : https://github.com/ArtieGC/helpdesk-php-j1

# Helpdesk
Application interne de gestion des incidents informatiques, en PHP orienté objet.

# Prérequis
Le TP demande d'être écrit en PHP 8.4, pour des raisons pratiques ma version de PHP est PHP 8.5

# Exécution
php index.php
php tests/test-ticket.php

# Fonctionnalités
- Créer et afficher un ticket
- Modifier son titre et sa priorité
- Changer son état et le fermer
- Refuser les valeurs invalides

# Remarques
J'ai préféré paufiné les activités obligatoires plutôt que de passer aux complémentaires de manière à ce qu'un maximum de bugs soient évités d'office.
Par exemple j'ai rajouté des valeurs par défaut pour que si un ticket posséde des objets vides il y est quand même une valeur par défaut

De plus mes fichiers modélisations et bilan-j1 sont disponibles en .md et en .pdf dans le dossier /docs
