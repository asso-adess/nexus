# language: fr
@back-office
Fonctionnalité: Documents de la structure
  Afin que chaque texte applicable soit identifié, versionné et tracé
  En tant que coordinateur ou administrateur d'une association nationale
  Je veux préparer, approuver et mettre en vigueur les versions de ses documents

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom                 | statut | administrateur |
      | chloe@adess.test | Chloé Coordinatrice | actif  | non            |
      | marc@adess.test  | Marc Administrateur | actif  | non            |
      | lea@adess.test   | Léa Bénévole        | actif  | non            |
      | admin@adess.test | Ada Plateforme      | actif  | oui            |
    Et les habilitations suivantes existent :
      | email            | structure | rôle           |
      | chloe@adess.test | ADESS-FR  | coordinateur   |
      | marc@adess.test  | ADESS-FR  | administrateur |
      | lea@adess.test   | ADESS-FR  | membre         |

  Scénario: Une version est préparée, approuvée par une autre personne, puis mise en vigueur
    Étant donné je suis connecté en tant que "chloe@adess.test"
    Et je suis sur la page "/fr/structures/{structure_ADESS_FR}/documents"
    Quand je remplis "Référence" avec "CH-01"
    Et je remplis "Intitulé" avec "Charte du bénévole"
    Et je remplis "Texte" avec "Texte fictif de la charte, version 1."
    Et je soumets le formulaire avec le bouton "Enregistrer le document"
    Alors je vois "Le document est enregistré ; sa première version est en préparation."
    Et je vois "Version 1 en préparation"
    Et je ne vois pas "Approuver la version 1"
    Et je mémorise l'adresse de la page sous "charte"
    Étant donné je suis connecté en tant que "marc@adess.test"
    Quand je visite la page "{charte}"
    Et je soumets le formulaire avec le bouton "Approuver la version 1"
    Alors je vois "La version est approuvée."
    Quand je soumets le formulaire avec le bouton "Mettre en vigueur la version 1"
    Alors je vois "La version est en vigueur ; la précédente est remplacée."
    Et je vois "Version 1 mise en vigueur"
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/documents"
    Et je clique sur le lien "Charte du bénévole"
    Alors je vois "Texte fictif de la charte, version 1."
    Et je ne vois pas "Historique"

  Scénario: Une version approuvée ne se modifie plus ; un changement passe par une nouvelle version
    Étant donné je suis connecté en tant que "marc@adess.test"
    Et je suis sur la page "/fr/structures/{structure_ADESS_FR}/documents"
    Quand je remplis "Référence" avec "RI-01"
    Et je remplis "Intitulé" avec "Règlement intérieur"
    Et je remplis "Texte" avec "Texte fictif du règlement."
    Et je soumets le formulaire avec le bouton "Enregistrer le document"
    Alors je ne vois pas "Approuver la version 1"
    Et je mémorise l'adresse de la page sous "reglement"
    Étant donné je suis connecté en tant que "chloe@adess.test"
    Quand je visite la page "{reglement}"
    Et je soumets le formulaire avec le bouton "Enregistrer le texte"
    Alors je vois "Le texte de la version en préparation est enregistré."
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/documents"
    Alors la page répond avec le code 403

  Scénario: Changer la référence garde le document et son historique
    Étant donné je suis connecté en tant que "chloe@adess.test"
    Et je suis sur la page "/fr/structures/{structure_ADESS_FR}/documents"
    Quand je remplis "Référence" avec "CV-01"
    Et je remplis "Intitulé" avec "Convention de mission"
    Et je remplis "Texte" avec "Texte fictif de la convention."
    Et je soumets le formulaire avec le bouton "Enregistrer le document"
    Et je remplis "rename[reference]" avec "CV-02"
    Et je soumets le formulaire avec le bouton "Modifier"
    Alors je vois "La référence et l'intitulé sont modifiés."
    Et je vois "CV-02 · Convention de mission"
    Et je vois "Référence ou intitulé modifié (auparavant : CV-01 · Convention de mission)"
