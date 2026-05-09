🎓 Plateforme de Cours en Ligne
Application web de gestion de cours en ligne développée avec Laravel. Elle permet à trois types d'utilisateurs (Admin, Enseignant, Étudiant) de gérer et suivre des cours, passer des quiz et obtenir des certificats.

📋 Fonctionnalités
👨‍💼 Administrateur

Gérer les comptes utilisateurs (créer, consulter, modifier, supprimer)
Accès complet à tous les cours

👨‍🏫 Enseignant

Ajouter, modifier et supprimer ses cours
Consulter la liste des cours

👨‍🎓 Étudiant

Consulter les cours disponibles
S'inscrire à un cours
Passer un quiz
Obtenir un certificat en cas de réussite

🔐 Authentification

Inscription (rôle étudiant par défaut)
Connexion avec gestion des tentatives échouées
Redirection automatique selon le rôle
Vérification du statut du compte (actif / suspendu / inactif)


🛠️ Technologies utilisées
CoucheTechnologieBackendLaravel 11 (PHP)Base de donnéesMySQLFrontendBlade + Bootstrap 5AuthLaravel Auth (session)

⚙️ Installation
Prérequis

PHP >= 8.2
Composer
MySQL
Node.js (optionnel pour les assets)

Étapes
1. Cloner le projet
bashgit clone https://github.com/votre-repo/plateforme-cours.git
cd plateforme-cours
2. Installer les dépendances
bashcomposer install
3. Configurer l'environnement
bashcp .env.example .env
php artisan key:generate
4. Configurer la base de données dans le fichier .env
envDB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=plateforme_cours
DB_USERNAME=root
DB_PASSWORD=
5. Créer la base de données et importer le schéma
Option A — via les migrations :
bashphp artisan migrate
Option B — via le fichier SQL fourni :
bashmysql -u root -p plateforme_cours < database/plateforme_cours.sql
6. Lancer le serveur
bashphp artisan serve
L'application est accessible sur http://localhost:8000


