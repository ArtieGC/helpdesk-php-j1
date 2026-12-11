# Bilan Jour 3

## 1.
L'entité représente un objet métier (Ticket : titre, statut, close()). Le repository sert seulement à stocker et retrouver ces objets (save, findById, findAll, delete). Ticket ne sait pas où il est rangé, et InMemoryTicketRepository ne connaît aucune règle métier.

## 2.
Le service applique les règles métier (titre obligatoire, pas de double fermeture). L'accès aux données, c'est le rôle du repository. Au jour 4, pour passer à MySQL, on changera seulement le repository, pas les règles.

## 3.
Il reçoit la demande, appelle la bonne méthode du service, puis renvoie le résultat ou affiche le message d'erreur. Il ne décide rien : par exemple, il ne vérifie pas lui-même si un ticket est déjà fermé.

## 4.
TicketService reçoit un TicketRepositoryInterface, pas un InMemoryTicketRepository. Tout repository qui respecte le contrat fonctionne, donc on pourra brancher un repository MySQL sans toucher au service.

## 5.
Les objets reçoivent leurs dépendances par le constructeur au lieu de les créer eux-mêmes : index.php crée le repository, le donne au service, puis donne le service au contrôleur. On peut donc changer d'implémentation, ou mettre un faux repository dans les tests, sans modifier les classes.

## 6.
Faire fonctionner l'autoloading Composer sur mon PC Windows (PHP et Composer pas installés, passage par WAMP), et générer les identifiants des tickets sans base de données.

## 7.
Remplacer le repository en mémoire par un repository MySQL avec PDO pour garder les tickets, utiliser TicketNotFoundException et une enum pour les statuts, et ajouter l'affectation d'un ticket à un technicien.
