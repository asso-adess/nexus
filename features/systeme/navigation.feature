# language: fr
@systeme @web
Fonctionnalité: Navigation multilingue dans l'écosystème
  Afin d'utiliser l'écosystème dans ma langue
  En tant que visiteur
  Je veux consulter les pages en français ou en anglais

  Scénario: La page d'accueil présente l'écosystème en français
    Quand je visite la page "/fr/"
    Alors la page répond avec le code 200
    Et je vois "L'écosystème ADESS"
    Et je vois "ADESS Knowledge"
    Et je vois "Validation humaine"

  Scénario: Le visiteur passe la page d'accueil en anglais
    Étant donné je suis sur la page "/fr/"
    Quand je clique sur le lien "EN"
    Alors je vois "The ADESS ecosystem"
    Et je vois "Human validation"

  Scénario: Le visiteur ouvre un composant depuis sa tuile
    Étant donné je suis sur la page "/fr/"
    Quand je clique sur le lien "ADESS Knowledge"
    Alors la page répond avec le code 200
    Et je vois "Connaissances"

  Scénario: Une langue non proposée n'existe pas
    Quand je visite la page "/de/"
    Alors la page répond avec le code 404
