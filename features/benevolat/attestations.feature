# language: fr
@benevolat
Fonctionnalité: Attestations de bénévolat vérifiables
  Afin de valoriser mes compétences acquises
  En tant que bénévole
  Je veux obtenir une attestation officielle que chacun peut vérifier

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | admin@adess.test | Paul Admin   | actif  |
      | lea@adess.test   | Léa Bénévole | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle           |
      | admin@adess.test | ADESS-FR  | administrateur |
      | lea@adess.test   | ADESS-FR  | membre         |
    Et je suis connecté en tant que "admin@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/projects" avec le corps :
      """
      {"name": "Saison des crues", "description": "Se préparer."}
      """
    Et je mémorise "id" sous "projet"
    Et j'envoie une requête "POST" sur "/api/v1/projects/{projet}/missions" avec le corps :
      """
      {"title": "Accueil des sinistrés", "description": "Au gymnase.", "dueOn": "2099-06-01"}
      """
    Et je mémorise "id" sous "mission"
    Et j'envoie une requête "POST" sur "/api/v1/missions/{mission}/assignments" avec le corps :
      """
      {"accountId": "{compte_lea}"}
      """
    Étant donné je suis connecté en tant que "lea@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/missions/{mission}/contributions" avec le corps :
      """
      {"minutes": 360, "description": "Accueil des familles."}
      """
    Et je mémorise "id" sous "contribution"
    Étant donné je suis connecté en tant que "admin@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/contributions/{contribution}/review" avec le corps :
      """
      {"decision": "validate"}
      """

  Scénario: L'administrateur délivre une attestation, vérifiable publiquement
    Quand je visite la page "/fr/structures/{structure_ADESS_FR}/attestations"
    Et je sélectionne "{compte_lea}" dans "Membre"
    Et je soumets le formulaire avec le bouton "Délivrer l'attestation"
    Alors je vois "L'attestation a été délivrée."
    Et je vois "Cette attestation est authentique."
    Et je vois "Léa Bénévole"
    Et je vois "6 h de bénévolat validées"

  Scénario: Une personne non connectée vérifie un code
    Quand j'envoie une requête "POST" sur "/api/v1/structures/{structure_ADESS_FR}/attestations" avec le corps :
      """
      {"accountId": "{compte_lea}"}
      """
    Et je mémorise "code" sous "code"
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/attestations/verifier?code={code}"
    Alors je vois "Cette attestation est authentique."
    Et je vois "ADESS France atteste l'engagement bénévole de"
    Et je ne vois pas "lea@adess.test"

  Scénario: Un code inconnu n'est pas reconnu
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/attestations/verifier?code=AAAA-BBBB-CCCC"
    Alors la page répond avec le code 404
    Et je vois "Aucune attestation ne correspond à ce code."
