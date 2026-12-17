# language: fr
@connect
Fonctionnalité: Missions, candidatures et suggestions par compétences
  Afin de mobiliser les bonnes compétences
  En tant que coordinateur
  Je veux publier des missions et y affecter des volontaires

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom           | statut |
      | coord@adess.test | Chloé Coordo  | actif  |
      | lea@adess.test   | Léa Bénévole  | actif  |
      | marc@adess.test  | Marc Secouriste | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | coord@adess.test | ADESS-FR  | coordinateur |
      | lea@adess.test   | ADESS-FR  | membre       |
      | marc@adess.test  | ADESS-FR  | membre       |
    Et le référentiel de compétences contient :
      | code             | libellé          | libellé anglais |
      | premiers-secours | Premiers secours | First aid       |
    Et les compétences vérifiées suivantes existent :
      | email           | compétence       |
      | marc@adess.test | premiers-secours |
    Et je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/projects" avec le corps :
      """
      {"name": "Saison des crues", "description": "Se préparer aux inondations."}
      """
    Et je mémorise "id" sous "projet"

  Scénario: La coordinatrice publie une mission depuis la page du projet
    Quand je visite la page "/fr/projets/{projet}"
    Et je remplis "Intitulé de la mission" avec "Tenir le poste de secours"
    Et je remplis "Description de la mission" avec "Samedi matin au gymnase."
    Et je remplis "Échéance" avec "2099-06-01"
    Et je sélectionne "premiers-secours" dans "Compétence requise"
    Et je soumets le formulaire avec le bouton "Publier la mission"
    Alors je vois "La mission a été publiée."
    Et je vois "Tenir le poste de secours"
    Et je vois "01/06/2099"

  Scénario: Une bénévole se propose et la coordinatrice l'affecte, avec une suggestion par compétence vérifiée
    Étant donné j'envoie une requête "POST" sur "/api/v1/projects/{projet}/missions" avec le corps :
      """
      {"title": "Tenir le poste de secours", "description": "Samedi matin.", "dueOn": "2099-06-01", "requiredSkill": "premiers-secours"}
      """
    Et je mémorise "id" sous "mission"
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/projets/{projet}"
    Et je soumets le formulaire avec le bouton "Me proposer"
    Alors je vois "Votre candidature a été enregistrée."
    Et je vois "Candidature envoyée"
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand je visite la page "/fr/missions/{mission}"
    Alors je vois "Léa Bénévole"
    Et je vois "Suggestions (compétence vérifiée)"
    Et je vois "Marc Secouriste"
    Quand je soumets le formulaire avec le bouton "Affecter Léa Bénévole"
    Alors je vois "Le bénévole a été affecté à la mission."
    Et je vois "Affecté"

  Scénario: Une échéance passée est refusée
    Quand j'envoie une requête "POST" sur "/api/v1/projects/{projet}/missions" avec le corps :
      """
      {"title": "Trop tard", "description": "Hier.", "dueOn": "2000-01-01"}
      """
    Alors le code de réponse est 422
