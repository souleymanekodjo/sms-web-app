# Journal d'avancement — frontend Kalanblown

Travail réalisé en autonomie, un commit + push par passe ou fonctionnalité. Les décisions prises sans validation sont notées ici.

## Décisions prises en autonomie

- **Emplacement** : projet Angular 22 dans `kalanblown-web/` (le dépôt racine contient l'ancienne application PHP).
- **Domaine métier** : un seul micro-service front `ms-scolarite/` (voir plan § 3).
- **Alias** : `@core/*`, `@shared/*`, `@portail/*`, `@scolarite/*`.
- **Excel** : export SpreadsheetML (.xls) sans dépendance, plutôt que SheetJS.
- **Faux backend** : les services appellent de vraies URL `/api/...` ; un intercepteur HTTP terminal (`data-access/mock/`) joue le serveur (droits 403 explicites, 409, 422, latence 150-400 ms, numérotation, audit, messages SMS/WhatsApp simulés dans une boîte d'envoi). Base chargée par `fetch` depuis `assets/mock/kalanblown-db.json`, persistée dans IndexedDB, exportable/importable/réinitialisable depuis le panneau « Démonstration » (icône i de la barre du haut). Pour brancher un vrai serveur : retirer 2 lignes dans `app.config.ts`.
- **Contrat core ↔ micro-service** : `shared/ms/descripteur.ts` (interface `DescripteurMs`) ; `ms-scolarite/descripteur.ts` l'implémente (menu, espaces, compteurs, notifications, recherche Ctrl K, panneau démo). Le shell ne connaît rien d'autre du métier.
- **Session** : jeton = identifiant du membre (simulation), conservé dans `localStorage`, déconnexion après 2 h d'inactivité. Comptes de démonstration listés sur l'écran de connexion, mot de passe `kalanblown`.
- **Tâches « À traiter »** : calculées par le serveur simulé (`mock/taches.ts`) à chaque écriture et fermées automatiquement quand leur motif disparaît.
- **Dates** : chaînes ISO locales (`AAAA-MM-JJ`, `AAAA-MM-JJTHH:MM`), horloge simulée (`Horloge`) pour les règles temporelles.

## Passes

| Passe | Contenu | État |
|---|---|---|
| 0 | Socle : tokens, styles, kb-data-table, pipes, architecture.spec, charte-couleurs.spec | fait |
| 1 | Données de démonstration (486 élèves), calculs SFD § 8, modèle de droits § 4, faux backend, auth, shell (barre latérale, fil d'Ariane, Ctrl K, notifications, sélecteur d'espace), menu par droits, portail de connexion | fait |
