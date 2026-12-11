# language: fr
@benevolat
Fonctionnalité: Journal personnel d'activité
  Afin de suivre mon parcours
  En tant que bénévole
  Je veux consulter mon journal d'activité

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

  Scénario: Une contribution validée apparaît dans le journal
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
    Et j'envoie une requête "POST" sur "/api/v1/missions/{mission}/contributions" avec le corps :
      """
      {"minutes": 180, "description": "Accueil des familles."}
      """
    Et je mémorise "id" sous "contribution"
    Étant donné je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/contributions/{contribution}/review" avec le corps :
      """
      {"decision": "validate"}
      """
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace/journal"
    Alors je vois "Accueil des sinistrés"
    Et je vois "Contribution validée"
    Et je vois "3 h validées au total"

  Scénario: Une bénévole ajoute une note personnelle, non comptée dans les heures validées
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/mon-espace/journal"
    Et je remplis "Date" avec "2026-11-30"
    Et je remplis "Activité" avec "Formation premiers secours"
    Et je remplis "Durée (minutes)" avec "420"
    Et je soumets le formulaire avec le bouton "Ajouter au journal"
    Alors je vois "L'entrée a été ajoutée à votre journal."
    Et je vois "Formation premiers secours"
    Et je vois "Note personnelle"
    Et je vois "0 h validées au total"
