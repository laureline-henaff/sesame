# sesame

> Les codes d'accès aux salles de la Maison des Ligues, au bon endroit, pour les bonnes personnes.

**sesame** est une application web PHP qui gère les **digicodes des salles** de la Maison des Ligues (M2L). Elle s'appuie sur la base de réservation de salles **MRBS** (application VALRES) : chaque utilisateur retrouve le code des salles qu'il a réservées, et l'administrateur supervise et régénère l'ensemble des codes.

## Fonctionnalités

| Profil | Fonctionnalité |
| --- | --- |
| Tous | Connexion par nom d'utilisateur et mot de passe (`index.php`) |
| Tous | Mot de passe oublié : un nouveau mot de passe est généré et envoyé par e-mail (`motDePasseOublie.php` → `verifierAdresse.php` → `reinitialiserMotDePasse.php`) |
| Utilisateur et administrateur | Vos réservations et agenda des salles, filtrables par date et par salle (`reservations.php`) |
| Utilisateur et administrateur | Digicode de chaque salle associée dans « Vos réservations » (`reservations.php`) |
| Administrateur | Liste de toutes les salles avec leur digicode, et régénération des codes en un clic (`digicodes.php`) |
| Administrateur | Envoi d'un e-mail à un ou plusieurs destinataires séparés par `;` (`envoiMail.php`) |

Les droits dépendent du champ `level` de la table `mrbs_users` : `2` = administrateur, `1` = utilisateur.

## Structure du projet

```
.
├── index.php                    # Page de connexion / déconnexion
├── reservations.php             # Vos réservations et agenda des salles
├── menu.php                     # Navigation des pages historiques
├── include/                     # Connexion PDO et lecture de l’agenda MRBS
├── sql/                         # Table d’association entre salles et digicodes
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

Les fonctions historiques de digicode et de messagerie utilisent des fichiers **absents de ce dépôt** :

- `include/fonction_digicode.php` : `getAllDigicode()`, `getUserDigicode()`, `regénerationDigit()`
- `include/fonctionVerifCode.php` : `getCode()` (génération de mot de passe)
- `include/redirect.php`, `include/Outils.class.php`, `include/envoieDemail.php` : redirection et envoi d'e-mails
- `images/logo.jpg` : logo facultatif pour la page de connexion

## Prérequis

- Serveur web avec PHP (extension PDO MySQL)
- Base MySQL contenant les tables MRBS (`mrbs_users`, etc.) ; les mots de passe y sont stockés en MD5
- Un serveur d'envoi d'e-mails configuré pour PHP

## Installation

1. Cloner le dépôt dans le répertoire servi par le serveur web.
2. Configurer les variables d’environnement `SESAME_DB_HOST`, `SESAME_DB_PORT`, `SESAME_DB_NAME`, `SESAME_DB_USER` et `SESAME_DB_PASSWORD`. Les valeurs par défaut de l’hôte, du port et de la base sont respectivement `127.0.0.1`, `3306` et `mrbs_19`.
3. Ouvrir `index.php` avec un compte MRBS de niveau 1 ou 2. La connexion et l’agenda utilisent les tables `mrbs_users`, `mrbs_area`, `mrbs_room` et `mrbs_entry`.
4. Configurer les associations salle–digicode pour l’affichage dans « Vos réservations ». Les modules historiques restent nécessaires à la régénération des codes et aux fonctions de messagerie.

## Agenda MRBS

`Vos réservations` affiche les créneaux dont le champ `mrbs_entry.create_by` correspond au nom du compte connecté. `Agenda des salles` affiche les créneaux occupés des salles actives. Les deux vues se filtrent par date et par salle et affichent la salle et les horaires.

L’agenda est en lecture seule. Définir `SESAME_FUSEAU_RESERVATIONS` si la base MRBS utilise un autre fuseau que `Europe/Paris`.

## Association des salles et des digicodes

« Vos réservations » lit les codes existants dans `mrbs_digicode`, au format utilisé par ligucode (`id`, `numDigicode`). Les codes s’affichent uniquement pour les réservations du compte connecté, y compris pour un administrateur. L’agenda global affiche les horaires et les salles.

1. Exécuter `sql/association-digicodes.sql` dans la base MRBS utilisée par sesame.
2. Renseigner une ligne dans `sesame_room_digicode` par salle équipée. Utiliser l’identifiant de la salle dans `mrbs_room.id` et celui du code dans `mrbs_digicode.id`. Par exemple, pour relier la salle 11 au digicode 42 :

   ```sql
   INSERT INTO sesame_room_digicode (room_id, digicode_id) VALUES (11, 42);
   ```

Le compte SQL de sesame a besoin d’un accès en lecture aux deux tables. Une réservation reste visible si son code est absent ou si la table d’association n’a pas encore été installée.

## Suivi des versions

<!-- readme-sync:start -->

| Tool | Version |
| --- | --- |
| PHP (CI) | `8.6.0` |

<!-- readme-sync:end -->

Le workflow **CI PHP et mises à jour des dépendances** exécute la vérification **Syntaxe PHP** sur chaque pull request et chaque push sur `main`. Il vérifie la syntaxe des fichiers PHP suivis par Git avec l’image PHP proposée.

Renovate vérifie chaque semaine l’image Docker de la CI et les versions des actions GitHub. Les pull requests qui modifient sa configuration déclenchent une simulation. Un lancement manuel propose également la simulation par défaut.

La version de PHP en production, MySQL/MRBS et les fichiers externes restent gérés sur le serveur. La vérification syntaxique ne couvre pas les dépréciations à l’exécution ni les parcours qui dépendent de ces services.
