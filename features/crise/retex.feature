# language: fr
@crise
Fonctionnalité: Retour d'expérience et capitalisation
  Afin de capitaliser sélectivement les enseignements
  En tant que coordinateur
  Je veux consigner le retour d'expérience d'un exercice terminé

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | coord@adess.test | Chloé Coordo | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | coord@adess.test | ADESS-FR  | coordinateur |
    Et je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/exercises" avec le corps :
      """
      {"title": "Séisme modéré", "scenario": "Bâtiments fissurés, familles à reloger.", "scheduledOn": "{J+1}"}
      """
    Et je mémorise "id" sous "exercice"

  Scénario: Les enseignements ne sont consignés qu'une fois l'exercice terminé
    Quand j'envoie une requête "POST" sur "/api/v1/exercises/{exercice}/lessons" avec le corps :
      """
      {"kind": "strength", "content": "Accueil rapide des familles."}
      """
    Alors le code de réponse est 422

  Scénario: Un enseignement est capitalisé en fiche de connaissance
    Étant donné j'envoie une requête "POST" sur "/api/v1/exercises/{exercice}/conduct" avec le corps :
      """
      {"transition": "start"}
      """
    Et j'envoie une requête "POST" sur "/api/v1/exercises/{exercice}/conduct" avec le corps :
      """
      {"transition": "finish"}
      """
    Quand je visite la page "/fr/exercices/{exercice}"
    Et je sélectionne "improvement" dans "Nature"
    Et je remplis "Enseignement" avec "Prévoir un point de regroupement abrité."
    Et je soumets le formulaire avec le bouton "Consigner l'enseignement"
    Alors je vois "L'enseignement a été consigné."
    Et je vois "Axe d'amélioration"
    Quand je soumets le formulaire avec le bouton "Capitaliser en fiche"
    Alors je vois "L'enseignement a été capitalisé en fiche (brouillon)."
    Et je vois "RETEX · Séisme modéré"
    Et je vois "Brouillon"
    Et je vois "Prévoir un point de regroupement abrité."
