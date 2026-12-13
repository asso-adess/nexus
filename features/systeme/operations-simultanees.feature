# language: fr
@systeme
Fonctionnalité: Opérations simultanées
  Afin qu'une décision ne soit jamais écrasée sans que personne ne le voie
  En tant que personne qui agit sur une fiche partagée
  Je veux que mon action soit refusée si la fiche a été modifiée entre-temps, sans rien enregistrer

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email           | nom          | statut |
      | lea@adess.test  | Léa Bénévole | actif  |
      | chef@adess.test | Paul Chef    | actif  |
    Et les habilitations suivantes existent :
      | email           | structure | rôle           |
      | chef@adess.test | ADESS-FR  | administrateur |
    Et je suis connecté en tant que "lea@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/applications" avec le corps :
      """
      {"motivation": "Je souhaite rejoindre l'équipe crise."}
      """
    Et je mémorise "id" sous "demande_lea"

  Scénario: La fiche a changé pendant la décision : rien n'est enregistré et l'administrateur recommence
    Étant donné je suis connecté en tant que "chef@adess.test"
    Et je suis sur la page "/fr/structures/{structure_ADESS_FR}/adhesions"
    Et une autre personne enregistre la même fiche pendant ma prochaine action
    Quand je soumets le formulaire avec le bouton "Accepter"
    Alors je vois "La fiche a été modifiée par une autre personne pendant votre action. Rien n'a été enregistré : vérifiez-la et recommencez."
    Et je vois "Léa Bénévole"
    Quand je soumets le formulaire avec le bouton "Accepter"
    Alors je vois "La demande a été acceptée ; le demandeur est désormais membre."

  Scénario: Par l'API, une décision sur une fiche modifiée entre-temps est refusée
    Étant donné je suis connecté en tant que "chef@adess.test"
    Et une autre personne enregistre la même fiche pendant ma prochaine action
    Quand j'envoie une requête "POST" sur "/api/v1/applications/{demande_lea}/decision" avec le corps :
      """
      {"decision": "reject"}
      """
    Alors le code de réponse est 409
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/applications?status=pending"
    Alors le code de réponse est 200
    Et la réponse contient "0.id" égal à "{demande_lea}"
