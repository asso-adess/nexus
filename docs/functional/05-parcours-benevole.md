# 5. Valorisation du parcours bénévole

- **Journal d'activité** (`/fr/mon-espace/journal`) : les contributions validées y entrent
  automatiquement ; le bénévole peut y ajouter ses autres activités (formation, permanence...).
- **Attestations** : un administrateur de structure émet une attestation pour un de ses membres.
  Elle récapitule les contributions validées et les compétences vérifiées, et porte un **code**.
- **Vérification** : n'importe qui vérifie une attestation à partir de son code
  (`/fr/attestations/verifier`, `GET /api/v1/attestations/{code}`), sans compte.
