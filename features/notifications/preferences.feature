# language: fr
@notifications
Fonctionnalité: Préférences, disponibilités, échéances et récapitulatif
  Afin d'être sollicité au bon moment
  En tant que membre
  Je veux régler mes disponibilités et la fréquence des récapitulatifs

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

  Scénario: Une bénévole règle son récapitulatif, ses heures de silence et sa disponibilité
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace/preferences"
    Et je sélectionne "daily" dans "Récapitulatif par e-mail"
    Et je remplis "Silence à partir de (heure)" avec "22"
    Et je remplis "Silence jusqu'à (heure)" avec "7"
    Et je sélectionne "limited" dans "Ma disponibilité"
    Et je soumets le formulaire avec le bouton "Enregistrer"
    Alors je vois "Vos préférences ont été enregistrées."
    Quand j'envoie une requête "GET" sur "/api/v1/me/preferences"
    Alors la réponse contient les valeurs :
      | digestFrequency | daily   |
      | quietFrom       | 22      |
      | availability    | limited |

  Scénario: Les bénévoles affectés sont prévenus de l'échéance proche d'une mission
    Étant donné je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/projects" avec le corps :
      """
      {"name": "Saison des crues", "description": "Se préparer."}
      """
    Et je mémorise "id" sous "projet"
    Et j'envoie une requête "POST" sur "/api/v1/projects/{projet}/missions" avec le corps :
      """
      {"title": "Poste de secours", "description": "Demain matin.", "dueOn": "{J+1}"}
      """
    Et je mémorise "id" sous "mission"
    Et j'envoie une requête "POST" sur "/api/v1/missions/{mission}/assignments" avec le corps :
      """
      {"accountId": "{compte_lea}"}
      """
    Quand j'exécute la commande "app:missions:remind-due"
    Alors la commande réussit en affichant "1 reminder(s) sent."
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace/notifications"
    Alors je vois "La mission « Poste de secours » arrive à échéance."
