# Livraison - Jour 5

- Dépôt : https://github.com/ArtieGC/helpdesk-php-j1 (public)
- Branches de livraison : `main` et `j5`
- Commit final : « Ajoute les questions de recul », juste après « TP 5 fin »
- Tag : `v1.0.0`, posé sur le commit final

## Checklist fonctionnelle et technique

| Contrôle | État | Preuve |
|---|---|---|
| L'application démarre localement | OK | REC-01, Captures/3.1-rec-01-connexion.png |
| La connexion à MySQL fonctionne | OK | php tests/connection.php |
| La liste des tickets est consultable | OK | REC-02, Captures/3.1-rec-02-liste.png |
| La création d'un ticket valide fonctionne | OK | REC-03, ticket 10 |
| Les données invalides sont refusées | OK | REC-04, docs/recette-j5.md |
| Le détail d'un ticket est cohérent | OK | REC-05, Captures/3.1-rec-05-detail.png |
| Les fonctions de statut / attribution sont testées si présentes | OK pour le statut, attribution non réalisée | REC-07 |
| Les requêtes utilisant des entrées sont préparées | OK | docs/revue-securite-j5.md, point 1 |
| Les données affichées sont échappées | OK | docs/revue-securite-j5.md, point 2 |
| Aucun secret n'est versionné | OK | `.env` ignoré, `git ls-files` ne contient que `.env.example` |
| Les scripts SQL sont présents et utilisables | OK | schema.sql et seed.php testés sur une base MariaDB vide |
| Le README permet l'installation | OK | Section « Jour 5 » du README |
| Les limites connues sont documentées | OK | docs/recette-j5.md, docs/revue-securite-j5.md |
| Le dépôt GitHub est à jour | Après le push | Commit « TP 5 fin » visible sur `main` et `j5` |

## Checklist GitHub

| Contrôle | État |
|---|---|
| Le dépôt porte un nom explicite | OK (helpdesk-php-j1, nom gardé depuis le jour 1) |
| Le README présente le projet et les instructions de démarrage | OK |
| Le code source et les vues nécessaires sont présents | OK (src/, public/, views/) |
| Les scripts SQL nécessaires sont présents | OK (database/schema.sql, database/seed.php) |
| Les fichiers de configuration secrets sont exclus | OK (.env dans .gitignore) |
| Le fichier .gitignore est adapté au projet | OK (vendor/, .env, Consignes/) |
| Les commits sont compréhensibles | OK (un commit par fichier) |
| La branche de livraison contient la version vérifiée | OK (`main` et `j5` pointent sur le commit final) |
| Les documents de recette et de sécurité sont présents | OK (docs/recette-j5.md, docs/revue-securite-j5.md) |
| L'enseignant dispose de l'accès nécessaire au dépôt | OK (dépôt public) |

## Questions de recul

1. **Scénario qui a révélé le défaut le plus important** : REC-04. Un titre de 200 caractères était accepté puis tronqué à 180 en base, sans message.
2. **Couche responsable** : le Service. La limite n'existait que dans le `maxlength` HTML, alors qu'une règle métier se vérifie dans `TicketService`.
3. **Validation navigateur ou serveur** : `required` et `maxlength` sont un confort, contournable avec l'inspecteur ou curl. Seule la validation côté serveur protège vraiment.
4. **Requête préparée et validation métier** : la requête préparée empêche l'injection SQL mais enregistre n'importe quelle valeur (titre vide, priorité « critique »). La validation vérifie que la donnée a un sens.
5. **Échapper à l'affichage** : la donnée reste intacte en base et est échappée selon le contexte où elle est affichée. Échapper à l'enregistrement abîmerait les données et ne protégerait pas celles venues d'ailleurs.
6. **Contenu du README** : prérequis, installation, import de la base, configuration de la connexion sans secret, URL de lancement, comptes de démonstration et tests.
7. **État des fonctionnalités** : terminés : connexion, liste, création, détail, changement de statut et droits par rôle. Partiel : erreurs de formulaire affichées une par une, saisie perdue. Non réalisés : attribution à un technicien, recherche, pagination.
8. **Amélioration prioritaire** : l'attribution d'un ticket à un technicien, prévue dans le périmètre de référence du TP.
