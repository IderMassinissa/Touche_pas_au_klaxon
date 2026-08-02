# Touche pas au klaxon

Application de covoiturage inter-sites permettant aux employés de proposer et consulter des trajets planifiés entre les différentes agences de l'entreprise, afin de favoriser le partage de véhicule.

Projet réalisé dans le cadre du titre professionnel Développeur Web (CENEF) — devoir "Mise en place d'une application MVC en PHP".

## Fonctionnalités

- **Visiteur** : consultation des trajets à venir ayant des places disponibles, triés par date de départ croissante
- **Utilisateur connecté** : détails d'un trajet (auteur, contact, places totales), proposition d'un trajet, modification/suppression de ses propres trajets
- **Administrateur** : liste des utilisateurs, gestion complète des agences (CRUD), liste et suppression des trajets

## Stack technique

- PHP 8.2, architecture MVC
- MySQL / MariaDB
- Bootstrap 5 + Sass (palette de couleurs imposée)
- Routeur : izniburak/router (https://packagist.org/packages/izniburak/router)
- PHPUnit (tests unitaires) et PHPStan (analyse statique)

## Prérequis

- PHP >= 8.2
- Composer
- MySQL ou MariaDB
- Node.js et npm (pour la compilation Sass)
- Un environnement de type XAMPP/Laragon fonctionne pour l'ensemble de ces prérequis

## Installation

1. Cloner le dépôt :

git clone https://github.com/IderMassinissa/Touche_pas_au_klaxon.git
cd Touche_pas_au_klaxon

2. Installer les dépendances PHP :

composer install

3. Installer les dépendances front et compiler le CSS :

npm install
npm run build:css

4. Configurer l'environnement : copier `.env.example` en `.env` (valeurs par défaut adaptées à une installation XAMPP locale, à ajuster si besoin) :

copy .env.example .env

5. Créer la base de données :

C:\xampp\mysql\bin\mysql -u root -p < database\schema.sql

(mot de passe vide par défaut sur XAMPP, laisser le champ vide et valider). Si `mysql` est déjà dans le PATH, la commande `mysql -u root -p < database\schema.sql` suffit.

6. Alimenter la base avec le jeu d'essai :

php database\seed.php

## Lancement

php -S localhost:8000 -t public

L'application est accessible sur http://localhost:8000

## Comptes de test

| Rôle           | Email                      | Mot de passe |
| -------------- | -------------------------- | ------------ |
| Administrateur | admin@touchepasauklaxon.fr | password123  |
| Utilisateur    | alexandre.martin@email.fr  | password123  |

## Tests et qualité de code

Lancer les tests unitaires :

vendor\bin\phpunit

Lancer l'analyse statique :

vendor\bin\phpstan analyse

## Documentation

- MCD : docs/mcd.png
- MLD : docs/mld.txt
- Brief du projet : docs/675ab4fa88505c82ee077210.pdf
