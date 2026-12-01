# 11. Sites institutionnels

- Chaque structure a un **site public par langue** : `/fr/site/{code}/{langue}` (par exemple
  `/fr/site/ADESS-BE/nl`), aussi exposé en JSON (`GET /api/v1/sites/{code}/{langue}`).
- Une langue que la structure ne propose pas renvoie **404**.
- **Publications** (`/fr/structures/{id}/publications`) : un coordinateur rédige une actualité dans
  une des langues de la structure (brouillon) ; un administrateur de la structure la **publie**.
  Seules les actualités publiées apparaissent sur le site, dans leur langue.

## Blog de sensibilisation

- **Adresse (slug) et SEO** : chaque article a une adresse unique sur son site (structure + langue),
  déduite du titre si elle n'est pas donnée (`collecte-d-hiver`, puis `collecte-d-hiver-2`...) ; une
  adresse déjà prise renvoie **409**. L'article publié se lit à
  `/fr/site/{code}/{langue}/articles/{slug}` (JSON : `GET /api/v1/sites/{code}/{langue}/articles/{slug}`),
  avec un titre et une description pour les moteurs de recherche (balises meta et Open Graph, URL
  canonique). Le plan du site, toutes langues confondues, est à `/site/{code}/sitemap.xml`.
