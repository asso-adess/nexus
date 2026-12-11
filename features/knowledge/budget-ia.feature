# language: fr
@knowledge @ia
Fonctionnalité: Budget IA par structure et journal d'usage
  Afin de maîtriser les coûts
  En tant qu'administrateur
  Je veux plafonner l'usage de l'IA par structure

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut | administrateur |
      | admin@adess.test | Ada Admin    | actif  | oui            |
      | coord@adess.test | Chloé Coordo | actif  | non            |
      | gestion@adess.test | Gaëlle Gestion | actif | non          |
    Et les habilitations suivantes existent :
      | email              | structure | rôle           |
      | coord@adess.test   | ADESS-FR  | coordinateur   |
      | gestion@adess.test | ADESS-FR  | administrateur |
    Et l'assistant IA est activé

  Scénario: L'administratrice accorde un budget, l'usage est journalisé
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/ia"
    Et je remplis "Budget mensuel (unités)" avec "500"
    Et je soumets le formulaire avec le bouton "Enregistrer le budget"
    Alors je vois "Le budget IA a été enregistré."
    Et je vois "IA non activée pour cette structure"
    Quand je soumets le formulaire avec le bouton "Activer l'IA pour cette structure"
    Alors je vois "Le traitement par l'IA est activé pour cette structure."
    Et je vois "activation"
    Étant donné je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Plan grand froid", "content": "Ouvrir un accueil de nuit.", "level": "public"}
      """
    Et je mémorise "id" sous "fiche"
    Et je suis connecté en tant que "gestion@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/use-decisions" avec le corps :
      """
      {"decision": "allow_ai"}
      """
    Et je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/summary-suggestions"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/ia"
    Alors je vois "Chloé Coordo"
    Et je vois "summary"
    Et je ne vois pas "Enregistrer le budget"

  Scénario: Sans budget, l'IA est refusée avec un message explicite
    Étant donné je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Plan canicule", "content": "Hydrater.", "level": "public"}
      """
    Et je mémorise "id" sous "fiche"
    Et je suis connecté en tant que "gestion@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/use-decisions" avec le corps :
      """
      {"decision": "allow_ai"}
      """
    Et je suis connecté en tant que "coord@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/summary-suggestions"
    Alors le code de réponse est 422

  Scénario: Un budget seul n'ouvre pas l'IA, et une désactivation l'arrête quel que soit le solde
    Étant donné je suis connecté en tant que "admin@adess.test"
    Et j'envoie une requête "PUT" sur "/api/v1/structures/{structure_ADESS_FR}/ai-budget" avec le corps :
      """
      {"monthlyUnits": 1000}
      """
    Et je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Plan inondation", "content": "Couper le gaz.", "level": "public"}
      """
    Et je mémorise "id" sous "fiche"
    Et je suis connecté en tant que "gestion@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/use-decisions" avec le corps :
      """
      {"decision": "allow_ai"}
      """
    Et je suis connecté en tant que "coord@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/summary-suggestions"
    Alors le code de réponse est 422
    Et la réponse contient "detail" égal à "AI processing is not activated for this structure: nothing was sent."
    Quand j'envoie une requête "PUT" sur "/api/v1/structures/{structure_ADESS_FR}/ai-activation" avec le corps :
      """
      {"enabled": true}
      """
    Alors le code de réponse est 403
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand j'envoie une requête "PUT" sur "/api/v1/structures/{structure_ADESS_FR}/ai-activation" avec le corps :
      """
      {"enabled": true}
      """
    Alors le code de réponse est 200
    Et la réponse contient "enabled" égal à "true"
    Étant donné je suis connecté en tant que "coord@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/summary-suggestions"
    Alors le code de réponse est 201
    Étant donné je suis connecté en tant que "admin@adess.test"
    Et j'envoie une requête "PUT" sur "/api/v1/structures/{structure_ADESS_FR}/ai-activation" avec le corps :
      """
      {"enabled": false}
      """
    Et je suis connecté en tant que "coord@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/summary-suggestions"
    Alors le code de réponse est 422

  Scénario: Le texte envoyé à l'IA est plafonné par le solde avant tout envoi
    Étant donné la structure "ADESS-FR" dispose d'un budget IA de 40 unités
    Et je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Plan inondation", "content": "Couper le gaz. Monter à l'étage. Attendre les secours. Prévenir les voisins.", "level": "public"}
      """
    Et je mémorise "id" sous "fiche"
    Et je suis connecté en tant que "gestion@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/use-decisions" avec le corps :
      """
      {"decision": "allow_ai"}
      """
    Et je suis connecté en tant que "coord@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/summary-suggestions"
    Alors le code de réponse est 422
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/ai-usage"
    Alors la réponse contient "usedThisMonth" égal à "0"
