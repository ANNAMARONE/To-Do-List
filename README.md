<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>


# Todo List - Laravel

## Description

Cette application est une **Todo List** développée avec  **Laravel** .
Elle permet aux utilisateurs de gérer leurs tâches facilement : ajouter, modifier, supprimer et marquer une tâche comme terminée.

## Fonctionnalités

* Ajouter une nouvelle tâche
* Modifier une tâche
* Supprimer une tâche
* Marquer une tâche comme **terminée**
* Remettre une tâche **en cours**
* Affichage des tâches **en cours** et **terminées**

## Technologies utilisées

* PHP
* Laravel
* Blade (Template Engine)
* HTML / CSS
* Font Awesome (icônes)

## Installation

1. Cloner le projet

```
git clone https://github.com/ANNAMARONE/To-Do-List.git
```

2. Aller dans le dossier du projet

```
cd To-Do-List
```

3. Installer les dépendances

```
composer install
```

4. Copier le fichier `<span>.env</span>`

```
cp .env.example .env
```

5. Générer la clé de l'application

```
php artisan key:generate
```

6. Configurer la base de données dans `<span>.env</span>`
7. Lancer les migrations

```
php artisan migrate
```

8. Démarrer le serveur

```
php artisan serve
```

L'application sera accessible sur :

```
http://127.0.0.1:8000
```

## Structure principale

```
app/

 └── Http/Controllers/
     └── TaskController.php

resources/views/tasks/
 ├── index.blade.php
 ├── create.blade.php
 └── edit.blade.php

database/migrations/
 └── create_tasks_table.php
```

![Aperçu](image/README/gestion-taches.png)
