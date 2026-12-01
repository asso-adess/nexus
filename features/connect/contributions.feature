# language: fr
@connect
Fonctionnalité: Contributions et validation
  Afin que mon engagement soit reconnu
  En tant que bénévole
  Je veux déclarer ma contribution à une mission pour qu'un coordinateur la valide

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | coord@adess.test | Chloé Coordo | actif  |
      | lea@adess.test   | Léa Bénévole | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | coord@adess.test | ADESS-FR  | coordinateur |
      | lea@adess.test   | ADESS-FR  | membre       |
    Et je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/projects" avec le corps :
      """
      {"name": "Saison des crues", "description": "Se préparer."}
      """
    Et je mémorise "id" sous "projet"
    Et j'envoie une requête "POST" sur "/api/v1/projects/{projet}/missions" avec le corps :
      """
      {"title": "Accueil des sinistrés", "description": "Au gymnase.", "dueOn": "2099-06-01"}
      """
    Et je mémorise "id" sous "mission"
    Et j'envoie une requête "POST" sur "/api/v1/missions/{mission}/assignments" avec le corps :
      """
      {"accountId": "{compte_lea}"}
      """

  Scénario: La bénévole déclare sa contribution et la coordinatrice la valide
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace/contributions"
    Et je sélectionne "{mission}" dans "Mission"
    Et je remplis "Durée (minutes)" avec "150"
    Et je remplis "Ce que j'ai fait" avec "Accueil et orientation des familles."
    Et je soumets le formulaire avec le bouton "Déclarer"
    Alors je vois "Votre contribution a été déclarée ; un coordinateur la validera."
    Et je vois "À valider"
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/contributions"
    Alors je vois "Léa Bénévole · Accueil des sinistrés"
    Quand je soumets le formulaire avec le bouton "Valider"
    Alors je vois "La contribution a été validée."
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace/contributions"
    Alors je vois "2.5 h de bénévolat validées"

  Scénario: Une contribution ne peut pas durer plus d'une journée
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/missions/{mission}/contributions" avec le corps :
      """
      {"minutes": 2000, "description": "Trop long"}
      """
    Alors le code de réponse est 422
