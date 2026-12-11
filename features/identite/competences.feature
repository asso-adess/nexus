# language: fr
@identite
Fonctionnalité: Référentiel de compétences et vérification
  Afin de mobiliser les bonnes personnes
  En tant que membre
  Je veux déclarer mes compétences pour qu'un coordinateur les vérifie

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email           | nom             | statut |
      | lea@adess.test  | Léa Bénévole    | actif  |
      | coord@adess.test | Chloé Coordo   | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | lea@adess.test   | ADESS-FR  | membre       |
      | coord@adess.test | ADESS-FR  | coordinateur |
    Et le référentiel de compétences contient :
      | code             | libellé             | libellé anglais   |
      | gestion-de-crise | Gestion de crise    | Crisis management |
      | premiers-secours | Premiers secours    | First aid         |

  Scénario: Une bénévole déclare une compétence depuis son espace
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace/competences"
    Et je sélectionne "gestion-de-crise" dans "Compétence"
    Et je sélectionne "expert" dans "Niveau"
    Et je soumets le formulaire avec le bouton "Déclarer"
    Alors je vois "La compétence a été déclarée ; un coordinateur la vérifiera."
    Et je vois "Gestion de crise"
    Et je vois "Déclarée"

  Scénario: La coordinatrice vérifie la compétence d'une membre de sa structure
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/me/skills" avec le corps :
      """
      {"skillCode": "premiers-secours", "level": "intermediate"}
      """
    Alors le code de réponse est 201
    Et je mémorise "id" sous "competence_lea"
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/member-skills/{competence_lea}/verify"
    Alors le code de réponse est 200
    Et la réponse contient "status" égal à "verified"

  Scénario: Une membre ne vérifie pas sa propre compétence
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/me/skills" avec le corps :
      """
      {"skillCode": "premiers-secours", "level": "expert"}
      """
    Et je mémorise "id" sous "competence_lea"
    Et j'envoie une requête "POST" sur "/api/v1/member-skills/{competence_lea}/verify"
    Alors le code de réponse est 422
