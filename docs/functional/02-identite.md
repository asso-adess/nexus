# 2. Identité, confiance et habilitations

## Comptes

- Inscription libre (`/fr/inscription`), connexion par formulaire ou en JSON (session).
- Un compte est **en attente** tant qu'un administrateur de la plateforme ne l'a pas **validé**
  (ou refusé). Un compte peut être **suspendu** puis **rétabli**. Seul un compte actif agit.
- Le premier administrateur se crée en ligne de commande : `bin/console app:account:create-admin`.

## Habilitations

- Un compte a au plus un **rôle par structure** : membre < coordinateur < administrateur ; chaque
  rôle inclut les droits du précédent.
- Un administrateur de structure attribue et retire les rôles **dans sa structure uniquement**
  (`/fr/structures/{id}/membres`).
- Les données internes d'une structure sont invisibles (404) pour les autres.

## Compétences

- Un référentiel commun de compétences (codes stables, libellés fr / en) est géré par les
  administrateurs de la plateforme.
- Un membre déclare ses compétences avec un niveau (débutant, intermédiaire, expert) ; un
  coordinateur d'une de ses structures les **vérifie**. Seules les compétences vérifiées figurent sur
  les attestations.
