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
      | email          | nom          | statut |
      | lea@adess.test | Léa Bénévole | actif  |
    Et les habilitations suivantes existent :
      | email          | structure | rôle   |
      | lea@adess.test | ADESS-FR  | membre |
    Et je suis connecté en tant que "lea@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Évacuer un gymnase", "content": "Ouvrir les issues de secours. Compter les personnes.", "level": "members"}
      """
    Et je mémorise "id" sous "fiche"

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
