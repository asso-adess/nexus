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
- **Administration et droits métier sont distincts.** Un administrateur de la plateforme valide les
  comptes, crée les structures, gère les référentiels communs, attribue et retire les habilitations,
  consulte l'historique des décisions et l'usage de l'IA de chaque structure. Il n'a **aucun droit
  automatique** sur le contenu d'une structure (fiches non publiques, études, projets, missions,
  exercices, contributions, attestations, publications en préparation, médias, demandes
  d'adhésion, compétences des membres, assistance du Cerveau) : il lui faut une habilitation dans
  cette structure, dont l'attribution est tracée dans l'historique des décisions.

## Compétences

- Un référentiel commun de compétences (codes stables, libellés fr / en) est géré par les
  administrateurs de la plateforme.
- Un membre déclare ses compétences avec un niveau (débutant, intermédiaire, expert) ; un
  coordinateur d'une de ses structures les **vérifie**. Seules les compétences vérifiées figurent sur
  les attestations.
