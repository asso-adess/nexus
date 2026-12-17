# language: fr
@crise
Fonctionnalité: Exercices de simulation
  Afin de préparer les membres aux situations de crise
  En tant que coordinateur
  Je veux planifier des exercices de simulation et y inscrire des participants

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | lea@adess.test   | Léa Bénévole | actif  |
      | coord@adess.test | Chloé Coordo | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | lea@adess.test   | ADESS-FR  | membre       |
      | coord@adess.test | ADESS-FR  | coordinateur |

  Scénario: Une coordinatrice planifie un exercice
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/exercices"
    Et je remplis "Titre de l'exercice" avec "Inondation du quartier nord"
    Et je remplis "Scénario" avec "Crue rapide, évacuation d'une école."
    Et je remplis "Date de l'exercice" avec "{J+30}"
    Et je soumets le formulaire avec le bouton "Planifier l'exercice"
    Alors je vois "L'exercice a été planifié."
    Et je vois "Inondation du quartier nord"
    Et je vois "Planifié"

  Scénario: Une membre s'inscrit à l'exercice
    Étant donné je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/exercises" avec le corps :
      """
      {"title": "Panne électrique générale", "scenario": "Coupure de 24 heures.", "scheduledOn": "{J+10}"}
      """
    Et je mémorise "id" sous "exercice"
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/exercices/{exercice}"
    Et je soumets le formulaire avec le bouton "M'inscrire à l'exercice"
    Alors je vois "Vous êtes inscrit à l'exercice."
    Et je vois "Léa Bénévole"
    Quand j'envoie une requête "POST" sur "/api/v1/exercises/{exercice}/registrations"
    Alors le code de réponse est 409

  Scénario: ADESS Global Crisis reste fermé hors d'une démonstration isolée
    Étant donné ADESS Global Crisis est fermé dans cet environnement
    Et je suis connecté en tant que "coord@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/exercises"
    Alors le code de réponse est 403
    Et la réponse contient "detail" égal à "ADESS Global Crisis is closed: it opens once member organisations, their habilitated representatives and their spaces are operational and validated."
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/exercises"
    Alors le code de réponse est 403

  Scénario: Fermé, Global Crisis n'est plus proposé dans les menus
    Étant donné ADESS Global Crisis est fermé dans cet environnement
    Et je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace"
    Alors je vois "ADESS France"
    Et je ne vois pas "Exercices"
    Quand je visite la page "/fr/"
    Alors je vois "Fermé, hors démonstration isolée"

  Scénario: En démonstration isolée, Global Crisis est proposé dans les menus
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace"
    Alors je vois "Exercices"
    Quand je visite la page "/fr/"
    Alors je ne vois pas "Fermé, hors démonstration isolée"
