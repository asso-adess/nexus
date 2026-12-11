# language: fr
@knowledge
Fonctionnalité: Qualification des connaissances
  Afin de garantir la qualité des fiches
  En tant que coordinateur
  Je veux relire et valider les fiches, par une validation humaine

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | lea@adess.test   | Léa Bénévole | actif  |
      | coord@adess.test | Chloé Coordo | actif  |
      | marc@adess.test  | Marc Membre  | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | lea@adess.test   | ADESS-FR  | membre       |
      | coord@adess.test | ADESS-FR  | coordinateur |
      | marc@adess.test  | ADESS-FR  | membre       |
    Et je suis connecté en tant que "lea@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Gérer un afflux de bénévoles", "content": "Accueillir, orienter, équiper.", "level": "members"}
      """
    Et je mémorise "id" sous "fiche"

  Scénario: La fiche passe du brouillon à la validation par une coordinatrice
    Quand je visite la page "/fr/connaissances/{fiche}"
    Et je soumets le formulaire avec le bouton "Soumettre à la relecture"
    Alors je vois "La fiche a été soumise à la relecture."
    Et je vois "En relecture"
    Et je ne vois pas "Valider la fiche"
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand je visite la page "/fr/connaissances/{fiche}"
    Et je soumets le formulaire avec le bouton "Valider la fiche"
    Alors je vois "La fiche a été validée."
    Étant donné je suis connecté en tant que "marc@adess.test"
    Quand je visite la page "/fr/connaissances"
    Alors je vois "Gérer un afflux de bénévoles"

  Scénario: Une fiche en brouillon n'est lue que par son autrice et la coordination
    Étant donné je suis connecté en tant que "marc@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche}"
    Alors le code de réponse est 404

  Scénario: La coordinatrice demande des modifications
    Étant donné j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/qualification" avec le corps :
      """
      {"transition": "submit"}
      """
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/qualification" avec le corps :
      """
      {"transition": "request_changes"}
      """
    Alors le code de réponse est 200
    Et la réponse contient "status" égal à "draft"
