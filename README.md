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

🗂️ Structure du projet
cours/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php       # Connexion / Inscription
│   │   ├── CoursController.php      # CRUD cours
│   │   ├── EtudiantController.php   # Dashboard, quiz, certificat
│   │   └── AdminController.php      # Gestion des comptes
│   └── Models/
│       ├── User.php                 # Utilisateur (admin/enseignant/étudiant)
│       ├── Cours.php                # Cours
│       ├── Inscription.php          # Inscription d'un étudiant à un cours
│       ├── Quiz.php                 # Quiz lié à un cours
│       └── ResultatQuiz.php         # Résultat d'un étudiant à un quiz
├── database/
│   ├── migrations/                  # Tables : users, cours, inscriptions, quiz
│   └── plateforme_cours.sql         # Dump SQL complet
├── resources/views/
│   ├── auth/                        # login.blade, register.blade
│   ├── cours/                       # index, create, edit, show
│   ├── etudiant/                    # dashboard, quiz, certificat
│   ├── admin/                       # index, create, edit, show
│   └── layouts/app.blade.php        # Layout principal
└── routes/
    └── web.php                      # Toutes les routes

🔀 Routes principales
MéthodeURLRôleDescriptionGET/loginTousFormulaire de connexionGET/registerTousFormulaire d'inscriptionGET/coursAuthListe des coursGET/cours/createEnseignant/AdminFormulaire ajout coursPOST/coursEnseignant/AdminEnregistrer un coursGET/cours/{id}/editEnseignant/AdminModifier un coursDELETE/cours/{id}Enseignant/AdminSupprimer un coursGET/etudiant/dashboardÉtudiantTableau de bordPOST/etudiant/sinscrire/{id}ÉtudiantS'inscrire à un coursGET/etudiant/quiz/{id}ÉtudiantPasser un quizGET/etudiant/certificat/{id}ÉtudiantVoir le certificatGET/adminAdminGestion des comptes

👤 Rôles et comptes de test
RôleEmail exempleMot de passeAccèsAdminadmin@test.compasswordGestion comptes + coursEnseignantprof@test.compasswordCRUD ses coursÉtudiantetudiant@test.compasswordInscription, quiz, certifica
