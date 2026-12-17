# language: fr
@etudes
Fonctionnalité: Études collaboratives et validation
  Afin de produire une analyse validée
  En tant que coordinateur d'étude
  Je veux conduire une étude avec des contributeurs

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom             | statut | administrateur |
      | chef@adess.test  | Chloé Pilote    | actif  | non            |
      | lea@adess.test   | Léa Bénévole    | actif  | non            |
      | remi@adess.test  | Rémi Relecteur  | actif  | non            |
    Et les habilitations suivantes existent :
      | email           | structure | rôle         |
      | chef@adess.test | ADESS-FR  | coordinateur |
      | lea@adess.test  | ADESS-FR  | membre       |
      | remi@adess.test | ADESS-FR  | coordinateur |

  Scénario: Une étude passe du brouillon à la fiche de connaissance publiée
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/etudes"
    Et je remplis "Titre" avec "Précarité alimentaire des familles"
    Et je remplis "Problématique" avec "Pourquoi certaines familles ne viennent-elles plus ?"
    Et je soumets le formulaire avec le bouton "Ouvrir l'étude"
    Alors je vois "L'étude est ouverte."
    Quand je remplis "E-mail du membre" avec "lea@adess.test"
    Et je soumets le formulaire avec le bouton "Inviter"
    Alors je vois "Léa Bénévole"
    Et je mémorise l'adresse de la page sous "etude"
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "{etude}"
    Et je remplis "Analyse" avec "Les horaires de distribution ne conviennent plus aux familles qui travaillent."
    Et je soumets le formulaire avec le bouton "Enregistrer l'analyse"
    Et je soumets le formulaire avec le bouton "Soumettre à relecture"
    Alors je vois "En relecture"
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand je visite la page "{etude}"
    Alors je ne vois pas "Valider l'étude"
    Étant donné je suis connecté en tant que "remi@adess.test"
    Quand je visite la page "{etude}"
    Et je soumets le formulaire avec le bouton "Valider l'étude"
    Alors je vois "Validée"
    Quand je soumets le formulaire avec le bouton "Publier en fiche de connaissance"
    Et je clique sur le lien "Voir la fiche de connaissance"
    Alors je vois "Précarité alimentaire des familles"
    Et je vois "Les horaires de distribution ne conviennent plus"
