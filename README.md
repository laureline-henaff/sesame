# sesame

> Les codes d'accès aux salles de la Maison des Ligues, au bon endroit, pour les bonnes personnes.

**sesame** est une application web PHP qui gère les **digicodes des salles** de la Maison des Ligues (M2L). Elle s'appuie sur la base de réservation de salles **MRBS** (application VALRES) : chaque utilisateur retrouve le code des salles qu'il a réservées, et l'administrateur supervise et régénère l'ensemble des codes.

## Fonctionnalités

| Profil | Fonctionnalité |
| --- | --- |
| Tous | Connexion par nom d'utilisateur et mot de passe (`index.php`) |
| Tous | Mot de passe oublié : un nouveau mot de passe est généré et envoyé par e-mail (`forgetMdp.php` → `getAdr.php` → `mailMdp.php`) |
| Utilisateur | Consultation de ses réservations : salle, dates de début et de fin, digicode associé (`gestion.php`) |
| Administrateur | Liste de toutes les salles avec leur digicode, et régénération des codes en un clic (`gestion.php`) |
| Administrateur | Envoi d'un e-mail à un ou plusieurs destinataires séparés par `;` (`mail.php`) |

Les droits dépendent du champ `level` de la table `mrbs_users` : `2` = administrateur, `1` = utilisateur.

## Structure du projet

```
.
├── index.php        # Page de connexion / déconnexion
├── gestion.php      # Tableau de bord des digicodes (admin et utilisateur)
├── mail.php         # Envoi d'e-mails (admin)
├── forgetMdp.php    # Formulaire « mot de passe oublié »
├── getAdr.php       # Vérification de l'adresse e-mail saisie
├── mailMdp.php      # Génération et envoi du nouveau mot de passe
└── styles/
    ├── style.css    # Feuille de style
    └── js.js        # Affichage / masquage du mot de passe
```

Les pages font également appel à des fichiers **absents de ce dépôt**, à fournir pour faire fonctionner l'application :

- `include/_inc_parametres.php` et `include/_inc_connexion.php` : paramètres et connexion PDO à la base MySQL (variable `$cnx`)
- `include/fonction_digicode.php` : `getAllDigicode()`, `getUserDigicode()`, `regénerationDigit()`
- `include/fonctionVerifCode.php` : `getCode()` (génération de mot de passe)
- `include/redirect.php`, `include/Outils.class.php`, `include/envoieDemail.php` : redirection et envoi d'e-mails
- `menu.php` : menu de navigation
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
