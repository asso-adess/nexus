# language: fr
@knowledge @confidentialite
Fonctionnalité: Confidentialité des fiches selon l'adhésion et non selon l'administration
  Afin que les informations réservées ne soient lues que par les personnes autorisées
  En tant qu'association membre du réseau
  Je veux qu'un compte sans adhésion ou un administrateur de la plateforme n'ouvre aucune fiche réservée

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
      | ADESS-BE  | ADESS Belgique      | nationale      | BE   | fr,nl   |
    Et les comptes suivants existent :
      | email            | nom             | statut | administrateur |
      | lea@adess.test   | Léa Bénévole    | actif  | non            |
      | coord@adess.test | Chloé Coordo    | actif  | non            |
      | bob@adess.test   | Bob Belge       | actif  | non            |
      | sans@adess.test  | Sam Sansadhésion | actif  | non            |
      | admin@adess.test | Ada Admin       | actif  | oui            |
      | gestion@adess.test | Gaëlle Gestion | actif | non            |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | lea@adess.test   | ADESS-FR  | membre       |
      | coord@adess.test | ADESS-FR  | coordinateur |
      | bob@adess.test   | ADESS-BE  | membre       |
      | gestion@adess.test | ADESS-FR | administrateur |
    Et je suis connecté en tant que "lea@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Retour sur la crue", "content": "Enseignements partagés avec le réseau.", "level": "members"}
      """
    Et je mémorise "id" sous "fiche_reseau"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Astreinte interne", "content": "Numéros d'astreinte.", "level": "structure"}
      """
    Et je mémorise "id" sous "fiche_interne"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_reseau}/qualification" avec le corps :
      """
      {"transition": "submit"}
      """
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_interne}/qualification" avec le corps :
      """
      {"transition": "submit"}
      """
    Et je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_reseau}/qualification" avec le corps :
      """
      {"transition": "validate"}
      """
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_interne}/qualification" avec le corps :
      """
      {"transition": "validate"}
      """

  Scénario: La validation par une coordinatrice ne vaut pas autorisation de diffusion au réseau
    Étant donné je suis connecté en tant que "bob@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_reseau}"
    Alors le code de réponse est 404
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_reseau}/use-decisions" avec le corps :
      """
      {"decision": "authorise_diffusion"}
      """
    Alors le code de réponse est 403
    Étant donné je suis connecté en tant que "gestion@adess.test"
    Quand je visite la page "/fr/connaissances/{fiche_reseau}"
    Alors je vois "Diffusion hors de la structure non autorisée"
    Quand je soumets le formulaire avec le bouton "Autoriser la diffusion"
    Alors je vois "La diffusion a été autorisée."
    Et je vois "par Gaëlle Gestion"
    Étant donné je suis connecté en tant que "bob@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_reseau}"
    Alors le code de réponse est 200
    Étant donné je suis connecté en tant que "gestion@adess.test"
    Quand je visite la page "/fr/connaissances/{fiche_reseau}"
    Et je soumets le formulaire avec le bouton "Retirer l'autorisation de diffusion"
    Alors je vois "L'autorisation de diffusion a été retirée."
    Étant donné je suis connecté en tant que "bob@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_reseau}"
    Alors le code de réponse est 404

  Scénario: Une fiche diffusée au réseau est lue par les adhérents, pas par un compte sans adhésion
    Étant donné je suis connecté en tant que "gestion@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_reseau}/use-decisions" avec le corps :
      """
      {"decision": "authorise_diffusion"}
      """
    Étant donné je suis connecté en tant que "bob@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_reseau}"
    Alors le code de réponse est 200
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_interne}"
    Alors le code de réponse est 404
    Étant donné je suis connecté en tant que "sans@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_reseau}"
    Alors le code de réponse est 404
    Quand je visite la page "/fr/connaissances"
    Alors je ne vois pas "Retour sur la crue"

  Scénario: Administrer la plateforme n'ouvre aucune fiche réservée
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_reseau}"
    Alors le code de réponse est 404
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_interne}"
    Alors le code de réponse est 404
    Quand je visite la page "/fr/connaissances"
    Alors je ne vois pas "Astreinte interne"
    Et je ne vois pas "Retour sur la crue"

  Scénario: L'administratrice de la plateforme garde ses fonctions d'administration
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/habilitations"
    Alors le code de réponse est 200
    Et la liste contient 3 éléments
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/studies"
    Alors le code de réponse est 403
    Quand j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/habilitations" avec le corps :
      """
      {"account": "admin@adess.test", "role": "coordinator"}
      """
    Alors le code de réponse est 403
    Et la réponse contient "detail" égal à "Nobody grants or changes a habilitation for themselves: another administrator must."
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/studies"
    Alors le code de réponse est 403
