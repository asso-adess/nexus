# language: fr
@sites @confidentialite
Fonctionnalité: Une image de la médiathèque n'est publique qu'une fois publiée
  Afin qu'une image en préparation ne soit pas exposée
  En tant que coordinatrice d'une structure
  Je veux que seules les images montrées par un article en ligne soient visibles de tous

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut | administrateur |
      | chef@adess.test  | Chef Admin   | actif  | non            |
      | lea@adess.test   | Léa Bénévole | actif  | non            |
      | admin@adess.test | Ada Admin    | actif  | oui            |
    Et les habilitations suivantes existent :
      | email           | structure | rôle           |
      | chef@adess.test | ADESS-FR  | administrateur |
      | lea@adess.test  | ADESS-FR  | membre         |
    Et je suis connecté en tant que "chef@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/media" avec le corps :
      """
      {"fileName": "affiche.png", "contentBase64": "iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADElEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC", "alt": "Affiche de la collecte"}
      """
    Et je mémorise "id" sous "image"
    Et je mémorise "url" sous "adresse_image"

  Scénario: Une image non publiée n'est visible que des coordinateurs de sa structure
    Quand je visite la page "{adresse_image}"
    Alors la page répond avec le code 200
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "{adresse_image}"
    Alors la page répond avec le code 404
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "{adresse_image}"
    Alors la page répond avec le code 404
    Étant donné je ne suis pas connecté
    Quand je visite la page "{adresse_image}"
    Alors la page répond avec le code 404

  Scénario: Une image devient publique quand un article en ligne la montre
    Étant donné j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/publications" avec le corps :
      """
      {"language": "fr", "title": "Collecte d'hiver", "body": "Rendez-vous samedi.", "coverId": "{image}"}
      """
    Et je mémorise "id" sous "article"
    Et j'envoie une requête "POST" sur "/api/v1/publications/{article}/transitions" avec le corps :
      """
      {"transition": "publish"}
      """
    Et je ne suis pas connecté
    Quand je visite la page "{adresse_image}"
    Alors la page répond avec le code 200
