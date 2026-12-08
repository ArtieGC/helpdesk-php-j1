# Bilan du Jour 1

**1. Quelle est la différence entre une classe et un objet ?**
La classe est le modèle (`Ticket`), l'objet est un exemplaire créé à partir de ce modèle (`$ticket1`).

**2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?**
La classe définit une structure commune, et chaque objet possède ses propres valeurs.

**3. Quel est le rôle du constructeur ?**
Il est appelé automatiquement avec `new` et initialise l'objet.

**4. À quoi servent les propriétés ?**
À stocker les informations d'un objet (titre, priorité, état).

**5. Quelle est la différence entre une propriété et une méthode ?**
Une propriété est une donnée, une méthode est une action.

**6. Pourquoi utilise-t-on des propriétés privées ?**
Pour empêcher leur modification directe depuis l'extérieur de la classe.

**7. Quel est le rôle d'une méthode publique ?**
Permettre à l'extérieur d'utiliser l'objet de façon contrôlée.

**8. Pourquoi faut-il contrôler les valeurs reçues par une méthode ?**
Pour éviter d'enregistrer des données incohérentes (titre vide, priorité inconnue).

**9. Quelle différence existe entre une méthode d'instance et une méthode statique ?**
Une méthode d'instance s'appelle sur un objet (`$ticket->close()`), une méthode statique sur la classe (`EmailValidator::isValid()`), sans créer d'objet.

**10. Pourquoi séparer la classe Ticket du fichier qui exécute le scénario ?**
Pour avoir un code plus lisible, réutilisable et facile à maintenir.
