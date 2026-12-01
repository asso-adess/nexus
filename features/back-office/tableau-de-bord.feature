# language: fr
@back-office
Fonctionnalité: Tableau de bord du back-office
  Afin d'administrer l'écosystème
  En tant qu'administrateur de la plateforme
  Je veux voir les chiffres clés et retrouver les comptes

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut     | administrateur |
      | admin@adess.test | Ada Admin    | actif      | oui            |
      | lea@adess.test   | Léa Bénévole | en attente | non            |
      | marc@adess.test  | Marc Membre  | actif      | non            |

  Scénario: L'administrateur consulte le tableau de bord
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/admin"
    Alors je vois "1 comptes à valider"
    Et je vois "2 comptes actifs"
    Et je vois "1 associations nationales"
    Et je vois "Léa Bénévole"
    Et je vois "Marc Membre"

  Scénario: Les chiffres clés sont disponibles dans l'API
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/admin/dashboard"
    Alors le code de réponse est 200
    Et la réponse contient les valeurs :
      | pendingAccounts      | 1 |
      | activeAccounts       | 2 |
      | nationalAssociations | 1 |

  Scénario: Un membre n'accède pas au back-office
    Étant donné je suis connecté en tant que "marc@adess.test"
    Quand je visite la page "/fr/admin"
    Alors la page répond avec le code 403
