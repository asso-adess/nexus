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
    Et je vois "Soumettre à relecture « Inzameling van kleding »"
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
    Et je clique sur le lien "Premiers secours à l'école"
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

  Scénario: Un article passe en relecture, est programmé puis révisé avec son historique
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je sélectionne "fr" dans "Langue"
    Et je remplis "Titre" avec "Vague de froid"
    Et je remplis "Texte" avec "Couvrez-vous."
    Et je soumets le formulaire avec le bouton "Enregistrer le brouillon"
    Et je soumets le formulaire avec le bouton "Soumettre à relecture « Vague de froid »"
    Alors je vois "L'article a été soumis à relecture."
    Et je vois "En relecture"
    Et je ne vois pas "Programmer « Vague de froid »"
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je remplis "publishAt" avec "2099-01-15T08:00"
    Et je soumets le formulaire avec le bouton "Programmer « Vague de froid »"
    Alors je vois "La mise en ligne est programmée."
    Et je vois "15/01/2099 08:00"
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/site/ADESS-BE/fr"
    Alors je ne vois pas "Vague de froid"
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je clique sur le lien "Vague de froid"
    Et je remplis "Titre" avec "Grand froid : les bons réflexes"
    Et je soumets le formulaire avec le bouton "Enregistrer la nouvelle version"
    Alors je vois "La nouvelle version a été enregistrée."
    Et je vois "Historique des versions"
    Quand je soumets le formulaire avec le bouton "Restaurer la version 1"
    Alors je vois "La version a été restaurée."
    Et le titre de la page contient "Vague de froid"

  Scénario: Un article est illustré et enrichi de blocs depuis la médiathèque
    Étant donné je suis connecté en tant que "chef@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je clique sur le lien "Médiathèque"
    Et je joins une image de 1200 par 630 pixels dans "Image"
    Et je remplis "Texte alternatif" avec "Des bénévoles distribuent des couvertures"
    Et je soumets le formulaire avec le bouton "Téléverser"
    Alors je vois "L'image a été ajoutée à la médiathèque."
    Et je vois "1200×630"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je sélectionne "fr" dans "Langue"
    Et je remplis "Titre" avec "Grand froid : la maraude du soir"
    Et je remplis "Texte" avec "Chaque soir, nos équipes vont à la rencontre des personnes sans abri."
    Et je remplis "Chapô" avec "Une nuit avec l'équipe de la maraude."
    Et je sélectionne "Des bénévoles distribuent des couvertures" dans "Image à la une"
    Et je soumets le formulaire avec le bouton "Enregistrer le brouillon"
    Et je clique sur le lien "Grand froid : la maraude du soir"
    Et je sélectionne "Citation" dans "publication[blocks][1][type]"
    Et je remplis "publication[blocks][1][text]" avec "Un café chaud, c'est déjà un lien."
    Et je remplis "publication[blocks][1][author]" avec "Marc, bénévole"
    Et je soumets le formulaire avec le bouton "Enregistrer la nouvelle version"
    Alors je vois "La nouvelle version a été enregistrée."
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je soumets le formulaire avec le bouton "Publier « Grand froid : la maraude du soir »"
    Et je visite la page "/fr/site/ADESS-BE/fr"
    Alors je vois "Une nuit avec l'équipe de la maraude."
    Quand je clique sur le lien "Grand froid : la maraude du soir"
    Alors je vois "Un café chaud, c'est déjà un lien."
    Et je vois "— Marc, bénévole"

  Scénario: Un article est traduit, relié à sa traduction et visible dans le blog du réseau
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je sélectionne "fr" dans "Langue"
    Et je remplis "Titre" avec "Collecte de couvertures"
    Et je remplis "Texte" avec "Déposez vos couvertures dans nos antennes."
    Et je soumets le formulaire avec le bouton "Enregistrer le brouillon"
    Et je clique sur le lien "Collecte de couvertures"
    Alors je vois "Cet article n'est pas encore traduit."
    Quand je sélectionne "nl" dans "Langue de la traduction"
    Et je remplis "Titre traduit" avec "Inzameling van dekens"
    Et je soumets le formulaire avec le bouton "Commencer la traduction"
    Alors je vois "La traduction a été créée en brouillon, à partir du contenu de l'article."
    Et le titre de la page contient "Inzameling van dekens"
    Et je vois "Collecte de couvertures"
    Quand je soumets le formulaire avec le bouton "Publier « Inzameling van dekens »"
    Et je clique sur le lien "Collecte de couvertures"
    Et je soumets le formulaire avec le bouton "Publier « Collecte de couvertures »"
    Et je visite la page "/fr/site/ADESS-BE/fr/articles/collecte-de-couvertures"
    Alors je vois "Lire en : Nederlands"
    Quand je clique sur le lien "Nederlands"
    Alors le titre de la page contient "Inzameling van dekens"
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/blog?country=BE"
    Alors je vois "Blog du réseau"
    Et je vois "Collecte de couvertures"
    Et je vois "Inzameling van dekens"
    Quand je visite la page "/fr/blog?country=FR"
    Alors je ne vois pas "Collecte de couvertures"

  Scénario: Un lecteur cherche un article et s'abonne au flux RSS du site
    Étant donné je suis connecté en tant que "admin@adess.test"
    Quand je visite la page "/fr/structures/{structure_ADESS_BE}/publications"
    Et je sélectionne "fr" dans "Langue"
    Et je remplis "Titre" avec "Plan grand froid"
    Et je remplis "Texte" avec "Les maraudes sont renforcées dès que la température passe sous zéro."
    Et je soumets le formulaire avec le bouton "Enregistrer le brouillon"
    Et je soumets le formulaire avec le bouton "Publier « Plan grand froid »"
    Étant donné je ne suis pas connecté
    Quand je visite la page "/fr/site/ADESS-BE/fr"
    Et je remplis "Rechercher un article" avec "température zero"
    Et je soumets le formulaire avec le bouton "Rechercher"
    Alors je vois "1 article pour « température zero »."
    Et je vois "Plan grand froid"
    Quand je remplis "Rechercher un article" avec "inondation"
    Et je soumets le formulaire avec le bouton "Rechercher"
    Alors je vois "Aucun article ne correspond à votre recherche."
    Quand je remplis "Rechercher un article" avec "x"
    Et je soumets le formulaire avec le bouton "Rechercher"
    Alors la page répond avec le code 422
    Et je vois "Saisissez de 1 à 8 mots d'au moins 2 lettres"
    Quand je clique sur le lien "S'abonner (RSS)"
    Alors la page répond avec le code 200
    Et je vois "Plan grand froid"
