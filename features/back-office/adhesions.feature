# language: fr
@back-office
Fonctionnalité: Demandes d'adhésion
  Afin de rejoindre une association nationale
  En tant que personne inscrite
  Je veux demander à adhérer et qu'un administrateur de la structure décide

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | lea@adess.test   | Léa Bénévole | actif  |
      | chef@adess.test  | Paul Chef    | actif  |
    Et les habilitations suivantes existent :
      | email           | structure | rôle           |
      | chef@adess.test | ADESS-FR  | administrateur |

  Scénario: Une personne inscrite demande à adhérer et l'administrateur accepte
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/adherer"
    Et je remplis "Votre motivation" avec "Je souhaite rejoindre l'équipe crise."
    Et je soumets le formulaire avec le bouton "Envoyer ma demande"
    Alors je vois "Votre demande d'adhésion a été envoyée."
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/adhesions"
    Alors je vois "Léa Bénévole"
    Et je vois "Je souhaite rejoindre l'équipe crise."
    Quand je soumets le formulaire avec le bouton "Accepter"
    Alors je vois "La demande a été acceptée ; le demandeur est désormais membre."
    Et je vois "Aucune demande en attente."

  Scénario: Une seule demande en attente par structure
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/applications" avec le corps :
      """
      {"motivation": "Première demande"}
      """
    Alors le code de réponse est 201
    Quand j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/applications" avec le corps :
      """
      {"motivation": "Deuxième demande"}
      """
    Alors le code de réponse est 409

  Scénario: Une membre ne peut pas décider des demandes
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/adhesions"
    Alors la page répond avec le code 403
