# language: fr
@identite
Fonctionnalité: Déconnexion à distance
  Afin qu'un appareil perdu ou un ordinateur partagé ne garde pas d'accès
  En tant que membre ou administrateur de la plateforme
  Je veux fermer toutes les sessions ouvertes d'un compte

  Contexte:
    Étant donné les comptes suivants existent :
      | email            | nom              | statut | administrateur |
      | lea@adess.test   | Léa Bénévole     | actif  | non            |
      | admin@adess.test | Admin Plateforme | actif  | oui            |

  Scénario: Un membre se déconnecte de tous ses appareils
    Étant donné je suis connecté en tant que "lea@adess.test"
    Et je suis sur la page "/fr/mon-espace"
    Quand je soumets le formulaire avec le bouton "Se déconnecter de tous mes appareils"
    Alors je vois "Se connecter"
    Quand je visite la page "/fr/mon-espace"
    Alors je vois "Se connecter"
    Et je ne vois pas "Mes structures"

  Scénario: L'administratrice de la plateforme ferme les sessions d'un compte, et la décision est tracée
    Étant donné je suis connecté en tant que "admin@adess.test"
    Et je suis sur la page "/fr/admin/comptes?statut=active"
    Quand je soumets le formulaire avec le bouton "Fermer ses sessions"
    Alors je vois "Les sessions ouvertes du compte ont été fermées."
    Quand j'envoie une requête "GET" sur "/api/v1/accounts/{compte_lea}/decisions"
    Alors le code de réponse est 200
    Et la réponse contient "0.kind" égal à "sessions_revoked"

  Scénario: Un membre ne ferme pas les sessions d'une autre personne
    Étant donné les comptes suivants existent :
      | email           | nom         | statut |
      | marc@adess.test | Marc Durand | actif  |
    Et je suis connecté en tant que "marc@adess.test"
    Quand j'envoie une requête "POST" sur "/api/v1/accounts/{compte_lea}/sessions/revoke"
    Alors le code de réponse est 403
