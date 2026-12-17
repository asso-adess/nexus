# language: fr
@connect
Fonctionnalité: Projets d'une structure
  Afin d'organiser les activités
  En tant que coordinateur
  Je veux créer des projets dans ma structure, visibles de ses seuls membres

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
      | ADESS-BE  | ADESS Belgique      | nationale      | BE   | fr,nl   |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | coord@adess.test | Chloé Coordo | actif  |
      | lea@adess.test   | Léa Bénévole | actif  |
      | bob@adess.test   | Bob Belge    | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | coord@adess.test | ADESS-FR  | coordinateur |
      | lea@adess.test   | ADESS-FR  | membre       |
      | bob@adess.test   | ADESS-BE  | coordinateur |
    Et le référentiel de compétences contient :
      | code             | libellé          | libellé anglais |
      | premiers-secours | Premiers secours | First aid       |

  Scénario: La coordinatrice crée un projet depuis la page des projets
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/projets"
    Et je remplis "Nom du projet" avec "Exercice inondation"
    Et je remplis "Description" avec "Préparer la saison des crues."
    Et je soumets le formulaire avec le bouton "Créer le projet"
    Alors je vois "Le projet a été créé."
    Et je vois "Exercice inondation"
    Et je vois "Préparer la saison des crues."

  Scénario: Une membre consulte les projets de sa structure
    Étant donné je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/projects" avec le corps :
      """
      {"name": "Collecte solidaire", "description": "Organiser une collecte.", "requiredSkills": ["premiers-secours"]}
      """
    Et je mémorise "id" sous "projet"
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/projets"
    Alors je vois "Collecte solidaire"
    Et je vois "Premiers secours"
    Et je ne vois pas "Créer un projet"

  Scénario: Les projets sont cloisonnés par structure
    Étant donné je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/projects" avec le corps :
      """
      {"name": "Collecte solidaire", "description": "Organiser une collecte."}
      """
    Et je mémorise "id" sous "projet"
    Étant donné je suis connecté en tant que "bob@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/projects/{projet}"
    Alors le code de réponse est 403
