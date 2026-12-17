# language: fr
@cerveau
Fonctionnalité: Référentiel maître des thématiques
  Afin de classer les connaissances de façon cohérente
  En tant qu'administrateur
  Je veux gérer les thématiques communes

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut | administrateur |
      | admin@adess.test | Ada Admin    | actif  | oui            |
      | lea@adess.test   | Léa Bénévole | actif  | non            |
    Et les habilitations suivantes existent :
      | email          | structure | rôle   |
      | lea@adess.test | ADESS-FR  | membre |

  Scénario: L'administratrice ajoute une thématique
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/admin/thematiques"
    Et je remplis "Code" avec "canicule"
    Et je remplis "Libellé français" avec "Canicule"
    Et je remplis "Libellé anglais" avec "Heatwave"
    Et je remplis "Mots-clés" avec "chaleur, canicule, déshydratation"
    Et je soumets le formulaire avec le bouton "Ajouter la thématique"
    Alors je vois "La thématique a été ajoutée."
    Et je vois "chaleur, canicule, déshydratation"

  Scénario: Une autrice rattache sa fiche à une thématique
    Étant donné je suis connecté en tant que "admin@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/themes" avec le corps :
      """
      {"code": "canicule", "labelFr": "Canicule", "labelEn": "Heatwave", "keywords": "chaleur canicule"}
      """
    Étant donné je suis connecté en tant que "lea@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Visiter les personnes isolées", "content": "Appeler chaque jour.", "level": "members"}
      """
    Et je mémorise "id" sous "fiche"
    Quand je visite la page "/fr/connaissances/{fiche}"
    Et je soumets le formulaire avec le bouton "Enregistrer les thématiques"
    Alors je vois "Les thématiques de la fiche ont été enregistrées."
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/themes" avec le corps :
      """
      {"themes": ["canicule"]}
      """
    Alors la réponse contient "themes.0" égal à "canicule"
    Quand je visite la page "/fr/connaissances/{fiche}"
    Alors je vois "Thématiques : Canicule"
