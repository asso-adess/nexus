# language: fr
@sites
Fonctionnalité: Site public par structure et publications multilingues
  Afin de m'informer
  En tant que visiteur
  Je veux consulter le site de l'association de mon pays dans ma langue

  Contexte:
    Étant donné le réseau suivant existe :
      | code      | nom                 | type           | pays | langues |
      | ADESS-INT | ADESS International | internationale |      | en,fr   |
      | ADESS-BE  | ADESS Belgique      | nationale      | BE   | fr,nl   |
    Et les comptes suivants existent :
      | email            | nom          | statut | administrateur |
      | chef@adess.test  | Chloé Coordo | actif  | non            |
      | admin@adess.test | Ada Admin    | actif  | non            |
    Et les habilitations suivantes existent :
      | email            | structure | rôle           |
      | chef@adess.test  | ADESS-BE  | coordinateur   |
      | admin@adess.test | ADESS-BE  | administrateur |

  Scénario: Une actualité rédigée en néerlandais est publiée par l'administratrice
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je sélectionne "nl" dans "Langue"
    Et je remplis "Titre" avec "Inzameling van kleding"
    Et je remplis "Texte" avec "Zaterdag in Brussel."
    Et je soumets le formulaire avec le bouton "Enregistrer le brouillon"
    Alors je vois "La publication a été enregistrée en brouillon."
    Et je ne vois pas "Publier « Inzameling van kleding »"
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je soumets le formulaire avec le bouton "Publier « Inzameling van kleding »"
    Alors je vois "La publication est en ligne."
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/site/ADESS-BE/nl"
    Alors je vois "Inzameling van kleding"
    Et je vois "Zaterdag in Brussel."
    Quand je visite la page "/fr/site/ADESS-BE/fr"
    Alors je ne vois pas "Inzameling van kleding"
    Et je vois "Aucune actualité pour le moment."

  Scénario: Une langue non proposée par la structure n'a pas de site
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/site/ADESS-BE/en"
    Alors la page répond avec le code 404

  Scénario: Un article publié a sa propre adresse, référencée par les moteurs de recherche
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je sélectionne "fr" dans "Langue"
    Et je remplis "Titre" avec "Premiers secours à l'école"
    Et je remplis "Texte" avec "Apprendre les gestes qui sauvent dès 10 ans."
    Et je remplis "Titre pour les moteurs de recherche" avec "Gestes qui sauvent à l'école"
    Et je soumets le formulaire avec le bouton "Enregistrer le brouillon"
    Et je soumets le formulaire avec le bouton "Publier « Premiers secours à l'école »"
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/site/ADESS-BE/fr"
    Et je clique sur le lien "Lire l'article"
    Alors le titre de la page contient "Gestes qui sauvent à l'école"
    Et je vois "Apprendre les gestes qui sauvent dès 10 ans."
    Quand je visite la page "/site/ADESS-BE/sitemap.xml"
    Alors je vois "/fr/site/ADESS-BE/fr/articles/premiers-secours-a-l-ecole"
    Quand je visite la page "/fr/site/ADESS-BE/fr/articles/article-inconnu"
    Alors la page répond avec le code 404

  Scénario: Les articles sont classés par catégorie, tag et auteur
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je remplis "Nom (français)" avec "Prévention"
    Et je remplis "Nom (néerlandais)" avec "Preventie"
    Et je soumets le formulaire avec le bouton "Ajouter la catégorie"
    Alors je vois "La catégorie a été ajoutée."
    Quand je sélectionne "fr" dans "Langue"
    Et je remplis "Titre" avec "Les gestes qui sauvent"
    Et je remplis "Texte" avec "Alerter, masser, défibriller."
    Et je sélectionne "Prévention" dans "Catégorie"
    Et je remplis "Tags" avec "secours, ecole"
    Et je soumets le formulaire avec le bouton "Enregistrer le brouillon"
    Et je soumets le formulaire avec le bouton "Publier « Les gestes qui sauvent »"
    Et je remplis "Titre" avec "Assemblée générale"
    Et je sélectionne "fr" dans "Langue"
    Et je remplis "Texte" avec "Ordre du jour."
    Et je soumets le formulaire avec le bouton "Enregistrer le brouillon"
    Et je soumets le formulaire avec le bouton "Publier « Assemblée générale »"
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/site/ADESS-BE/fr"
    Et je clique sur le lien "Prévention"
    Alors je vois "Catégorie : Prévention"
    Et je vois "Les gestes qui sauvent"
    Et je ne vois pas "Assemblée générale"
    Quand je clique sur le lien "#ecole"
    Alors je vois "Tag : #ecole"
    Quand je clique sur le lien "Ada Admin"
    Alors je vois "Articles de Ada Admin"
    Et je vois "Assemblée générale"
