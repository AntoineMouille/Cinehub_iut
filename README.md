# 🎬 CineHub

**Cours / Module :** [Nom du cours]  
**Université / Département :** [Nom de l’Université / Département]  
**Enseignant(e) :** [Nom de l’enseignant(e)]  
**Équipe / Étudiant(s) :** [Ton nom / Noms des membres]

---

## 🧭 Introduction / Contexte

Ce projet **CineHub** est développé dans le cadre du TP / projet de [Nom du module].  
Le but est de mettre en pratique les concepts vus en cours :
- architecture MVC,
- bonnes pratiques de développement web,
- gestion de base de données,
- consommation d’API externes,
- sécurité,
- tests,
- déploiement (selon les consignes).

---

## 🎯 Objectifs pédagogiques

En réalisant CineHub, tu/vous devrez démontrer la maîtrise des points suivants :

1. Concevoir une **architecture propre** (modèles, contrôleurs, vues, services).
2. Utiliser **Laravel** (routes, middlewares, Eloquent, validation, etc.).
3. Gérer l’**authentification / autorisation** (inscription, rôles, accès restreints).
4. Créer une interface utilisateur agréable (responsive, ergonomie).
5. Intégrer des **services externes** (API cinéma, images, etc.).
6. Tester ton application (tests unitaires, tests fonctionnels).
7. Documenter le projet (README, commentaires, éventuellement un rapport).
8. Si demandé : déployer l’application sur un serveur ou plateforme (Heroku, AWS, etc.).

---

## 🧰 Stack technique préconisée

| Composant | Technologie / outil | Remarques |
|-----------|----------------------|------------|
| Backend | Laravel (PHP 8.x) | Structure MVC, Eloquent ORM |
| Base de données | MySQL / MariaDB / SQLite | selon le contexte du TP |
| Frontend | Blade + CSS / Tailwind / Bootstrap | selon les préférences ou directives du cours |
| Authentification | Laravel Breeze / Jetstream ou système maison | selon les consignes |
| API cinéma | TheMovieDB, OMDB ou API imposée par le cours | selon ce que l’enseignant fournit |
| Tests | PHPUnit, Laravel test suite | tests unitaires et fonctionnels |
| (Optionnel) Déploiement | Plateforme web accessible ou serveur universitaire | si exigé dans le sujet |

---

## 📦 Structure du projet

Voici une structure suggérée (tu peux l’adapter selon les conventions du cours) :

```text
/app
  /Http
    /Controllers
    /Middleware
    /Requests
  /Models
  /Services
  /Policies
/database
  /migrations
  /seeders
/resources
  /views
  /css / js (assets front-end)
/routes
/tests
/public
.env
README.md


## 🚀 Commande pour lancer le projet

Pour avoir le css du site 
il faut lancer la commande suivante : 

```npm run dev , ensuite CTRL + X pour arrêter le processus```
```npm run build``` pour compiler le css sans rester en écoute
puis php artisan serve pour lancer le serveur laravel
