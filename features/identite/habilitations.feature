# language: fr
@identite
Fonctionnalité: Habilitations par structure et cloisonnement
  Afin que chacun n'accède qu'aux informations de son périmètre
  En tant qu'administrateur d'une structure
  Je veux attribuer les rôles dans ma structure uniquement

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
      | ADESS-BE  | ADESS Belgique      | nationale      | BE   | fr,nl   |
    Et les comptes suivants existent :
      | email           | nom           | statut |
      | chef@adess.test | Paul Président | actif |
      | lea@adess.test  | Léa Bénévole  | actif  |
      | bob@adess.test  | Bob Belge     | actif  |
    Et les habilitations suivantes existent :
      | email           | structure | rôle           |
      | chef@adess.test | ADESS-FR  | administrateur |
      | bob@adess.test  | ADESS-BE  | administrateur |

  Scénario: L'administrateur d'ADESS France nomme une coordinatrice depuis le site
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/membres"
    Et je remplis "Adresse e-mail" avec "lea@adess.test"
    Et je sélectionne "coordinator" dans "Rôle"
    Et je soumets le formulaire avec le bouton "Attribuer"
    Alors je vois "Le rôle a été attribué."
    Et je vois "Léa Bénévole"
    Et je vois "Coordinateur"

  Scénario: L'administrateur d'ADESS France ne gère pas ADESS Belgique
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_BE}/habilitations" avec le corps :
      """
      {"account": "lea@adess.test", "role": "member"}
      """
    Alors le code de réponse est 403
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_BE}/habilitations"
    Alors le code de réponse est 403

  Scénario: Une structure garde toujours un administrateur
    Étant donné je suis connecté en tant que "bob@adess.test"
    Quand j'envoie une requête "DELETE" sur "/api/v1/habilitations/{habilitation_compte_bob_structure_ADESS_BE}"
    Alors le code de réponse est 422

  Scénario: Un membre retrouve ses structures dans son espace
    Étant donné les habilitations suivantes existent :
      | email          | structure | rôle   |
      | lea@adess.test | ADESS-FR  | membre |
    Et je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace"
    Alors je vois "ADESS France"
    Et je vois "Membre"
    Et je ne vois pas "ADESS Belgique"
