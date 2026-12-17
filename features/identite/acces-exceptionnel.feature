# language: fr
@identite
Fonctionnalité: Accès exceptionnel justifié, approuvé par l'autorité compétente, limité et tracé
  Afin qu'aucun administrateur ne s'attribue ni n'accorde seul un droit sur des informations confidentielles
  En tant qu'administratrice de la plateforme
  Je veux qu'un accès au contenu d'une structure soit demandé avec une justification, approuvé par le président de cette structure ou son délégataire, limité à 24 heures et tracé

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
      | ADESS-BE  | ADESS Belgique      | nationale      | BE   | fr,nl   |
    Et les comptes suivants existent :
      | email            | nom              | statut | administrateur | double authentification |
      | ada@adess.test   | Ada Admin        | actif  | oui            | oui                     |
      | bea@adess.test   | Béa Seconde      | actif  | oui            | oui                     |
      | sans@adess.test  | Sam SansMFA      | actif  | oui            | non                     |
      | paule@adess.test | Paule Présidente | actif  | non            | oui                     |
    Et les mandats suivants existent :
      | email            | structure | fonction  |
      | paule@adess.test | ADESS-FR  | président |

  Scénario: Une administratrice demande un accès, la présidente de la structure l'approuve, puis il prend fin
    Étant donné je suis connecté en tant que "ada@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/studies"
    Alors le code de réponse est 403
    Quand je suis sur la page "/fr/admin/acces-exceptionnels"
    Et je sélectionne "ADESS France (ADESS-FR)" dans "Structure"
    Et je remplis "Justification" avec "Vérification d'un signalement de contenu illicite (ticket 118)."
    Et je remplis "Durée (heures, 24 au plus)" avec "2"
    Et je soumets le formulaire avec le bouton "Demander l'accès"
    Alors je vois "l'autorité compétente de la structure doit l'approuver"
    Et je vois "En attente d'approbation"
    Et je ne vois pas "Approuver"
    Et je ne vois pas "la demande reste suspendue"
    Étant donné je suis connecté en tant que "bea@adess.test"
    Et je suis sur la page "/fr/admin/acces-exceptionnels"
    Alors je ne vois pas "Approuver"
    Étant donné je suis connecté en tant que "paule@adess.test"
    Et je suis sur la page "/fr/mon-espace"
    Quand je clique sur le lien "Accès exceptionnels à décider"
    Et je soumets le formulaire avec le bouton "Approuver"
    Alors je vois "L'accès exceptionnel est approuvé."
    Et je vois "En vigueur"
    Et je vois "Décidé par Paule Présidente"
    Étant donné je suis connecté en tant que "ada@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/studies"
    Alors le code de réponse est 200
    Quand je suis sur la page "/fr/admin/acces-exceptionnels"
    Et je soumets le formulaire avec le bouton "Mettre fin"
    Alors je vois "L'accès exceptionnel a pris fin."
    Et je vois "Révoqué"
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_FR}/studies"
    Alors le code de réponse est 403

  Scénario: Un autre administrateur de la plateforme n'approuve pas par son seul rôle
    Étant donné je suis connecté en tant que "ada@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/exceptional-accesses" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "role": "member", "justification": "Vérification d'un signalement de contenu illicite.", "hours": 2}
      """
    Alors le code de réponse est 201
    Et je mémorise "id" sous "acces"
    Étant donné je suis connecté en tant que "bea@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/exceptional-accesses/{acces}/decision" avec le corps :
      """
      {"approve": true}
      """
    Alors le code de réponse est 403
    Étant donné je suis connecté en tant que "ada@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/exceptional-accesses/{acces}/decision" avec le corps :
      """
      {"approve": true}
      """
    Alors le code de réponse est 403

  Scénario: Sans autorité compétente enregistrée, la demande reste suspendue
    Étant donné je suis connecté en tant que "ada@adess.test"
    Et je suis sur la page "/fr/admin/acces-exceptionnels"
    Quand je sélectionne "ADESS Belgique (ADESS-BE)" dans "Structure"
    Et je remplis "Justification" avec "Vérification d'un signalement de contenu illicite (ticket 119)."
    Et je remplis "Durée (heures, 24 au plus)" avec "1"
    Et je soumets le formulaire avec le bouton "Demander l'accès"
    Alors je vois "la demande reste suspendue"
    Quand j'envoie une requête "GET" sur "/api/v1/structures/{structure_ADESS_BE}/studies"
    Alors le code de réponse est 403

  Scénario: Sans double authentification, aucun accès exceptionnel n'est demandé
    Étant donné je suis connecté en tant que "sans@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/exceptional-accesses" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "role": "member", "justification": "Vérification d'un signalement de contenu illicite.", "hours": 2}
      """
    Alors le code de réponse est 403
    Et la réponse contient "detail" égal à "This sensitive action requires an active two-factor authentication."
