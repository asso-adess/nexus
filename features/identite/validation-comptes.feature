# language: fr
@identite
Fonctionnalité: Validation humaine des comptes
  Afin d'empêcher les faux comptes
  En tant qu'administrateur de la plateforme
  Je veux valider, refuser ou suspendre les comptes

  Contexte:
    Étant donné les comptes suivants existent :
      | email            | nom          | statut     | administrateur |
      | admin@adess.test | Ada Admin    | actif      | oui            |
      | lea@adess.test   | Léa Bénévole | en attente | non            |
      | faux@spam.test   | Faux Compte  | en attente | non            |

  Scénario: L'administrateur valide un compte depuis le back-office
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/admin/comptes"
    Alors je vois "Léa Bénévole"
    Et je vois "Faux Compte"
    Quand je soumets le formulaire avec le bouton "Valider"
    Alors je vois "Le compte a été validé."

  Scénario: Un compte refusé ne peut pas se connecter
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/accounts/{compte_faux}/review" avec le corps :
      """
      {"transition": "reject"}
      """
    Alors le code de réponse est 200
    Et la réponse contient "status" égal à "rejected"
    Étant donné je ne suis pas connecté
    Quand j'envoie une requête "POST" sur "/api/v1/auth/login" avec le corps :
      """
      {"username": "faux@spam.test", "password": "mot-de-passe-solide"}
      """
    Alors le code de réponse est 401

  Scénario: Un compte en attente ne peut pas être suspendu
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/accounts/{compte_lea}/review" avec le corps :
      """
      {"transition": "suspend"}
      """
    Alors le code de réponse est 422

  Scénario: Un membre n'accède pas à la validation des comptes
    Étant donné les comptes suivants existent :
      | email           | nom         | statut |
      | marc@adess.test | Marc Membre | actif  |
    Et je suis connecté en tant que "marc@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/accounts?status=pending"
    Alors le code de réponse est 403
    Quand je visite la page "/fr/admin/comptes"
    Alors la page répond avec le code 403
