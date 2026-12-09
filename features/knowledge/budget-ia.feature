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
