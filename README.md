# Forum Symfony — UE 6.3 LP DWCA

[![Symfony](https://img.shields.io/badge/Symfony-5.4-000000?logo=symfony)](https://symfony.com)
[![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php)](https://php.net)
[![Doctrine](https://img.shields.io/badge/Doctrine-3.6-FC6A31)](https://www.doctrine-project.org)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap)](https://getbootstrap.com)

Application web de forum développée dans le cadre de l'**UE 6.3 — Développement web : approfondissement**, séquence 3.3 (Architecture MVC et Framework Symfony) — M. NGU.

**Étudiant :** Mikail Lekesiz
**Formation :** Licence Professionnelle DWCA 2025/2026 — Université de Strasbourg

---

## 📋 Sommaire

- [Aperçu](#aperçu)
- [Fonctionnalités](#fonctionnalités)
- [Stack technique](#stack-technique)
- [Architecture](#architecture)
- [Installation locale](#installation-locale)
- [Captures d'écran](#captures-décran)
- [Activités UE 6.3 séquence 3.3](#activités-ue-63-séquence-33)
- [Documentation](#documentation)

---

## Aperçu

Forum de discussion permettant aux utilisateurs de créer des sujets dans des catégories thématiques et d'y répondre par des messages. Implémentation complète : entités Doctrine, contrôleurs CRUD générés via le maker bundle, contrôleurs métier customs, templates Twig avec template Bootstrap 5 intégré.

![Page d'accueil](docs/screenshots/home.png)

## Fonctionnalités

- **Visiteur** — Consultation des catégories, sujets et messages
- **Utilisateur connecté** — Création de sujets, réponse aux discussions
- **Administrateur** — CRUD complet (Catégories, Sujets, Messages), modération (épinglage / verrouillage)
- **Layout responsive** — Bootstrap 5.3 avec navbar collapse mobile
- **Validation côté serveur** — Symfony Validator avec contraintes par attributs
- **Sécurité auto** — Échappement Twig, tokens CSRF sur formulaires de suppression

## Stack technique

| Couche | Technologie |
|--------|-------------|
| Framework | Symfony 5.4 LTS |
| Langage | PHP 8.2 |
| ORM | Doctrine ORM 3.6 + Migrations |
| Templating | Twig 3.x |
| Front-end | Bootstrap 5.3 + Bootstrap Icons 1.11 |
| Base de données | SQLite (dev) / MySQL (prod) |
| Sécurité | symfony/security-bundle + bcrypt |

## Architecture

Le projet suit l'architecture MVC standard de Symfony.

### Entités Doctrine

```
User ──< Topic >── Category
  │       │
  └──< Post >─┘
```

- **User** — compte utilisateur (implémente `UserInterface`)
- **Category** — catégorie thématique
- **Topic** — sujet de discussion (thread)
- **Post** — message dans un sujet

Voir [class diagram](docs/class_diagram.png) et [use case diagram](docs/usecase_diagram.png).

### Routes principales

| Méthode | URL | Nom de route | Description |
|---------|-----|--------------|-------------|
| GET | `/` | `home` | Liste des catégories |
| GET | `/forum/category/{id}` | `category_show` | Sujets d'une catégorie |
| GET\|POST | `/forum/topic/{id}` | `topic_show` | Détail + réponse |
| GET | `/forum/all` | `forum_all_topics` | Liste globale |
| GET | `/category/` | `app_category_index` | Admin CRUD |
| GET\|POST | `/topic/new` | `app_topic_new` | Création de sujet |

15 routes au total — voir `php bin/console debug:router`.

## Installation locale

### Prérequis

- PHP 8.2 avec extensions : `pdo_sqlite` (ou `pdo_mysql`), `mbstring`, `xml`, `intl`
- Composer 2.x
- Git

### Étapes

```bash
# Cloner le dépôt
git clone https://github.com/lekesiz/REPO_NAME.git forum
cd forum

# Installer les dépendances
composer install

# Créer la base SQLite et appliquer les migrations
php bin/console doctrine:migrations:migrate --no-interaction

# (Optionnel) Charger des données de démonstration
php seed.php

# Lancer le serveur de développement
php -S 127.0.0.1:8000 -t public public/index.php
```

Ouvrir [http://127.0.0.1:8000](http://127.0.0.1:8000) dans le navigateur.

### Configuration alternative MySQL

Créer un `.env.local` à la racine :

```env
APP_ENV=dev
DATABASE_URL="mysql://user:password@127.0.0.1:3306/forum?serverVersion=8.0"
```

## Captures d'écran

### Page d'accueil
![Accueil](docs/screenshots/home.png)

### Vue d'une catégorie
![Catégorie](docs/screenshots/category_symfony.png)

### Détail d'un sujet (avec formulaire de réponse)
![Sujet](docs/screenshots/topic_show.png)

### Tous les sujets
![Liste globale](docs/screenshots/all_topics.png)

### Interface admin (CRUD généré)
![Admin](docs/screenshots/admin_category_list.png)

## Activités UE 6.3 séquence 3.3

Ce dépôt couvre les 5 activités de la séquence 3.3 (M. NGU) :

| Activité | Description | Livrable |
|----------|-------------|----------|
| **Activité 1** | Installer Symfony sur environnement de dev + page personnalisée | Capture de la page personnalisée Symfony |
| **Activité 2** | Use Cases + User Stories + Class Diagram | [PDF analyse](docs/UE6.3_Activite2_Analyse_Conception_Forum.pdf) |
| **Activité 3** | Création des 4 entités Doctrine + migration | [PDF entités](docs/UE6.3_Activite3_Entites_Doctrine.pdf) + `src/Entity/` |
| **Activité 4** | Logique métier (CRUD + contrôleurs custom) + Twig | [PDF logique métier](docs/UE6.3_Activite4_Logique_Metier_Twig.pdf) + `src/Controller/` + `templates/` |
| **Activité 5** | Intégration template Bootstrap 5 + déploiement | Ce dépôt GitHub + captures |

## Documentation

- [Activité 2 — Analyse et conception](docs/UE6.3_Activite2_Analyse_Conception_Forum.pdf)
- [Activité 3 — Entités Doctrine](docs/UE6.3_Activite3_Entites_Doctrine.pdf)
- [Activité 4 — Logique métier + Twig](docs/UE6.3_Activite4_Logique_Metier_Twig.pdf)

## Structure du projet

```
forum/
├── bin/console              # CLI Symfony
├── config/                  # Configuration (packages, routes, services)
├── docs/                    # Documentation et captures
│   ├── screenshots/         # Captures d'écran
│   ├── class_diagram.png
│   ├── usecase_diagram.png
│   └── UE6.3_Activite*.pdf  # Livrables PDF
├── migrations/              # Migrations Doctrine
├── public/                  # Document root (index.php)
├── src/
│   ├── Controller/          # 4 contrôleurs (3 CRUD + 1 forum custom)
│   ├── Entity/              # 4 entités Doctrine
│   ├── Form/                # 3 FormTypes
│   ├── Repository/          # 4 repositories
│   └── Kernel.php
├── templates/               # 11 templates Twig + base.html.twig
│   ├── base.html.twig       # Layout commun avec Bootstrap 5
│   ├── home/                # Page d'accueil
│   ├── forum/               # Pages publiques (custom)
│   ├── category/            # CRUD catégories (généré)
│   ├── topic/               # CRUD sujets (généré)
│   └── post/                # CRUD messages (généré)
├── composer.json
├── seed.php                 # Données de démonstration
└── README.md
```

## Licence

Projet pédagogique — Université de Strasbourg, LP DWCA 2025/2026.
