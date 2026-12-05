# language: fr
@identite
Fonctionnalité: Historique des décisions
  Afin que chaque décision reste traçable, même après le retrait d'un droit
  En tant qu'administrateur d'une structure
  Je veux retrouver qui a décidé quoi, pour qui et quand

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email           | nom            | statut |
      | chef@adess.test | Paul Président | actif  |
      | lea@adess.test  | Léa Bénévole   | actif  |
    Et les habilitations suivantes existent :
      | email           | structure | rôle           |
      | chef@adess.test | ADESS-FR  | administrateur |

  Scénario: Le retrait d'un rôle reste dans l'historique de la structure
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/membres"
    Et je remplis "Adresse e-mail" avec "lea@adess.test"
    Et je sélectionne "coordinator" dans "Rôle"
    Et je soumets le formulaire avec le bouton "Attribuer"
    Et j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/habilitations"
    Et je mémorise "1.id" sous "role_lea"
    Et j'envoie une requête "DELETE" sur "/api/v1/habilitations/{role_lea}"
    Alors le code de réponse est 204
    Quand je visite la page "/fr/mon-espace"
    Et je clique sur le lien "Historique des décisions"
    Alors je vois "Rôle retiré"
    Et je vois "Rôle attribué"
    Et je vois "Léa Bénévole"
    Et je vois "Paul Président"

  Scénario: Une coordinatrice ne consulte pas l'historique de la structure
    Étant donné les habilitations suivantes existent :
      | email          | structure | rôle        |
      | lea@adess.test | ADESS-FR  | coordinateur |
    Et je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/historique"
    Alors la page répond avec le code 403

  Scénario: Chacun consulte les décisions qui le concernent
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace"
    Et je clique sur le lien "Mon historique"
    Alors je vois "Historique des décisions"
    Et je vois "Aucune décision enregistrée."
