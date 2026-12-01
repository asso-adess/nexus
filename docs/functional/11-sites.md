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
- **Catégories, tags et auteurs** : un administrateur de la structure crée les catégories du blog,
  nommées dans les langues de la structure (`POST /api/v1/structures/{id}/blog-categories`, 409 si
  l'adresse existe, 422 pour une langue non proposée). Chaque article a au plus une catégorie de sa
  structure et jusqu'à 10 tags. Le site se filtre par catégorie (`/fr/site/{code}/{langue}/categories/{slug}`),
  par tag (`.../tags/{tag}`) ou par auteur (`.../auteurs/{id}`) ; en JSON :
  `?category=`, `?tag=`, `?author=`. Une page d'article propose jusqu'à 3 **articles liés** (même
  catégorie ou tag commun).
- **Workflow éditorial** (workflow `publication`) : brouillon → en relecture (`submit`, par un
  coordinateur) → publié (`publish`) ou programmé (`schedule` avec `publishAt`, une date future) ;
  un administrateur peut aussi renvoyer en brouillon (`request_changes`), annuler la programmation
  (`unschedule`) ou dépublier (`unpublish`) puis republier (la date de première publication est
  conservée). API : `POST /api/v1/publications/{id}/transitions`. Un article programmé est visible
  dès sa date ; la tâche `app:publications:publish-due` (toutes les 15 min) le passe à « publié ».
- **Historique des versions** : chaque rédaction, modification (`PUT /api/v1/publications/{id}`,
  page `/fr/structures/{id}/publications/{publication}`) ou restauration
  (`POST .../revisions/{n}/restore`) crée une version numérotée ; l'adresse ne change que si on en
  donne une nouvelle.
