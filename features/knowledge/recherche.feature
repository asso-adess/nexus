# language: fr
@knowledge
Fonctionnalité: Recherche dans les connaissances
  Afin de retrouver rapidement l'information
  En tant que membre
  Je veux rechercher parmi les fiches que je peux lire

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-FR  | ADESS France        | nationale      | FR   | fr      |
    Et les comptes suivants existent :
      | email            | nom          | statut |
      | lea@adess.test   | Léa Bénévole | actif  |
      | coord@adess.test | Chloé Coordo | actif  |
    Et les habilitations suivantes existent :
      | email            | structure | rôle         |
      | lea@adess.test   | ADESS-FR  | membre       |
      | coord@adess.test | ADESS-FR  | coordinateur |
    Et je suis connecté en tant que "coord@adess.test"
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Crue : premiers gestes", "content": "Couper le gaz et l'électricité.", "level": "public"}
      """
    Et j'envoie une requête "POST" sur "/api/v1/knowledge-articles" avec le corps :
      """
      {"structureId": "{structure_ADESS_FR}", "title": "Canicule", "content": "Hydrater les personnes isolées.", "level": "public"}
      """

  Scénario: La recherche ne retient que les fiches correspondantes
    Quand je visite la page "/fr/connaissances?q=crue"
    Alors je vois "1 fiche(s)"
    Et je vois "Crue : premiers gestes"
    Et je ne vois pas "Canicule"

  Scénario: La recherche est limitée aux fiches que je peux lire
    Étant donné je suis connecté en tant que "lea@adess.test"
    Quand j'envoie une requête "GET" sur "/api/v1/knowledge-articles?q=canicule"
    Alors la liste contient 0 élément
