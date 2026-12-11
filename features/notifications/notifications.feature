# language: fr
@notifications
Fonctionnalité: Notifications in-app
  Afin de ne rien manquer
  En tant que membre
  Je veux être notifié des événements qui me concernent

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

  Scénario: Une bénévole est notifiée de son affectation puis marque la notification comme lue
    Étant donné je suis connecté en tant que "coord@adess.test"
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
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace/notifications"
    Alors je vois "1 notification(s) non lue(s)"
    Et je vois "Vous avez été affecté à la mission « Accueil des sinistrés »."
    Quand je soumets le formulaire avec le bouton "Tout marquer comme lu"
    Alors je vois "0 notification(s) non lue(s)"

  Scénario: Une adhésion acceptée est notifiée
    Étant donné les comptes suivants existent :
      | email            | nom        | statut |
      | marc@adess.test  | Marc Futur | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle           |
      | coord@adess.test | ADESS-INT | administrateur |
    Et je suis connecté en tant que "marc@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_INT}/applications" avec le corps :
      """
      {"motivation": "Je veux aider."}
      """
    Et je mémorise "id" sous "demande"
    Étant donné je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/applications/{demande}/decision" avec le corps :
      """
      {"decision": "accept"}
      """
    Étant donné je suis connecté en tant que "marc@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/me/notifications"
    Alors la réponse contient "unread" égal à "1"
