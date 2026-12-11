# language: fr
@knowledge
Fonctionnalité: Fiches de connaissance et niveaux de diffusion
  Afin de partager sans exposer les informations sensibles
  En tant que contributeur
  Je veux rédiger des fiches de connaissance avec un niveau de diffusion

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
      | ADESS-BE  | ADESS Belgique      | nationale      | BE   | fr,nl   |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | lea@adess.test   | Léa Bénévole | actif  |
      | bob@adess.test   | Bob Belge    | actif  |
      | coord@adess.test | Chloé Coordo | actif  |
      | gestion@adess.test | Gaëlle Gestion | actif |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | lea@adess.test   | ADESS-FR  | membre       |
      | bob@adess.test   | ADESS-BE  | membre       |
      | coord@adess.test | ADESS-FR  | coordinateur |
      | gestion@adess.test | ADESS-FR | administrateur |

  Scénario: Une membre rédige une fiche réservée à sa structure
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/connaissances/nouvelle"
    Et je sélectionne "{structure_ADESS_FR}" dans "Structure"
    Et je remplis "Titre de la fiche" avec "Ouvrir un centre d'hébergement"
    Et je remplis "Contenu" avec "Vérifier les lits, l'eau et le chauffage."
    Et je sélectionne "structure" dans "Niveau de diffusion"
    Et je soumets le formulaire avec le bouton "Enregistrer la fiche"
    Alors je vois "La fiche a été enregistrée."
    Et je vois "Ouvrir un centre d'hébergement"
    Et je vois "Membres de la structure"

  Scénario: Une fiche de structure n'est pas lisible ailleurs, une fiche publique l'est par tous
    Étant donné je suis connecté en tant que "lea@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Plan interne", "content": "Numéros d'astreinte.", "level": "structure"}
      """
    Et je mémorise "id" sous "fiche_interne"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Kit d'urgence familial", "content": "Eau, lampe, radio.", "level": "public"}
      """
    Et je mémorise "id" sous "fiche_publique"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_publique}/qualification" avec le corps :
      """
      {"transition": "submit"}
      """
    Étant donné je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_publique}/qualification" avec le corps :
      """
      {"transition": "validate"}
      """
    Étant donné je suis connecté en tant que "gestion@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_publique}/use-decisions" avec le corps :
      """
      {"decision": "authorise_diffusion"}
      """
    Étant donné je suis connecté en tant que "bob@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_interne}"
    Alors le code de réponse est 404
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/connaissances"
    Alors je vois "Kit d'urgence familial"
    Et je ne vois pas "Plan interne"
