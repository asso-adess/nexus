# language: fr
@organisation
Fonctionnalité: Structures du réseau ADESS
  Afin que chaque association nationale dispose de son périmètre autonome
  En tant qu'administrateur de la plateforme
  Je veux enregistrer ADESS International et les associations nationales

  Contexte:
    Étant donné les comptes suivants existent :
      | email            | nom        | administrateur |
      | admin@adess.test | Ada Admin  | oui            |
      | lea@adess.test   | Léa Membre | non            |

  Scénario: Enregistrer ADESS International puis ADESS France
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/structures" avec le corps :
      """
      {"code": "ADESS-INT", "name": "ADESS International", "type": "international", "languages": ["en", "fr"]}
      """
    Alors le code de réponse est 201
    Et je mémorise "id" sous "id_international"
    Quand j'envoie une requête "POST" sur "/api/v1/structures" avec le corps :
      """
      {"code": "ADESS-FR", "name": "ADESS France", "type": "national", "languages": ["fr"], "country": "FR", "parentId": "{id_international}"}
      """
    Alors le code de réponse est 201
    Et la réponse contient les valeurs :
      | code            | ADESS-FR          |
      | parentId        | {id_international} |
      | defaultLanguage | fr                |

  Scénario: Il n'existe qu'une seule structure internationale
    Étant donné le réseau suivant existe :
      | code      | nom                 | type          | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
    Et je suis connecté en tant que "admin@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/structures" avec le corps :
      """
      {"code": "ADESS-WORLD", "name": "ADESS World", "type": "international", "languages": ["en"]}
      """
    Alors le code de réponse est 409

  Scénario: Une association nationale doit être rattachée à l'internationale
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/structures" avec le corps :
      """
      {"code": "ADESS-BE", "name": "ADESS Belgique", "type": "national", "languages": ["fr", "nl"], "country": "BE"}
      """
    Alors le code de réponse est 422

  Scénario: Seul un administrateur de la plateforme enregistre une structure
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/structures" avec le corps :
      """
      {"code": "ADESS-INT", "name": "ADESS International", "type": "international", "languages": ["en"]}
      """
    Alors le code de réponse est 403

  Scénario: Le visiteur consulte le réseau dans sa langue
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
      | ADESS-BE  | ADESS Belgique      | nationale      | BE   | fr,nl   |
    Quand je visite la page "/fr/reseau"
    Alors je vois "ADESS France"
    Et je vois "Belgique"
    Et je vois "néerlandais"
    Quand je visite la page "/en/reseau"
    Alors je vois "Belgium"
    Et je vois "National association"
