# TaskManager API

API REST de gestion de projets et de tâches développée avec Laravel. Elle permet aux utilisateurs de créer un compte, de se connecter et de gérer leurs projets ainsi que les tâches associées.

Le projet repose sur une authentification sécurisée avec Laravel Sanctum et une organisation structurée des réponses JSON.

## Fonctionnalités

### Authentification
- Inscription des utilisateurs.
- Connexion avec génération d'un token.
- Déconnexion.
- Accès aux informations de l'utilisateur connecté.
- Protection des routes avec Laravel Sanctum.

### Gestion des projets
- Créer un projet.
- Consulter la liste de ses projets.
- Consulter un projet précis.
- Modifier un projet.
- Supprimer un projet.

### Gestion des tâches
- Créer une tâche dans un projet.
- Consulter les tâches d'un projet.
- Consulter une tâche précise.
- Modifier une tâche.
- Supprimer une tâche.

### Sécurité et qualité du code
- Protection des routes avec Sanctum.
- Isolation des données : chaque utilisateur accède uniquement à ses propres projets et tâches.
- Validation des données avec Laravel Form Requests.
- Structuration des réponses avec Laravel API Resources.
- Centralisation des réponses JSON avec une classe `ApiResponse`.
- Gestion personnalisée des erreurs API.

## Technologies utilisées

- PHP 8.5
- Laravel 13
- MySQL
- Laravel Sanctum
- Laravel Form Requests
- Laravel API Resources
- Git et GitHub
- Postman pour les tests API

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/mbn290903-arch/task_Manager.git
```

### 2. Accéder au projet

```bash
cd task_Manager
```

### 3. Installer les dépendances

```bash
composer install
```

### 4. Configurer l'environnement

Copier le fichier d'environnement :

```bash
cp .env.example .env
```

Générer la clé de l'application :

```bash
php artisan key:generate
```

Configurer ensuite les informations de connexion à MySQL dans le fichier `.env`.

### 5. Créer les tables

```bash
php artisan migrate
```

### 6. Démarrer le serveur

```bash
php artisan serve
```

L'API sera accessible par défaut à l'adresse :

`http://127.0.0.1:8000`

## Authentification

L'API utilise Laravel Sanctum.

Après une connexion réussie, l'utilisateur reçoit un token qu'il doit transmettre dans l'en-tête des requêtes protégées :

```http
Authorization: Bearer VOTRE_TOKEN
Accept: application/json
```

## Principales routes API

Toutes les routes commencent par `/api`.

### Authentification

| Méthode | Route | Description | Accès |
|---|---|---|---|
| POST | `/register` | Inscription | Public |
| POST | `/login` | Connexion | Public |
| POST | `/logout` | Déconnexion | Authentifié |
| GET | `/user` | Utilisateur connecté | Authentifié |

### Projets

| Méthode | Route | Description |
|---|---|---|
| GET | `/projets` | Liste des projets |
| POST | `/projets` | Créer un projet |
| GET | `/projets/{id}` | Détails d'un projet |
| PUT | `/projets/{id}` | Modifier un projet |
| DELETE | `/projets/{id}` | Supprimer un projet |

### Tâches

| Méthode | Route | Description |
|---|---|---|
| GET | `/projets/{id}/taches` | Liste des tâches d'un projet |
| POST | `/projets/{id}/taches` | Créer une tâche |
| GET | `/projets/{id}/taches/{tacheId}` | Détails d'une tâche |
| PUT | `/projets/{id}/taches/{tacheId}` | Modifier une tâche |
| DELETE | `/projets/{id}/taches/{tacheId}` | Supprimer une tâche |

Les routes des projets et des tâches nécessitent une authentification.

## Données principales

### Projet
- `nom`
- `description`
- `statut`
- `date_debut`
- `date_fin`

Les statuts possibles sont :
- `en_attente`
- `en_cours`
- `termine`

### Tâche
- `titre`
- `description`
- `statut`
- `priorite`
- `date_echeance`

Les statuts possibles sont :
- `en_attente`
- `en_cours`
- `termine`

Les priorités possibles sont :
- `basse`
- `normale`
- `haute`

## Tests

Les différents endpoints ont été testés avec **Postman**, notamment :

- L'inscription et la connexion.
- L'authentification avec Bearer Token.
- Les opérations CRUD sur les projets.
- Les opérations CRUD sur les tâches.
- La validation des données.
- La gestion des erreurs.
- La protection des données entre utilisateurs.

## Architecture du projet

Les principaux éléments développés :

```text
app/
├── Helpers/
│   └── ApiResponse.php
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── ProjetController.php
│   │   └── TacheController.php
│   ├── Requests/
│   │   ├── StoreProjetRequest.php
│   │   ├── UpdateProjetRequest.php
│   │   ├── StoreTacheRequest.php
│   │   └── UpdateTacheRequest.php
│   └── Resources/
│       ├── ProjetResource.php
│       └── TacheResource.php
```

## Auteur

Projet réalisé dans le cadre de l'apprentissage et de la mise en pratique du développement d'API REST avec Laravel.

**Dépôt GitHub :**  
https://github.com/mbn290903-arch/task_Manager

---

*TaskManager API — Gestion de projets et de tâches avec Laravel.*