# language: fr
@systeme
Fonctionnalité: Santé de la plateforme
  Afin de superviser l'écosystème ADESS
  En tant qu'exploitant
  Je veux connaître l'état de l'API sans être connecté

  Scénario: L'API répond qu'elle est opérationnelle
    Quand j'envoie une requête "GET" sur "/api/v1/health"
    Alors le code de réponse est 200
    Et la réponse contient les valeurs :
      | status      | OK   |
      | environment | test |
