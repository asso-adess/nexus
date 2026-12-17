# 4. ADESS Connect

- **Projets** : un coordinateur crée un projet de sa structure, avec les compétences attendues.
- **Missions** : rattachées à un projet, avec une échéance (jamais dans le passé) et éventuellement
  une compétence requise.
- **Candidature et affectation** : un membre candidate ; un coordinateur affecte un bénévole
  (`/fr/missions/{id}`), en voyant ses compétences vérifiées.
- **Contributions** : le bénévole affecté déclare le temps passé et ce qu'il a fait ; un
  coordinateur valide ou refuse (`/fr/structures/{id}/contributions`). Une contribution validée est
  reportée automatiquement dans le [journal d'activité](05-parcours-benevole.md).
- **Rappels** : chaque matin, les bénévoles affectés à une mission qui arrive à échéance sont
  prévenus (`app:missions:remind-due`).
