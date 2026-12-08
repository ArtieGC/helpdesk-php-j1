# Modélisation du Helpdesk, Activité 1

# Helpdesk
Application interne de gestion des incidents informatiques, en PHP orienté objet.

# Contexte
Une entreprise a des défaillances techniques, pour aider les techniciens à les résoudre un "helpdesk" doit être créé, celui ci doit permettre aux techniciens de voir les tickets créés par les utilisateurs qui pourront donc créer des tickets. Ces tickets doivent être consultables et modifiables. Ils doivent contenir un ID, un titre, une description, une priorité, un état et une date de création.

# 2.Éléments objets métiers
Le **Ticket** et **l'utilisateur** sont les éléments qui représentent les objets métiers

# 3.Distinguer les informations
Les informations stockées seront celles présentes dans a colonne "Propriétés" du tableau ci-dessous (# 6), de mêmepour les actions qui sont dans la colonne comportement

# 4 & 5. Proposer les propriétés et les comportements de chaque objet
Les propriétés de chaque objet se situent dans la colonne "Propriétés" du tableau tout comme les comportements se situent dans la colonne "Comportement"

# 6; Tableau
| Objet | **Propriétés** | *Comportements* |
|---|---|---|
| Ticket | **Identifiant, titre, decription, priorité, état, date de création** | *Identifier le ticket, afficher, modifier le titre, changer la priorité* |
| Utilisateur | **Identifiant, Nom, Prénom, e-mail** | *Afficher les informations, modifier l’e-mail* | 