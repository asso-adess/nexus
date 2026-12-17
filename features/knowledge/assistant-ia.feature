# language: fr
@knowledge @ia
Fonctionnalité: Assistant IA sous validation humaine
  Afin de gagner du temps sans dépendre d'un fournisseur
  En tant que contributeur
  Je veux une proposition de résumé, que je valide moi-même

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email              | nom             | statut |
      | lea@adess.test     | Léa Bénévole    | actif  |
      | gestion@adess.test | Gaëlle Gestion  | actif  |
    Et les habilitations suivantes existent :
      | email              | structure | rôle           |
      | lea@adess.test     | ADESS-FR  | membre         |
      | gestion@adess.test | ADESS-FR  | administrateur |
    Et je suis connecté en tant que "lea@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Évacuer un gymnase", "content": "Ouvrir les issues de secours. Compter les personnes.", "level": "public"}
      """
    Et je mémorise "id" sous "fiche"
    Et je suis connecté en tant que "gestion@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/use-decisions" avec le corps :
      """
      {"decision": "allow_ai"}
      """
    Et je suis connecté en tant que "lea@adess.test"

  Scénario: L'IA est désactivée par défaut et le reste fonctionne
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche}/summary-suggestions"
    Alors le code de réponse est 422
    Quand je visite la page "/fr/connaissances/{fiche}"
    Et je soumets le formulaire avec le bouton "Suggérer un résumé (IA)"
    Alors je vois "AI assistance is disabled"
    Et je vois "Évacuer un gymnase"

  Scénario: Une proposition de l'IA n'entre dans le brouillon qu'après acceptation
    Étant donné l'assistant IA est activé
    Et la structure "ADESS-FR" dispose d'un budget IA de 1000 unités
    Quand je visite la page "/fr/connaissances/{fiche}"
    Et je soumets le formulaire avec le bouton "Suggérer un résumé (IA)"
    Alors je vois "Une proposition de résumé a été produite."
    Et je vois "Résumé : Ouvrir les issues de secours."
    Quand je soumets le formulaire avec le bouton "Accepter dans le brouillon"
    Alors je vois "Le résumé a été ajouté au brouillon."
    Et je vois "Acceptée"

  Scénario: Une fiche non publique n'est jamais envoyée à l'IA
    Étant donné l'assistant IA est activé
    Et la structure "ADESS-FR" dispose d'un budget IA de 1000 unités
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Astreinte interne", "content": "Numéros personnels des responsables.", "level": "structure"}
      """
    Et je mémorise "id" sous "fiche_interne"
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_interne}/summary-suggestions"
    Alors le code de réponse est 403
    Et la réponse contient "detail" égal à "Only a public article may be sent to an AI provider."
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles/{fiche_interne}/summary-suggestions"
    Alors la liste contient 0 élément

  Scénario: Une fiche publique n'est envoyée à l'IA que si son exploitation a été autorisée
    Étant donné l'assistant IA est activé
    Et la structure "ADESS-FR" dispose d'un budget IA de 1000 unités
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Guide d'un partenaire", "content": "Texte dont les conditions d'exploitation ne sont pas établies.", "level": "public"}
      """
    Et je mémorise "id" sous "fiche_partenaire"
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_partenaire}/summary-suggestions"
    Alors le code de réponse est 403
    Et la réponse contient "detail" égal à "The processing of this article by an AI provider has not been allowed by an administrator of its structure."
    Quand j'envoie une requête "POST" sur "/api/v1/knowledge-articles/{fiche_partenaire}/use-decisions" avec le corps :
      """
      {"decision": "allow_ai"}
      """
    Alors le code de réponse est 403
