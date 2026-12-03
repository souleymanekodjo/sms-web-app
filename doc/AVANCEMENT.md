# Journal d'avancement — frontend Kalanblown

Travail réalisé en autonomie, un commit + push par passe ou fonctionnalité. Les décisions prises sans validation sont notées ici.

## Décisions prises en autonomie

- **Emplacement** : projet Angular 22 dans `kalanblown-web/` (le dépôt racine contient l'ancienne application PHP).
- **Domaine métier** : un seul micro-service front `ms-scolarite/` (voir plan § 3).
- **Alias** : `@core/*`, `@shared/*`, `@portail/*`, `@scolarite/*`.
- **Excel** : export SpreadsheetML (.xls) sans dépendance, plutôt que SheetJS.
- **Dates** : chaînes ISO locales (`AAAA-MM-JJ`, `AAAA-MM-JJTHH:MM`), horloge simulée (`Horloge`) pour les règles temporelles.

## Passes

| Passe | Contenu | État |
|---|---|---|
| 0 | Socle : tokens, styles, kb-data-table, pipes, architecture.spec, charte-couleurs.spec | fait |
