# 11. Sites institutionnels

- Chaque structure a un **site public par langue** : `/fr/site/{code}/{langue}` (par exemple
  `/fr/site/ADESS-BE/nl`), aussi exposé en JSON (`GET /api/v1/sites/{code}/{langue}`).
- Une langue que la structure ne propose pas renvoie **404**.
- **Publications** (`/fr/structures/{id}/publications`) : un coordinateur rédige une actualité dans
  une des langues de la structure (brouillon) ; un administrateur de la structure la **publie**.
  Seules les actualités publiées apparaissent sur le site, dans leur langue.
