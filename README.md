# sesame

> Les codes d'accès aux salles de la Maison des Ligues, au bon endroit, pour les bonnes personnes.

**sesame** est une application web PHP qui gère les **digicodes des salles** de la Maison des Ligues (M2L). Elle s'appuie sur la base de réservation de salles **MRBS** (application VALRES) : chaque utilisateur retrouve le code des salles qu'il a réservées, et l'administrateur supervise et régénère l'ensemble des codes.

## Fonctionnalités

| Profil | Fonctionnalité |
| --- | --- |
| Tous | Connexion par nom d'utilisateur et mot de passe (`index.php`) |
| Tous | Mot de passe oublié : un nouveau mot de passe est généré et envoyé par e-mail (`motDePasseOublie.php` → `verifierAdresse.php` → `reinitialiserMotDePasse.php`) |
| Utilisateur | Consultation de ses réservations : salle, dates de début et de fin, digicode associé (`digicodes.php`) |
| Administrateur | Liste de toutes les salles avec leur digicode, et régénération des codes en un clic (`digicodes.php`) |
| Administrateur | Envoi d'un e-mail à un ou plusieurs destinataires séparés par `;` (`envoiMail.php`) |

Les droits dépendent du champ `level` de la table `mrbs_users` : `2` = administrateur, `1` = utilisateur.

## Structure du projet

```
.
├── index.php                    # Page de connexion / déconnexion
├── digicodes.php                # Tableau de bord des digicodes (admin et utilisateur)
├── envoiMail.php                # Envoi d'e-mails (admin)
├── motDePasseOublie.php         # Formulaire « mot de passe oublié »
├── verifierAdresse.php          # Vérification de l'adresse e-mail saisie
├── reinitialiserMotDePasse.php  # Génération et envoi du nouveau mot de passe
├── js/
│   └── afficherMotDePasse.js    # Affichage / masquage du mot de passe
└── styles/
    └── style.css                # Feuille de style
```

Les pages font également appel à des fichiers **absents de ce dépôt**, à fournir pour faire fonctionner l'application :

- `include/_inc_parametres.php` et `include/_inc_connexion.php` : paramètres et connexion PDO à la base MySQL (variable `$cnx`)
- `include/fonction_digicode.php` : `getAllDigicode()`, `getUserDigicode()`, `regénerationDigit()`
- `include/fonctionVerifCode.php` : `getCode()` (génération de mot de passe)
- `include/redirect.php`, `include/Outils.class.php`, `include/envoieDemail.php` : redirection et envoi d'e-mails
- `menu.php` : menu de navigation (ses liens doivent pointer vers `digicodes.php` et `envoiMail.php`)
- `images/logo.jpg` : logo M2L

## Prérequis

- Serveur web avec PHP (extension PDO MySQL)
- Base MySQL contenant les tables MRBS (`mrbs_users`, etc.) ; les mots de passe y sont stockés en MD5
- Un serveur d'envoi d'e-mails configuré pour PHP

## Installation

1. Cloner le dépôt dans le répertoire servi par le serveur web.
2. Ajouter les fichiers `include/`, `menu.php` et `images/` listés ci-dessus.
3. Renseigner les paramètres de connexion à la base dans `include/_inc_parametres.php`.
4. Ouvrir `index.php` dans un navigateur et se connecter avec un compte MRBS.

## Suivi des versions

<!-- readme-sync:start -->

| Tool | Version |
| --- | --- |
| PHP (CI) | `8.6.0` |

<!-- readme-sync:end -->

Dependabot vérifie chaque semaine l’image PHP utilisée par la CI et les versions des actions GitHub. Les mises à jour proposées passent par le workflow **Vérification PHP**, qui contrôle la syntaxe de tous les fichiers PHP suivis par Git avec la version proposée.

La version de PHP en production, MySQL/MRBS et les fichiers externes restent gérés sur le serveur. La vérification syntaxique ne couvre pas les dépréciations à l’exécution ni les parcours qui dépendent de ces services.
