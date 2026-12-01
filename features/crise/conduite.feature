# language: fr
@crise
Fonctionnalité: Injects et conduite d'un exercice
  Afin de dérouler le scénario
  En tant qu'animateur
  Je veux programmer des injects et conduire l'exercice

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | lea@adess.test   | Léa Bénévole | actif  |
      | coord@adess.test | Chloé Coordo | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | lea@adess.test   | ADESS-FR  | membre       |
      | coord@adess.test | ADESS-FR  | coordinateur |
    Et je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/exercises" avec le corps :
      """
      {"title": "Tempête hivernale", "scenario": "Routes coupées, foyers isolés.", "scheduledOn": "{J+1}"}
      """
    Et je mémorise "id" sous "exercice"

  Scénario: L'animatrice programme un inject, démarre l'exercice et le déclenche
    Quand je visite la page "/fr/exercices/{exercice}"
    Et je remplis "Titre de l'inject" avec "Coupure de courant"
    Et je remplis "Message" avec "Le quartier sud est privé d'électricité."
    Et je remplis "Moment (minutes après le début)" avec "45"
    Et je soumets le formulaire avec le bouton "Programmer l'inject"
    Alors je vois "L'inject a été programmé."
    Et je vois "T+00:45"
    Quand je soumets le formulaire avec le bouton "Démarrer l'exercice"
    Alors je vois "L'exercice a démarré."
    Et je vois "En cours"
    Quand je soumets le formulaire avec le bouton "Déclencher « Coupure de courant »"
    Alors je vois "L'inject a été déclenché."
    Quand je soumets le formulaire avec le bouton "Terminer l'exercice"
    Alors je vois "L'exercice est terminé."
    Et je vois "Début de l'exercice"
    Et je vois "Fin de l'exercice"

  Scénario: Les joueurs ne voient pas les injects avant leur déclenchement
    Étant donné j'envoie une requête "POST" sur "/api/v1/exercises/{exercice}/injects" avec le corps :
      """
      {"title": "Rupture de digue", "message": "Évacuation immédiate.", "offsetMinutes": 90}
      """
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/exercices/{exercice}"
    Alors je ne vois pas "Rupture de digue"
    Quand j'envoie une requête "POST" sur "/api/v1/exercises/{exercice}/conduct" avec le corps :
      """
      {"transition": "start"}
      """
    Alors le code de réponse est 403
