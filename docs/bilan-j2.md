# Bilan Jour 2

## 1. Pourquoi un ticket ne doit-il pas hériter de User ?
Un ticket n'est pas un utilisateur ("est un" est faux). Il a un créateur : c'est une relation "possède un", donc une association entre deux objets.

## 2. Quel est l'intérêt de rendre User abstraite ?
User regroupe ce qui est commun (id, nom, e-mail) sans pouvoir être instanciée. On est obligé de créer un Client ou un Technician, et on évite de dupliquer le code.

## 3. Quelle différence existe-t-il entre une classe abstraite et une interface ?
Une classe abstraite contient du code et des propriétés partagés par ses enfants (extends). Une interface ne contient que des méthodes à implémenter, un contrat (implements), et une classe peut en implémenter plusieurs.

## 4. Pourquoi utiliser une interface pour les notifications ?
Elle impose getNotificationMessage() à tous les objets notifiables, quelle que soit leur classe (Ticket, Comment...).

## 5. Quel est l'intérêt du polymorphisme dans une application qui doit évoluer ?
On peut traiter des objets différents de la même façon. Pour ajouter une nouvelle classe, il suffit qu'elle respecte le contrat : le code existant ne change pas.

## 6. Pourquoi est-il préférable qu'un service dépende d'une interface plutôt que d'une classe concrète ?
Il n'est pas lié à une classe précise : on peut la remplacer (par exemple un autre canal de notification) sans modifier le service.

## 7. Dans quel cas une relation entre objets est-elle préférable à l'héritage ?
Quand la phrase "A est un B" est fausse mais que "A possède un B" ou "A utilise un B" est vraie. Exemple : un ticket possède un créateur et des commentaires.
