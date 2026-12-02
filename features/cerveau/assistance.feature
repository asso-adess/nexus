# language: fr
@cerveau
Fonctionnalité: Assistance par règles
  Afin de trouver connaissances et compétences sans dépendre d'une IA
  En tant que coordinateur
  Je veux décrire un besoin et obtenir des recommandations expliquées

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et le référentiel de compétences contient :
      | code             | libellé    | libellé anglais |
      | premiers-secours | Secourisme | First aid       |
    Et les comptes suivants existent :
      | email            | nom             | statut |
      | coord@adess.test | Chloé Coordo    | actif  |
      | marc@adess.test  | Marc Secouriste | actif  |
      | lea@adess.test   | Léa Bénévole    | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | coord@adess.test | ADESS-FR  | coordinateur |
      | marc@adess.test  | ADESS-FR  | membre       |
      | lea@adess.test   | ADESS-FR  | membre       |
    Et les compétences vérifiées suivantes existent :
      | email           | compétence       |
      | marc@adess.test | premiers-secours |

  Scénario: La coordinatrice obtient des membres compétents, avec l'explication
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand je visite la page "/fr/cerveau"
    Et je remplis "Votre besoin" avec "Il nous faut des secouristes pour un poste de secours"
    Et je soumets le formulaire avec le bouton "Obtenir des recommandations"
    Alors je vois "Marc Secouriste"
    Et je vois "Compétence vérifiée : Secourisme"
    Et je vois "Aucune fiche validée ne correspond."

  Scénario: Un simple membre n'a pas accès à l'assistance
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/assistance" avec le corps :
      """
      {"need": "secouristes"}
      """
    Alors le code de réponse est 403
