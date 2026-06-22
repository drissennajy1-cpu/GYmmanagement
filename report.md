# RAPPORT DE STAGE / PROJET DE FIN D'ÉTUDES

**Sujet : Conception et Réalisation d'une Application Web de Gestion de Salle de Sport**

---

## PAGE DE GARDE

**ROYAUME DU MAROC**  
**Établissement d'Enseignement Supérieur**  
**Filière : Développement Digital / Génie Logiciel**

### RAPPORT DE PROJET DE FIN D'ÉTUDES
*Présenté en vue de l'obtention du Diplôme de Technicien Spécialisé*

**Sujet :**  
## CONCEPTION ET RÉALISATION D'UNE APPLICATION DE GESTION DE SALLE DE SPORT (GYM MANAGEMENT SYSTEM)

**Réalisé par :**  
*ENNAJY DRISS*

**Encadré par :**  
*Professeur / Encadrant Académique*  
*Tuteur en Entreprise*

**Année Universitaire :** 2025 - 2026

---

## DÉDICACES

> *À mes chers parents,*  
> *Pour leur amour inconditionnel, leurs sacrifices et leurs prières qui m'ont éclairé le chemin de la réussite.*  
> *À mes enseignants,*  
> *Pour leur dévouement, leur patience et la transmission de leur savoir.*  
> *À tous mes amis,*  
> *En souvenir de nos moments partagés et de notre entraide.*  
> *Je dédie ce modeste travail.*

---

## REMERCIEMENTS

Je tiens à exprimer ma profonde gratitude et mes sincères remerciements à mon encadrant pédagogique pour son encadrement précieux, ses conseils avisés et sa disponibilité tout au long de la réalisation de ce projet.

Mes remerciements s'adressent également à l'ensemble du corps professoral de mon établissement pour la qualité de la formation dispensée.

Je voudrais aussi remercier le personnel de l'entreprise d'accueil qui m'a offert un environnement propice à l'apprentissage et à la mise en pratique de mes compétences techniques.

Enfin, je remercie chaleureusement les membres du jury qui ont accepté de juger ce travail et d'apporter leurs remarques constructives pour son amélioration.

---

## TABLE DES MATIÈRES

1. **Introduction Générale**
2. **Chapitre 1 : Contexte Général du Projet**
   - 1.1 Présentation du Projet
   - 1.2 Problématique
   - 1.3 Solution Proposée
   - 1.4 Besoins Fonctionnels
   - 1.5 Besoins Non-Fonctionnels
   - 1.6 Planification du Projet
3. **Chapitre 2 : Analyse et Conception**
   - 2.1 Identification des Acteurs
   - 2.2 Diagramme de Cas d'Utilisation
   - 2.3 Diagramme de Classes
   - 2.4 Conception de la Base de Données (MPD)
   - 2.5 Diagramme de Séquence (Authentification)
4. **Chapitre 3 : Réalisation et Implémentation**
   - 3.1 Technologies Utilisées
   - 3.2 Architecture Backend (Laravel & Sanctum)
   - 3.3 Architecture Frontend (React SPA)
   - 3.4 Base de Données MySQL
   - 3.5 Description Détaillée des Interfaces
     - 3.5.1 Page d'Authentification (Connexion)
     - 3.5.2 Barre Latérale de Navigation (Sidebar)
     - 3.5.3 Tableau de Bord Administrateur (Dashboard & Stats)
     - 3.5.4 Gestion des Membres (Members Management)
     - 3.5.5 Gestion des Coachs (Coaches Management)
     - 3.5.6 Paiements et Facturation (Payments & Billing)
     - 3.5.7 Scanner de Contrôle d'Accès (QR Entry Scanner)
     - 3.5.8 Tarification et Offres (Pricing & Offers)
5. **Conclusion Générale et Perspectives**
6. **Bibliographie / Webographie**

---

## INTRODUCTION GÉNÉRALE

Le secteur de la santé, du fitness et du bien-être connaît depuis quelques années un essor considérable. De plus en plus de personnes s'inscrivent dans des salles de sport pour maintenir une activité physique régulière. Face à cet afflux constant d'adhérents, la gestion traditionnelle basée sur des registres papier ou des tableurs Excel montre rapidement ses limites. Les pertes de fiches d'abonnements, les erreurs de facturation, les accès non contrôlés et le manque de suivi des performances physiques constituent des obstacles majeurs à la rentabilité et à l'efficacité de ces structures.

Pour pallier ces dysfonctionnements, la transition vers le numérique s'avère indispensable. C'est dans cette perspective que s'inscrit le développement du **Gym Management System**, une plateforme web complète conçue pour centraliser et automatiser l'ensemble des activités administratives et opérationnelles d'un club de fitness.

Ce projet vise à fournir des outils d'administration performants pour la gestion des abonnements, des paiements, des cours collectifs et du contrôle d'accès numérique, tout en offrant aux entraîneurs et aux membres des espaces de suivi adaptés.

---

## CHAPITRE 1 : CONTEXTE GÉNÉRAL DU PROJET

### 1.1 Présentation du Projet
Le projet consiste en la conception et le développement d'une application web dynamique de gestion de salle de sport. Il organise et simplifie les flux de travail quotidiens en interconnectant les trois types d'utilisateurs clés : l'administrateur, le coach et le membre adhérent.

L'application porte le nom **Antigravity Gym** et adopte une architecture moderne découplée, composée d'une API RESTful construite avec le framework PHP **Laravel** et d'une application cliente monopage (SPA) développée en **React.js**. Les données sont stockées dans une base de données relationnelle **MySQL**, garantissant robustesse, performances et intégrité référentielle. Cette séparation des responsabilités assure une maintenance aisée, une évolutivité accrue et une expérience utilisateur fluide.

### 1.2 Problématique
La gestion d'une salle de sport est confrontée à plusieurs défis organisationnels :
- **Suivi des cotisations** : L'identification manuelle des membres ayant des retards de paiement ou des abonnements arrivés à échéance est fastidieuse et source d'erreurs financières.
- **Sécurité et Contrôle d'Accès** : L'accès à la salle doit être restreint aux seuls membres à jour de leurs paiements, ce qui nécessite un système automatisé de pointage.
- **Suivi de la condition physique** : Les coachs ont besoin d'un outil pour enregistrer et suivre l'évolution des mesures corporelles (poids, masse grasse) des adhérents qui leur sont confiés.
- **Gestion des cours de groupe** : La surréservation de cours collectifs crée des frustrations chez les membres.
- **Gestion financière** : L'absence d'un journal de paiements centralisé rend la comptabilité opaque et sujette à des omissions.

### 1.3 Solution Proposée
Pour répondre à cette problématique, nous avons développé une application web moderne reposant sur une architecture découplée (API Laravel + application cliente React + base de données MySQL) intégrant :
- Un système de **contrôle d'accès par scan** simulant la vérification instantanée de la validité de l'abonnement d'un membre à l'entrée de la salle.
- Un module financier complet d'enregistrement des paiements avec indicateurs visuels en temps réel et journal de transactions.
- Un catalogue de plans tarifaires paramétrables avec gestion des offres promotionnelles saisonnières.
- Des espaces personnels adaptés aux coachs (gestion des cours et des fiches de progrès) et aux membres (réservations, consultation de l'historique d'accès).

### 1.4 Besoins Fonctionnels
L'application s'articule autour de trois modules de fonctionnalités selon le rôle de l'utilisateur :

#### A. Rôle Administrateur
- **Tableau de bord analytique** : Synthèse visuelle des indicateurs clés de performance (KPI) de la salle avec graphiques et tableau des inscriptions récentes.
- **Gestion des membres** : Inscription, modification de profil, association à un entraîneur et attribution d'un code unique de badge.
- **Gestion des coachs** : Enregistrement, suivi des spécialités, salaires et statuts d'activité.
- **Gestion des formules (Plans)** : Création de plans d'abonnements avec tarifs, durées paramétrables et promotions temporaires.
- **Gestion des paiements** : Enregistrement des transactions financières, choix du mode de paiement (espèces, carte, virement) et suivi des statuts.
- **Contrôle d'accès** : Scan simulé des codes de membres avec retour immédiat sur la légitimité de l'accès (Vert = Accepté, Rouge = Refusé).

#### B. Rôle Coach
- **Suivi physique** : Enregistrement régulier du poids, du taux de graisse et de notes de progrès pour chaque membre affecté.
- **Planification des cours** : Création de cours, gestion de la capacité des participants (créneaux horaires et jours de la semaine).
- **Feuille de présence** : Émargement des membres inscrits à un cours donné.

#### C. Rôle Membre
- **Tableau de bord personnel** : Statut de l'abonnement, date d'expiration et nom du coach assigné.
- **Réservations de cours** : Inscription aux séances de fitness proposées dans la limite des places disponibles et annulation si nécessaire.
- **Facturation & Présences** : Consultation de ses reçus de paiement et historique de ses scans d'entrée à la salle de sport.

### 1.5 Besoins Non-Fonctionnels
- **Sécurité** : Hachage sécurisé des mots de passe (Bcrypt), authentification par tokens API via Laravel Sanctum et filtrage strict des routes par middlewares selon les rôles.
- **Performances** : Utilisation de MySQL avec indexation des tables et requêtes optimisées par l'ORM Eloquent pour assurer des temps de réponse rapides.
- **Ergonomie** : Interface web réactive (Responsive Design), esthétique soignée avec un thème sombre élégant réalisé en CSS pur, transitions fluides et utilisation de composants visuels explicites.
- **Maintenabilité** : Code structuré suivant le pattern MVC de Laravel et l'architecture par composants de React, avec une documentation claire.

### 1.6 Planification du Projet
Le projet s'est déroulé sur 8 semaines selon la planification suivante :

| Étape | Description | Durée |
| :--- | :--- | :--- |
| **1. Analyse** | Cahier des charges, identification des acteurs et besoins. | Semaines 1-2 |
| **2. Conception** | Modélisation UML et conception de la base de données MySQL. | Semaine 3 |
| **3. Backend** | Création des migrations MySQL, implémentation des API REST et de l'authentification Sanctum. | Semaines 4-5 |
| **4. Frontend** | Intégration des composants React, stylisation CSS et liaison API. | Semaines 6-7 |
| **5. Validation** | Phase de tests, déploiement local et rédaction du rapport. | Semaine 8 |

---

## CHAPITRE 2 : ANALYSE ET CONCEPTION

### 2.1 Identification des Acteurs
- **Administrateur** : Gère l'administration générale, les membres, les coachs, les contrats tarifaires et les finances de la salle.
- **Coach** : Encadre les adhérents, gère les séances collectives et renseigne les données anthropométriques de suivi.
- **Membre** : Utilise les infrastructures de la salle, effectue ses réservations de cours et suit son évolution physique.

### 2.2 Diagramme de Cas d'Utilisation
Ce diagramme représente les cas d'utilisation pour chaque acteur du système :

```mermaid
graph LR
    subgraph "Gym Management System"
        UC1["S'authentifier"]
        UC2["Gérer les membres CRUD"]
        UC3["Gérer les coachs CRUD"]
        UC4["Enregistrer les paiements"]
        UC5["Gérer les plans tarifaires"]
        UC6["Vérifier accès par Scan"]
        UC7["Enregistrer mesures corporelles"]
        UC8["Gérer les cours collectifs"]
        UC9["Réserver un cours"]
        UC10["Modifier son profil"]
        UC11["Consulter le Dashboard"]
    end

    Admin["Administrateur"] --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6
    Admin --> UC11

    Coach["Coach"] --> UC1
    Coach --> UC7
    Coach --> UC8

    Member["Membre"] --> UC1
    Member --> UC9
    Member --> UC10
```

### 2.3 Diagramme de Classes
Le diagramme suivant présente les classes d'entités logiques de notre application et leurs relations :

```mermaid
classDiagram
    class User {
        +int id
        +string name
        +string email
        +string role
        +string password
        +timestamps
    }
    class Coach {
        +int id
        +int user_id
        +string specialty
        +double salary
        +date hire_date
        +string phone
        +string status
    }
    class Member {
        +int id
        +int user_id
        +int coach_id
        +string full_name
        +string phone
        +string email
        +string id_code
    }
    class Subscription {
        +int id
        +int member_id
        +string plan_name
        +double plan_price
        +date start_date
        +date end_date
        +bool is_paid
    }
    class Payment {
        +int id
        +int member_id
        +string plan_name
        +double amount
        +string payment_method
        +date payment_date
        +string status
    }
    class Plan {
        +int id
        +string name
        +string description
        +double price
        +int duration_days
        +double promo_price
        +date promo_start
        +date promo_end
    }
    class GymClass {
        +int id
        +int coach_id
        +string name
        +string time
        +int slots
        +string days
    }
    class ClassBooking {
        +int id
        +int member_id
        +int gym_class_id
        +string status
    }
    class MemberProgress {
        +int id
        +int member_id
        +int coach_id
        +double weight
        +double body_fat
        +string notes
        +date recorded_at
    }
    class AccessLog {
        +int id
        +int member_id
        +string status
        +string reason
        +timestamp scanned_at
    }

    User "1" -- "0..1" Coach : a_pour_profil
    User "1" -- "0..1" Member : a_pour_profil
    Coach "1" -- "*" Member : supervise
    Member "1" -- "1" Subscription : possede
    Member "1" -- "*" Payment : effectue
    Subscription "1" -- "1" Plan : base_sur
    Coach "1" -- "*" GymClass : dispense
    Member "*" -- "*" GymClass : reserve_via_ClassBooking
    Member "1" -- "*" MemberProgress : suit_historique
    Member "1" -- "*" AccessLog : enregistre_scan
```

### 2.4 Conception de la Base de Données
La base de données MySQL du projet est constituée des tables suivantes, créées via le système de migrations de Laravel :

- **`users`** : Contient les informations de connexion — `id`, `name`, `email`, `role` (admin/coach/member), `password` (haché via Bcrypt), `created_at`, `updated_at`.
- **`coaches`** : Stocke la spécialité, le salaire, le téléphone, la date d'embauche et le statut d'activité de chaque coach. Clé étrangère `user_id` référençant `users`.
- **`members`** : Profil des membres adhérents avec nom complet, téléphone, email et code d'identification unique (`id_code`). Clés étrangères `user_id` → `users` et `coach_id` → `coaches`.
- **`subscriptions`** : Enregistre le contrat d'abonnement actif de chaque membre — nom du plan, prix, dates de début/fin et état de paiement. Clé étrangère `member_id` → `members`.
- **`payments`** : Historique financier complet. Contient l'état du paiement (`completed`, `pending`, `refunded`), la méthode choisie (`cash`, `card`, `transfer`) et le montant. Clé étrangère `member_id` → `members`.
- **`plans`** : Catalogue des formules d'abonnement paramétrables avec prix standard, prix promotionnel optionnel et dates de validité de l'offre.
- **`gym_classes`** : Cours collectifs mis en place par les coachs — nom du cours, horaire, nombre de places et jours de la semaine. Clé étrangère `coach_id` → `coaches`.
- **`class_bookings`** : Table pivot gérant l'association entre les membres et les cours collectifs avec l'état de présence (`booked`, `attended`, `absent`).
- **`member_progress`** : Données de suivi physique — poids, taux de graisse corporelle, notes et date de mesure. Clés étrangères `member_id` et `coach_id`.
- **`access_logs`** : Historique des pointages via scan avec statut (`approved`, `rejected`), motif de refus et horodatage.

### 2.5 Diagramme de Séquence de l'Authentification
Ce diagramme détaille le mécanisme d'authentification par jeton Sanctum depuis la saisie des identifiants jusqu'à la redirection vers le tableau de bord :

```mermaid
sequenceDiagram
    actor Utilisateur
    participant React as Application React
    participant Laravel as API Laravel
    participant MySQL as Base MySQL

    Utilisateur ->> React: Saisit email et mot de passe
    React ->> Laravel: POST /api/auth/login
    Laravel ->> MySQL: SELECT * FROM users WHERE email = ?
    MySQL -->> Laravel: Retourne utilisateur + hash du mot de passe
    alt Identifiants corrects
        Laravel ->> Laravel: Vérifie le hash Bcrypt
        Laravel ->> Laravel: Génère un jeton Sanctum
        Laravel -->> React: HTTP 200 - token + rôle + infos utilisateur
        React ->> React: Sauvegarde token dans localStorage
        React -->> Utilisateur: Redirection vers le Dashboard du rôle
    else Identifiants incorrects
        Laravel -->> React: HTTP 401 - Message erreur
        React -->> Utilisateur: Affiche alerte erreur
    end
```

---

## CHAPITRE 3 : RÉALISATION ET IMPLÉMENTATION

### 3.1 Technologies Utilisées

Le choix des technologies a été guidé par la modernité, la robustesse et l'adéquation avec les besoins du projet :

| Technologie | Rôle | Justification |
| :--- | :--- | :--- |
| **Laravel** | Backend / API REST | Framework PHP suivant le pattern MVC, offrant un ORM puissant (Eloquent), un système de migrations pour MySQL, et une authentification intégrée via Sanctum. |
| **React** | Frontend / SPA | Bibliothèque JavaScript orientée composants réutilisables, permettant de créer une interface monopage (SPA) rapide, interactive et dynamique. |
| **MySQL** | Base de données | Système de gestion de base de données relationnelle (SGBDR) robuste et performant, assurant l'intégrité référentielle, les transactions ACID et une excellente gestion des requêtes complexes. |
| **CSS** | Stylisation | Feuilles de style en cascade (CSS pur / Vanilla CSS) utilisées pour concevoir le thème sombre élégant de l'application, les mises en page réactives (responsive design), les animations et les effets visuels (glassmorphism, gradients). |
| **Laravel Sanctum** | Authentification | Système d'authentification par tokens API stateless, léger et sécurisé, conçu spécifiquement pour les applications SPA et les API. |
| **Vite.js** | Build Tool | Serveur de développement ultra-rapide avec remplacement de modules à chaud (HMR) pour une expérience de développement fluide. |
| **Axios** | Client HTTP | Bibliothèque JavaScript pour les requêtes HTTP asynchrones entre le frontend React et l'API Laravel, avec gestion automatique des headers d'authentification. |
| **React Router** | Navigation | Bibliothèque de routage côté client permettant la navigation entre les pages de la SPA sans rechargement du navigateur. |

### 3.2 Architecture Backend (Laravel & Sanctum)

Le backend est construit avec le framework **Laravel**, qui suit rigoureusement le pattern d'architecture **MVC** (Modèle-Vue-Contrôleur) :

- **Modèles (Models)** : Chaque table MySQL est représentée par un modèle Eloquent (ex : `User`, `Member`, `Coach`, `Payment`, `Plan`). Les modèles définissent les relations entre les entités (hasOne, hasMany, belongsTo) et les règles de validation.
- **Contrôleurs (Controllers)** : Chaque module fonctionnel dispose d'un contrôleur dédié (ex : `MemberController`, `CoachController`, `PaymentController`, `PlanController`, `ScanController`) qui gère la logique métier et retourne des réponses JSON.
- **Routes API** : Les routes sont organisées dans le fichier `routes/api.php` et groupées par rôle via des middlewares :

```php
// Routes publiques d'authentification
Route::post('/auth/login', [AuthController::class, 'login']);

// Routes protégées par Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Routes Administrateur uniquement
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/stats', [AdminController::class, 'stats']);
        Route::apiResource('/members', MemberController::class);
        Route::apiResource('/coaches', CoachController::class);
        Route::apiResource('/payments', PaymentController::class);
        Route::apiResource('/plans', PlanController::class);
        Route::post('/scan', [ScanController::class, 'scan']);
    });
    // Routes Coach uniquement
    Route::middleware('role:coach')->prefix('coach')->group(function () { ... });
    // Routes Membre uniquement
    Route::middleware('role:member')->prefix('member')->group(function () { ... });
});
```

L'authentification s'appuie sur **Laravel Sanctum**. À la connexion, un token Bearer unique est généré et stocké par le client React. Ce jeton est ensuite envoyé dans les headers HTTP de chaque requête API suivante :
`Authorization: Bearer <token>`

### 3.3 Architecture Frontend (React SPA)

Le frontend est construit comme une **Single Page Application (SPA)** utilisant React et les technologies suivantes :

- **React Router** : Gère la navigation côté client entre les différentes pages (Dashboard, Members, Coaches, etc.) sans rechargement complet du navigateur.
- **AuthContext** : Un Context Provider global centralise l'état d'authentification — le token stocké dans `localStorage`, les informations de l'utilisateur connecté (nom, rôle, email) et les fonctions de connexion/déconnexion.
- **ProtectedRoute** : Composant wrapper qui vérifie automatiquement la validité du token et le rôle de l'utilisateur avant de permettre l'accès à une page.
- **Axios Interceptors** : Le client HTTP Axios est configuré avec un intercepteur qui ajoute automatiquement le header `Authorization: Bearer <token>` à chaque requête sortante.

La stylisation de l'ensemble de l'interface est réalisée en **CSS pur (Vanilla CSS)**, sans recours à des frameworks CSS externes. Les feuilles de style définissent un thème sombre cohérent avec des variables CSS pour les couleurs, les espacements et les transitions, assurant un design uniforme sur toutes les pages.

### 3.4 Base de Données MySQL

La base de données est gérée par **MySQL**, un système de gestion de base de données relationnelle (SGBDR) reconnu pour sa fiabilité et ses performances. Les tables sont créées et versionnées via le système de **migrations Laravel**, qui permet de définir le schéma de la base de données en PHP et de le déployer de manière reproductible :

```php
// Exemple de migration pour la table 'members'
Schema::create('members', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('coach_id')->nullable()->constrained()->onDelete('set null');
    $table->string('full_name');
    $table->string('phone');
    $table->string('email')->unique();
    $table->string('id_code')->unique();
    $table->timestamps();
});
```

La connexion à MySQL est configurée dans le fichier `.env` de Laravel avec les paramètres du serveur de base de données :

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gym_management
DB_USERNAME=root
DB_PASSWORD=****
```

---

### 3.5 Description Détaillée des Interfaces

L'application offre des interfaces spécifiques, modernes et intuitives pour chaque module fonctionnel du panneau d'administration. Chaque page est décrite ci-dessous avec une capture d'écran accompagnée d'une analyse exhaustive de tous ses composants visuels.

---

#### 3.5.1 Page d'Authentification (Connexion)

![Page de Connexion - Antigravity Gym](C:/Users/idris/.gemini/antigravity-ide/brain/4329835f-9482-4469-8d37-f5251bce6d34/sc_login.png)

**Figure 1 :** *Interface de connexion de l'application Antigravity Gym*

**Objectif de la page :**
Cette page constitue le point d'entrée unique et sécurisé de l'application. Elle permet à l'ensemble des utilisateurs — administrateurs, coachs et membres — de s'authentifier et d'accéder à leurs espaces respectifs en fonction de leur rôle stocké dans la base de données MySQL.

**Analyse détaillée de chaque composant :**

- **En-tête du formulaire** : Le titre « ANTIGRAVITY GYM » est affiché en haut du formulaire avec un dégradé de couleurs rose-violet, suivi du sous-titre « Decoupled Management Hub » qui rappelle l'architecture découplée (Laravel API + React SPA) de l'application.

- **Champ « Email Address »** : Champ de saisie textuel précédé d'une icône d'enveloppe (✉). L'utilisateur y entre son adresse e-mail enregistrée dans la table `users` de MySQL. Un placeholder grisé « admin@gym.com » guide l'utilisateur sur le format attendu.

- **Champ « Password »** : Champ de saisie de type mot de passe précédé d'une icône de cadenas (🔒). Les caractères saisis sont masqués par des points noirs pour la sécurité. Un bouton icône en forme d'œil barré (👁‍🗨) situé à droite du champ permet de basculer entre l'affichage masqué et l'affichage en clair du mot de passe.

- **Bouton « Sign In »** : Bouton rectangulaire au design dégradé violet-rose qui occupe toute la largeur du formulaire. Au clic, il déclenche l'envoi des identifiants à l'endpoint API `POST /api/auth/login`. Pendant le chargement, le bouton affiche un indicateur de progression (spinner) pour informer l'utilisateur que la requête est en cours de traitement.

- **Fond et design** : L'arrière-plan de la page utilise un fond sombre bleu marine (#0a0a1a). Le formulaire est centré verticalement et horizontalement dans la page et utilise un effet de **glassmorphism** (fond semi-transparent avec flou d'arrière-plan) créé entièrement en CSS, ce qui lui confère un aspect moderne et premium.

**Fonctionnement technique :**
Lorsque l'utilisateur clique sur « Sign In », le composant React `LoginPage` exécute une requête Axios POST vers l'API Laravel. Le serveur reçoit les identifiants, recherche l'utilisateur dans la table `users` de MySQL par son email, vérifie la correspondance du mot de passe avec le hash Bcrypt stocké, puis génère un jeton Sanctum en cas de succès. Ce token est renvoyé au client avec le rôle de l'utilisateur. Le frontend sauvegarde le token dans `localStorage` et redirige automatiquement vers le tableau de bord correspondant au rôle : `/admin/dashboard` pour les administrateurs, `/coach/dashboard` pour les coachs, et `/member/dashboard` pour les membres.

**Gestion des erreurs :**
Si les identifiants sont incorrects, l'API retourne un statut HTTP 401. Le frontend affiche alors un message d'erreur visuel sous le formulaire, informant l'utilisateur que l'email ou le mot de passe est incorrect, sans révéler lequel des deux est erroné (pour des raisons de sécurité).

---

#### 3.5.2 Barre Latérale de Navigation (Sidebar)

*La barre latérale est visible sur toutes les captures d'écran des pages d'administration.*

**Objectif du composant :**
La barre latérale (sidebar) est le composant de navigation principal de l'interface d'administration. Elle est affichée en permanence sur le côté gauche de l'écran et permet à l'administrateur de naviguer entre les différents modules de l'application.

**Analyse détaillée de chaque élément :**

- **Logo « AG ANTIGRAVITY »** : Situé en haut de la sidebar, le logo est composé d'un badge circulaire violet « AG » suivi du nom « ANTIGRAVITY » en blanc. Il identifie clairement l'application et peut servir de lien vers la page d'accueil.

- **Badge « ADMINISTRATOR »** : Juste sous le logo, un badge encadré en violet affiche le rôle de l'utilisateur connecté (« ADMINISTRATOR »). Ce badge change dynamiquement selon le rôle (Coach, Member) et permet à l'utilisateur de confirmer visuellement son niveau d'accès.

- **Section « Analytics »** :
  - **Dashboard & Stats** : Lien menant au tableau de bord principal avec les indicateurs KPI et les graphiques. Icône de graphique circulaire.

- **Section « Management »** :
  - **Members** : Lien vers la page de gestion du répertoire des membres adhérents. Icône de personne.
  - **Coaches** : Lien vers la page de gestion du personnel d'encadrement sportif. Icône de groupe.

- **Section « Finance »** :
  - **Payments & Billing** : Lien vers le module de gestion financière et le journal des paiements. Icône de dollar.
  - **Pricing & Offers** : Lien vers le catalogue de plans tarifaires et les promotions. Icône de grille de prix.

- **Section « Access Control »** :
  - **QR Entry Scanner** : Lien vers le simulateur de scan de contrôle d'accès à l'entrée de la salle. Icône de scanner.

- **Indicateur de page active** : La page actuellement consultée est mise en surbrillance dans la sidebar avec un fond violet vif et un texte blanc, distinguant clairement la page active des autres liens de navigation grisés.

- **Bouton de réduction (hamburger)** : En haut de la zone de contenu, une icône de menu hamburger (≡) permet de réduire/étendre la sidebar pour gagner de l'espace d'affichage sur les écrans de petite taille.

- **Profil utilisateur** : En haut à droite de la barre supérieure, le nom de l'utilisateur connecté (« Admin User ») est affiché avec un avatar circulaire contenant l'initiale « A » et le badge « ADMINISTRATOR » en violet.

---

#### 3.5.3 Tableau de Bord Administrateur (Dashboard & Stats)

![Tableau de Bord Administrateur](C:/Users/idris/.gemini/antigravity-ide/brain/4329835f-9482-4469-8d37-f5251bce6d34/sc_dashboard.png)

**Figure 2 :** *Tableau de bord principal de l'administrateur avec indicateurs KPI, graphique et tableau des inscriptions récentes*

**Objectif de la page :**
Le Dashboard est la page d'accueil de l'administrateur après connexion. Il offre une vue d'ensemble synthétique et en temps réel de l'ensemble des indicateurs clés de performance (KPI) de la salle de sport, permettant une prise de décision rapide et éclairée sans avoir à naviguer dans les autres modules.

**Analyse détaillée de chaque composant :**

**A. En-tête de la page :**
- **Titre « Admin Dashboard »** : Titre principal de la page en grande taille et en blanc gras.
- **Sous-titre « Real-time gym performance metrics and analytics »** : Description en gris clair précisant la fonction de la page — des métriques de performance en temps réel.

**B. Première rangée de cartes statistiques (3 cartes) :**

1. **Carte « ACTIVE SUBSCRIPTIONS » (Abonnements actifs)** :
   - *Icône* : Coche verte dans un cercle vert (✓) symbolisant la validité.
   - *Valeur* : « 3 » — Nombre de membres ayant un abonnement actuellement en cours de validité et payé.
   - *Signification* : Permet à l'administrateur de connaître instantanément combien de membres sont actuellement « actifs » et autorisés à accéder à la salle.

2. **Carte « TOTAL MEMBERS » (Total des membres)** :
   - *Icône* : Silhouette de personne orange dans un cercle orange.
   - *Valeur* : « 3 » — Nombre total de membres enregistrés dans la base de données MySQL, quel que soit leur statut d'abonnement.
   - *Signification* : Donne la taille globale de la base d'adhérents de la salle, utile pour les rapports de croissance.

3. **Carte « TOTAL COACHES » (Total des coachs)** :
   - *Icône* : Groupe de personnes bleu dans un cercle bleu.
   - *Valeur* : « 1 » — Nombre total d'entraîneurs enregistrés dans le système.
   - *Signification* : Permet de suivre l'effectif du personnel d'encadrement sportif.

**C. Deuxième rangée de cartes statistiques (3 cartes) :**

4. **Carte « MONTHLY REVENUE » (Revenu mensuel)** :
   - *Icône* : Signe dollar ($) vert dans un cercle vert.
   - *Valeur* : « 0 DH » — Montant total des paiements encaissés durant le mois calendaire en cours, exprimé en Dirhams marocains (DH).
   - *Signification* : Indicateur financier clé permettant de suivre les rentrées d'argent mensuelles. Le calcul est effectué par une requête SQL agrégée (`SUM(amount) WHERE MONTH(payment_date) = mois_courant`) sur la table `payments` de MySQL.

5. **Carte « PENDING PAYMENTS » (Paiements en attente)** :
   - *Icône* : Cloche d'alerte rouge dans un cercle rouge (🔔) symbolisant une attention requise.
   - *Valeur* : « 0 » — Nombre de transactions ayant un statut `pending` dans la table `payments`.
   - *Signification* : Alerte l'administrateur sur les paiements non finalisés nécessitant un suivi ou une relance. Un chiffre élevé indique un problème de recouvrement.

6. **Carte « TODAY'S ENTRIES » (Entrées du jour)** :
   - *Icône* : Flèche ascendante dorée dans un cercle doré (↗) symbolisant l'activité.
   - *Valeur* : « 0 » — Nombre de scans d'accès validés (statut `approved`) pour la journée en cours, comptés dans la table `access_logs`.
   - *Signification* : Mesure l'affluence quotidienne de la salle. Utile pour analyser les heures de pointe et adapter les horaires du personnel.

**D. Graphique « Monthly Registrations » (Inscriptions mensuelles) :**
- *Type* : Graphique à barres (bar chart) situé dans la partie inférieure gauche de la page.
- *Axe X* : Les mois (ex : « 2026-06 » pour juin 2026).
- *Axe Y* : Le nombre de nouvelles inscriptions.
- *Fonctionnement* : Le graphique affiche le nombre de nouveaux membres inscrits chaque mois sur les derniers mois. Les données sont récupérées via une requête API qui groupe les enregistrements de la table `members` par mois de création (`GROUP BY MONTH(created_at)`).
- *Utilité* : Permet d'identifier les tendances saisonnières d'inscription (pic en janvier pour les résolutions du Nouvel An, baisse en été, etc.) et d'adapter les stratégies commerciales en conséquence.

**E. Tableau « Recently Joined Members » (Membres récemment inscrits) :**
- *Emplacement* : Partie inférieure droite de la page.
- *Colonnes du tableau* :
  - **MEMBER** : Nom complet du membre (ex : « aymen », « Alex Rivera », « Member User »).
  - **PHONE** : Numéro de téléphone (ex : « 001211 », « +212 633-333333 »).
  - **ID CODE** : Code d'identification unique du membre affiché en violet cliquable (ex : « 333 », « GYM-8888-BB », « GYM-7777-AA »). Ce code est utilisé pour le scan d'entrée.
  - **STATUS** : Badge de statut coloré — « Active » en vert indique un abonnement valide et payé.
- *Pagination* : Le tableau dispose d'une pagination en bas (« 1 / 1 ») avec des boutons précédent/suivant (< >) pour naviguer entre les pages de résultats.
- *Utilité* : Offre un aperçu rapide des dernières inscriptions sans avoir à se rendre sur la page Members complète.

**Ce que l'administrateur peut faire sur cette page :**
- Consulter instantanément la santé financière et opérationnelle de la salle.
- Détecter les anomalies (paiements en attente, faible affluence) nécessitant une action.
- Analyser les tendances d'inscription mensuelles pour ajuster les campagnes marketing.
- Vérifier les derniers membres inscrits et leur statut d'abonnement.

---

#### 3.5.4 Gestion des Membres (Members Management)

![Gestion des Membres](C:/Users/idris/.gemini/antigravity-ide/brain/4329835f-9482-4469-8d37-f5251bce6d34/sc_members.png)

**Figure 3 :** *Interface de gestion du répertoire des membres (Member Directory)*

**Objectif de la page :**
Cette page centralise l'ensemble des informations relatives aux adhérents de la salle de sport. Elle constitue le cœur du module de gestion des membres et permet à l'administrateur de visualiser, rechercher, ajouter et administrer l'intégralité du répertoire des adhérents enregistrés dans la base MySQL.

**Analyse détaillée de chaque composant :**

**A. En-tête de la page :**
- **Titre « Member Directory »** : Titre principal en blanc gras.
- **Sous-titre « List, search, and register members »** : Description en gris clair résumant les trois actions principales disponibles sur cette page.
- **Bouton « Add New Member »** (en haut à droite) : Bouton violet avec une icône de personne (+). Au clic, il ouvre un formulaire modal permettant de saisir les informations d'un nouveau membre : nom complet, téléphone, e-mail, coach assigné et plan d'abonnement. Le système génère automatiquement un code d'identification unique (ID Code) au format `GYM-XXXX-XX`. Ce bouton crée simultanément un enregistrement dans la table `members` et un compte utilisateur associé dans la table `users` de MySQL.

**B. Barre de recherche :**
- *Champ de saisie* : « Search by name, phone, email, code... » — Un champ textuel précédé d'une icône de loupe (🔍) permet la recherche instantanée et multicritère. L'administrateur peut rechercher un membre par son nom, son numéro de téléphone, son adresse e-mail ou son code d'identification.
- *Comportement* : La recherche est effectuée en temps réel côté client (filtrage JavaScript) dès la frappe de chaque caractère, offrant des résultats immédiats sans requête serveur supplémentaire.

**C. Tableau de données (Member Directory Table) :**
Chaque ligne du tableau représente un membre et contient les colonnes suivantes :

1. **FULL NAME** : Nom complet du membre en blanc gras (ex : « aymen », « Alex Rivera », « Member User »). Identifie clairement chaque adhérent.

2. **PHONE** : Numéro de téléphone du membre (ex : « 001211 », « +212 633-333333 »). Utile pour contacter le membre en cas de besoin.

3. **EMAIL** : Adresse e-mail du membre (ex : « aymen@gym.com », « alex@rivera.com »). Utilisée comme identifiant de connexion et pour les communications.

4. **ID CODE** : Code d'identification unique affiché en violet cliquable (ex : « 333 », « GYM-8888-BB », « GYM-7777-AA »). Ce code est généré automatiquement à l'inscription et sert de badge virtuel pour le scan d'entrée. Sa couleur violette indique qu'il s'agit d'un lien interactif.

5. **PLAN DETAILS** : Informations sur le plan d'abonnement souscrit par le membre :
   - Nom du plan (ex : « Tag 0 », « Monthly Standard », « VIP Annual Premium »)
   - Prix entre parenthèses (ex : « (5555 DH) », « (300 DH) », « (2380 DH) »)

6. **END DATE** : Date de fin de validité de l'abonnement au format ISO (ex : « 2026-07-07T00:00:00.000000Z »). Permet de savoir quand l'abonnement du membre expire.

7. **REMAINING TIME** : Nombre de jours restants avant l'expiration de l'abonnement, affiché avec un code couleur :
   - **Vert** (ex : « 28 days left », « 332 days left ») : L'abonnement est confortablement dans sa période de validité.
   - **Jaune/Orange** : L'abonnement arrive à échéance prochainement et nécessite un renouvellement.
   - **Rouge** : L'abonnement est expiré.

8. **PAYMENT STATUS** : Badge de statut du paiement :
   - « **Active - Paid** » en vert : Le membre a payé son abonnement et celui-ci est en cours de validité.
   - « **Expired** » en rouge : L'abonnement est arrivé à échéance.
   - « **Pending** » en orange : Le paiement n'a pas encore été enregistré.

9. **ACTIONS** : Bouton « **Manage Data** » (icône de calendrier + texte) pour chaque membre. Ce bouton ouvre la fiche détaillée du membre permettant de modifier ses informations personnelles, de changer son plan d'abonnement, de lui assigner un coach différent ou de supprimer son compte.

**D. Pagination :**
- En bas à droite du tableau, un système de pagination permet de naviguer entre les pages de résultats (« 1 » avec boutons < >). La pagination est essentielle pour gérer efficacement un grand nombre de membres sans surcharger l'interface.

**Ce que l'administrateur peut faire sur cette page :**
- **Ajouter un nouveau membre** via le bouton « Add New Member ».
- **Rechercher** instantanément un membre par nom, téléphone, e-mail ou code.
- **Visualiser** le statut de tous les abonnements d'un seul coup d'œil.
- **Identifier** les abonnements arrivant à échéance grâce à l'indicateur « Remaining Time ».
- **Modifier** les informations de chaque membre via « Manage Data ».
- **Suivre** l'état des paiements pour chaque adhérent.

---

#### 3.5.5 Gestion des Coachs (Coaches Management)

![Gestion des Coachs](C:/Users/idris/.gemini/antigravity-ide/brain/4329835f-9482-4469-8d37-f5251bce6d34/sc_coaches.png)

**Figure 4 :** *Interface de gestion du répertoire des coachs (Coach Directory)*

**Objectif de la page :**
Cette page permet à l'administrateur de gérer l'ensemble du personnel d'encadrement sportif de la salle. Elle offre une vue complète sur les entraîneurs enregistrés, leurs spécialités, leur rémunération, leur ancienneté et leur statut d'activité.

**Analyse détaillée de chaque composant :**

**A. En-tête de la page :**
- **Titre « Coaches Management »** : Titre principal en blanc gras.
- **Sous-titre « Register, pay, and audit staff directories »** : Description résumant les fonctions de gestion du personnel — enregistrement, rémunération et audit.
- **Bouton « + Add New Coach »** (en haut à droite) : Bouton violet avec un signe plus (+). Au clic, il ouvre un formulaire modal de création d'un nouveau coach incluant les champs : nom, e-mail, mot de passe, spécialité, téléphone, salaire et date d'embauche. La soumission du formulaire crée simultanément :
  1. Un enregistrement dans la table `users` de MySQL avec le rôle `coach`.
  2. Un enregistrement dans la table `coaches` avec les informations professionnelles.
  Cette double insertion est protégée par une **transaction MySQL** pour garantir la cohérence des données en cas d'erreur.

**B. Section « Coach Directory » (Répertoire des coachs) :**
- *Icône* : Icône de groupe (👥) précédant le titre de la section.
- *Tableau de données* : Chaque ligne représente un coach avec les colonnes suivantes :

1. **NAME** : Nom complet de l'entraîneur en blanc gras (ex : « Coach User »).

2. **SPECIALTY** : Domaine d'expertise sportive du coach (ex : « Strength & Conditioning » pour musculation et préparation physique). D'autres spécialités possibles incluent Cardio, Yoga, CrossFit, etc.

3. **PHONE** : Numéro de téléphone professionnel du coach (ex : « +212 611-111111 »).

4. **EMAIL** : Adresse e-mail professionnelle (ex : « coach@gym.com »), utilisée également comme identifiant de connexion.

5. **SALARY** : Salaire mensuel en DH (Dirham marocain) affiché en blanc gras (ex : « 3200.00 DH »). Ce montant est stocké dans la colonne `salary` de la table `coaches` de MySQL.

6. **HIRE DATE** : Date d'embauche au format ISO (ex : « 2025-06-07 »). Permet de calculer l'ancienneté du coach dans la salle.

7. **STATUS** : Badge de statut :
   - « **ACTIVE** » en vert avec bordure : Le coach est actuellement en exercice et peut se connecter au système.
   - « **INACTIVE** » en rouge : Le coach est suspendu ou a quitté la salle. Son accès au système est désactivé.

**C. Pagination :**
- Pagination identique au module Members (« 1 » avec boutons < >).

**Ce que l'administrateur peut faire sur cette page :**
- **Enregistrer un nouveau coach** et créer automatiquement son compte utilisateur associé.
- **Consulter** la fiche de chaque entraîneur (spécialité, salaire, ancienneté, contact).
- **Modifier le statut** d'un coach (ACTIVE ↔ INACTIVE) en cas de départ ou de suspension.
- **Suivre la masse salariale** totale dédiée à l'encadrement sportif.
- **Auditer** les informations du personnel pour la comptabilité et les ressources humaines.

---

#### 3.5.6 Paiements et Facturation (Payments & Billing)

![Paiements et Facturation](C:/Users/idris/.gemini/antigravity-ide/brain/4329835f-9482-4469-8d37-f5251bce6d34/sc_payments.png)

**Figure 5 :** *Interface de gestion des paiements et de la facturation (Payments & Finance)*

**Objectif de la page :**
Cette page constitue le centre de gestion financière de l'application. Elle permet à l'administrateur de suivre l'ensemble des transactions financières, d'enregistrer de nouveaux paiements et de disposer d'une vue analytique sur le chiffre d'affaires de la salle de sport.

**Analyse détaillée de chaque composant :**

**A. En-tête de la page :**
- **Titre « Payments & Finance »** : Titre principal en blanc gras.
- **Sous-titre « Track all billing, subscriptions, and revenue »** : Description résumant les fonctionnalités — suivi de facturation, abonnements et revenus.
- **Bouton « + Record Payment »** (en haut à droite) : Bouton vert avec un signe plus (+). Au clic, il ouvre un formulaire modal permettant d'enregistrer un nouveau paiement. Le formulaire comprend les champs :
  - *Sélection du membre* : Liste déroulante des membres enregistrés.
  - *Plan d'abonnement* : Plan associé au paiement.
  - *Montant* : Montant en DH (pré-rempli selon le plan sélectionné).
  - *Méthode de paiement* : Choix entre CASH (espèces), CARD (carte bancaire) ou TRANSFER (virement).
  - *Date de paiement* : Date de la transaction.
  La soumission insère un enregistrement dans la table `payments` de MySQL et met à jour le statut `is_paid` de la subscription du membre.

**B. Cartes de statistiques financières (4 cartes) :**

1. **Carte « TOTAL REVENUE » (Revenu total)** :
   - *Icône* : Signe dollar ($) vert dans un cercle vert.
   - *Valeur* : « **2680.00 DH** » en vert — Chiffre d'affaires total cumulé de la salle depuis le début d'activité. Calculé par `SELECT SUM(amount) FROM payments WHERE status = 'completed'` sur MySQL.
   - *Signification* : Indicateur de la performance financière globale de la salle.

2. **Carte « THIS MONTH » (Ce mois-ci)** :
   - *Icône* : Icône de calendrier bleu dans un cercle bleu.
   - *Valeur* : « **0.00 DH** » — Montant des encaissements du mois calendaire en cours.
   - *Signification* : Permet de suivre les revenus mensuels en cours et de les comparer aux mois précédents.

3. **Carte « TOTAL RECORDS » (Total des enregistrements)** :
   - *Icône* : Icône de documents bleu dans un cercle bleu.
   - *Valeur* : « **2** » — Nombre total de transactions enregistrées dans le système.
   - *Signification* : Donne le volume global de l'activité financière.

4. **Carte « COMPLETED » (Complétés)** :
   - *Icône* : Coche verte dans un cercle vert (✓).
   - *Valeur* : « **2** » en vert — Nombre de paiements ayant le statut `completed`.
   - *Signification* : Indique le nombre de transactions finalisées avec succès.

**C. Section « Payment Audit Log » (Journal d'audit des paiements) :**
- *Icône* : Signe dollar ($) précédant le titre.
- *Tableau de données* : Historique chronologique de toutes les transactions financières, avec les colonnes :

1. **MEMBER** : Nom du membre ayant effectué le paiement (ex : « Member User », « Alex Rivera »). Clé étrangère `member_id` dans la table `payments`.

2. **PLAN** : Nom du plan d'abonnement associé (ex : « VIP Annual Premium », « Monthly Standard »).

3. **AMOUNT** : Montant payé en DH, affiché en couleur **verte** pour une lisibilité optimale (ex : « 2380.00 DH », « 300.00 DH »).

4. **METHOD** : Mode de paiement utilisé, affiché avec un badge coloré distinctif :
   - « **CARD** » en badge orange/doré : Paiement par carte bancaire.
   - « **CASH** » en badge bleu/vert : Paiement en espèces.
   - « **TRANSFER** » : Paiement par virement bancaire.

5. **DATE** : Date d'enregistrement du paiement au format ISO (ex : « 2026-05-07 », « 2026-05-28 »).

6. **STATUS** : Statut de la transaction avec badge coloré :
   - « **✓ COMPLETED** » en vert : Transaction finalisée avec succès.
   - « **⏳ PENDING** » en orange : Transaction en attente de validation.
   - « **↩ REFUNDED** » en rouge : Transaction remboursée.

**D. Pagination et compteur :**
- « **2 records** » : Compteur indiquant le nombre total de transactions affichées.
- Pagination en bas à droite (« 1 » avec boutons < >) pour naviguer dans l'historique.

**Ce que l'administrateur peut faire sur cette page :**
- **Enregistrer un nouveau paiement** manuellement via le bouton « Record Payment ».
- **Consulter le chiffre d'affaires** global et mensuel pour analyser la santé financière.
- **Auditer toutes les transactions** passées dans le journal détaillé.
- **Filtrer par méthode** de paiement pour la comptabilité (espèces vs carte vs virement).
- **Identifier les paiements en attente** nécessitant un suivi ou une relance auprès du membre.
- **Vérifier la correspondance** entre les montants payés et les prix des plans d'abonnement.

---

#### 3.5.7 Scanner de Contrôle d'Accès (QR Entry Scanner)

![Scanner de Contrôle d'Accès](C:/Users/idris/.gemini/antigravity-ide/brain/4329835f-9482-4469-8d37-f5251bce6d34/sc_scan.png)

**Figure 6 :** *Interface de simulation du scanner de contrôle d'accès (Access Control Simulator)*

**Objectif de la page :**
Cette page simule un poste de contrôle d'accès à l'entrée de la salle de sport. Elle permet à l'administrateur ou à l'agent d'accueil de vérifier instantanément si un membre est autorisé à entrer, en saisissant ou en scannant son code d'identification unique. Le système vérifie la validité de l'abonnement et l'état du paiement en temps réel dans la base MySQL.

**Analyse détaillée de chaque composant :**

**A. En-tête de la page :**
- **Titre « Access Control Simulator »** : Titre principal en blanc gras.
- **Sous-titre « Simulate member QR/Barcode scanning at the gym entrance »** : Description précisant qu'il s'agit d'un simulateur de scan QR/code-barres à l'entrée de la salle.

**B. Zone de scan (« Scan Card ID ») — Panneau gauche :**
- *Icône* : Icône de scanner (⊡) précédant le titre « Scan Card ID ».
- **Libellé « Enter Member ID / QR Code »** : Instructions indiquant à l'utilisateur de saisir le code d'identification du membre.
- **Champ de saisie** : Champ textuel avec le placeholder « e.g. GYM-9988-AA » montrant le format attendu du code. L'administrateur peut saisir manuellement le code ou le scanner pourrait le remplir automatiquement avec un lecteur de codes-barres USB connecté.
- **Bouton « Simulate ID Scan »** : Grand bouton vert rectangulaire occupant toute la largeur du panneau. Au clic, il envoie le code saisi à l'API pour vérification. Le texte du bouton et sa couleur verte invitent clairement à l'action.
- **Zone « Camera Viewport Active »** : Zone en pointillés avec une icône de scanner centrée et un libellé « CAMERA VIEWPORT ACTIVE ». Une barre horizontale verte en bas de la zone indique que le système est opérationnel et prêt à recevoir un scan. Dans un déploiement de production, cette zone serait remplacée par le flux vidéo d'une caméra de lecture de QR codes.

**C. Zone de résultat (« Scanner Output Response ») — Panneau droit :**
- *Titre* : « Scanner Output Response » — Zone d'affichage du résultat de la vérification.
- *État initial* : Affiche une icône de scanner grise centrée avec le texte « Scan a member card to verify subscription status and log access entry » — invitant l'utilisateur à effectuer un scan.
- **Après un scan réussi (Approved)** : La zone s'anime avec un fond vert, affichant :
  - ✅ Icône de validation verte.
  - Nom du membre vérifié.
  - Statut « ACCESS APPROVED » en vert.
  - Détails de l'abonnement (plan, date d'expiration, jours restants).
- **Après un scan refusé (Rejected)** : La zone s'anime avec un fond rouge, affichant :
  - ❌ Icône de refus rouge.
  - « ACCESS DENIED » en rouge.
  - Motif du refus (ex : « Subscription expired », « No active subscription », « Unknown member code »).

**D. Section « Scan Log History » (Historique des scans) :**
- *Icône* : Icône d'horloge (⏰) précédant le titre.
- *État initial* : « No scans completed in this session » — Message affiché lorsqu'aucun scan n'a encore été effectué.
- *Après scans* : Un tableau chronologique enregistre tous les scans de la session :
  - **Heure** : Horodatage du scan.
  - **Code** : Code d'identification scanné.
  - **Membre** : Nom du membre (ou « Inconnu » si le code n'est pas reconnu).
  - **Résultat** : Badge « Approved » (vert) ou « Rejected » (rouge).

**Fonctionnement technique :**
Lorsque le bouton « Simulate ID Scan » est cliqué, l'application React envoie une requête `POST /api/admin/scan` au backend Laravel avec le code saisi dans le corps de la requête. Le serveur exécute les vérifications suivantes dans MySQL :
1. Recherche du membre par `id_code` dans la table `members`.
2. Si le membre existe, recherche de sa souscription active dans la table `subscriptions`.
3. Vérification que la date de fin (`end_date`) est postérieure à la date actuelle.
4. Vérification que le paiement est marqué comme effectué (`is_paid = true`).
5. Si toutes les conditions sont remplies → statut `approved`. Sinon → statut `rejected` avec le motif.
6. Insertion d'un enregistrement dans la table `access_logs` avec le résultat, l'horodatage et le motif.

**Ce que l'administrateur peut faire sur cette page :**
- **Vérifier** la validité de l'abonnement d'un membre avant de lui accorder l'accès.
- **Simuler des scans** pour tester le bon fonctionnement du système.
- **Consulter** l'historique des scans de la session pour auditer les entrées.
- **Identifier** les membres dont l'abonnement nécessite un renouvellement ou un paiement.
- **Détecter** les tentatives d'accès avec des codes invalides ou inconnus.

---

#### 3.5.8 Tarification et Offres (Pricing & Offers)

![Tarification et Offres](C:/Users/idris/.gemini/antigravity-ide/brain/4329835f-9482-4469-8d37-f5251bce6d34/sc_pricing.png)

**Figure 7 :** *Interface de gestion des plans tarifaires et des offres promotionnelles (Pricing & Offers)*

**Objectif de la page :**
Cette page permet à l'administrateur de configurer et de gérer l'intégralité du catalogue de plans d'abonnement proposés aux adhérents. Elle offre la flexibilité de créer des formules variées avec des durées, des prix et des promotions saisonnières personnalisables, le tout stocké dans la table `plans` de MySQL.

**Analyse détaillée de chaque composant :**

**A. En-tête de la page :**
- **Titre « Pricing & Offers »** : Titre principal en blanc gras.
- **Sous-titre « Configure membership packages, standard pricing, and seasonal promotions »** : Description détaillant les trois fonctions de la page — configuration des formules, tarifs standard et promotions saisonnières.
- **Bouton « + Create New Plan »** (en haut à droite) : Bouton violet avec un signe plus (+). Au clic, il ouvre un formulaire modal de création d'un nouveau plan avec les champs :
  - *Nom du plan* : Identifiant textuel du plan (ex : « Monthly Standard »).
  - *Description* : Texte décrivant les avantages inclus.
  - *Prix standard* : Montant en DH.
  - *Durée* : Nombre de jours de validité.
  - *Prix promotionnel* (optionnel) : Montant réduit en DH.
  - *Date de début de promotion* (optionnel) : Date à partir de laquelle le prix promo s'applique.
  - *Date de fin de promotion* (optionnel) : Date à laquelle le prix promo expire.

**B. Grille de cartes des plans (6 plans visibles) :**
Chaque plan d'abonnement est affiché sous forme de **carte visuelle** dans une grille de 3 colonnes. Chaque carte contient :

**Carte type — Plan standard (ex : « Monthly Standard ») :**
1. **Badge de type** (coin supérieur droit) : « **Standard** » en badge bleu/violet indiquant un plan à tarif régulier, sans promotion active.
2. **Nom du plan** : Titre en blanc gras (ex : « Monthly Standard »).
3. **Durée** : « Duration: 30 Days » en gris — Nombre de jours de validité de l'abonnement.
4. **Description** : Texte descriptif en gris clair (ex : « Full access to the gym facilities for one month »).
5. **Prix** : Montant en blanc gras et grande taille (ex : « **300.00 DH** »).
6. **Boutons d'action** :
   - **✏ Edit** : Bouton avec icône de crayon permettant de modifier le nom, le prix, la durée, la description et les paramètres de promotion du plan.
   - **🗑 Delete** : Bouton rouge avec icône de poubelle permettant de supprimer définitivement le plan de la base de données. Une boîte de dialogue de confirmation empêche les suppressions accidentelles.

**Carte type — Plan promotionnel (ex : « Quarterly Promo ») :**
1. **Badge de type** (coin supérieur droit) : « **Offer Active** » en badge rouge/orange clignotant, signalant une promotion en cours.
2. **Nom du plan** : « Quarterly Promo » en blanc gras.
3. **Durée** : « Duration: 90 Days ».
4. **Description** : « Great value 3-month plan with limited time offer ».
5. **Prix barré** : L'ancien prix est affiché barré en gris (ex : « ~~800.00 DH~~ ») pour montrer la réduction.
6. **Prix promotionnel** : Le nouveau prix est affiché en **vert vif** et en grande taille (ex : « **740.00 DH** »).
7. **Économie** : Texte vert sous le prix indiquant le montant ou le pourcentage d'économie (ex : « **Saved 60.00 DH** » ou « **Saved 15.00%** »).
8. **Dates de promotion** : Bandeau en bas de la carte avec une icône de calendrier et les dates de validité de l'offre (ex : « 🎁 **Promo:** Jun 02 - Jun 22, 2026 »). Ce bandeau est affiché dans un fond coloré (vert/orange) pour attirer l'attention.
9. **Boutons d'action** : Identiques aux plans standard (Edit + Delete).

**Plans visibles sur la capture d'écran :**

| Plan | Durée | Prix | Promo | Badge |
| :--- | :--- | :--- | :--- | :--- |
| offers abril | 30 jours | 100.00 DH | Promo: Jun 17 - Jul 09 | Standard |
| Tag 0 | 30 jours | 5555.00 DH | Promo: Jun 16 - Jul 14 | Standard |
| Monthly Standard | 30 jours | 300.00 DH | — | Standard |
| Quarterly Promo | 90 jours | ~~800~~ → 740.00 DH | Jun 02 - Jun 22 | Offer Active |
| Semi-Annual Special | 180 jours | 1500.00 DH | — | Standard |
| VIP Annual Premium | 365 jours | ~~2800~~ → 2380.00 DH | May 28 - Jun 27 | Offer Active |

**Fonctionnement technique :**
Les plans sont gérés par le `PlanController` de Laravel via des opérations CRUD complètes sur la table `plans` de MySQL. Lors de la récupération des plans via `GET /api/admin/plans`, le backend calcule dynamiquement si une promotion est active en comparant les dates `promo_start` et `promo_end` avec la date courante (`NOW()`). Le frontend React affiche conditionnellement le badge « Offer Active », le prix barré et le calcul d'économie. Lors de l'enregistrement d'un paiement dans le module Payments, le système applique automatiquement le prix promotionnel si l'offre est active à la date de la transaction.

**Ce que l'administrateur peut faire sur cette page :**
- **Créer** de nouveaux plans d'abonnement adaptés à chaque segment de clientèle (mensuel, trimestriel, semestriel, annuel).
- **Définir des promotions saisonnières** avec un prix réduit et une période de validité limitée pour stimuler les inscriptions.
- **Modifier** les tarifs, descriptions et caractéristiques des plans existants en temps réel.
- **Supprimer** les plans obsolètes ou non rentables.
- **Visualiser** d'un coup d'œil l'ensemble de l'offre tarifaire avec les promotions actives identifiées par des badges colorés.
- **Comparer** les plans entre eux grâce à la présentation en grille de cartes.

---

## CONCLUSION GÉNÉRALE ET PERSPECTIVES

La réalisation du projet **Gym Management System (Antigravity Gym)** a permis de répondre efficacement aux problématiques de gestion administrative, financière et opérationnelle d'une salle de sport moderne. Grâce à l'automatisation des inscriptions, des paiements, du suivi des abonnements, de la gestion des coachs et de la simulation de scan de cartes d'accès, le système apporte un gain de temps considérable et élimine les risques d'erreurs humaines inhérents à une gestion sur support papier.

L'application développée couvre l'ensemble du cycle de vie d'un adhérent, de son inscription initiale jusqu'au suivi quotidien de ses entrées et de ses paiements. Le tableau de bord analytique offre à l'administrateur une vision panoramique en temps réel de la performance de sa salle, tandis que le module de tarification permet une gestion flexible et dynamique de l'offre commerciale avec des promotions saisonnières.

Ce projet a été particulièrement formateur en matière d'intégration de technologies modernes :
- La structuration d'une API REST sous **Laravel** et sa sécurisation via **Sanctum**.
- La conception et l'administration d'une base de données relationnelle **MySQL** avec le système de migrations de Laravel.
- La mise en place d'une SPA avec **React** utilisant un contexte d'authentification global et des routes protégées.
- La stylisation d'une interface utilisateur premium en **CSS pur**, avec un thème sombre, des effets de glassmorphism et des indicateurs visuels intuitifs.
- La gestion des problématiques concrètes d'environnement de développement et d'intégration frontend-backend.

En guise de perspectives d'évolution, nous prévoyons :
1. **L'intégration d'un scanner matériel de QR Code** connecté par port série ou USB pour automatiser le portique de sécurité physique à l'entrée de la salle.
2. **Le développement d'une application mobile** sous React Native, permettant aux adhérents de présenter leur badge d'accès directement sur leur smartphone.
3. **Un module de notification par e-mail ou SMS** automatisé pour rappeler aux membres le renouvellement de leurs abonnements arrivant à échéance.
4. **L'intégration d'un module de paiement en ligne** (Stripe, PayPal) pour permettre le règlement à distance des abonnements.
5. **Un module de reporting avancé** avec exportation de rapports financiers en PDF et tableaux de bord personnalisables.

---

## BIBLIOGRAPHIE & WEBOGRAPHIE

1. **Documentation officielle de Laravel** : https://laravel.com/docs (Consultée en mai/juin 2026).
2. **Documentation officielle de React** : https://react.dev (Consultée en mai/juin 2026).
3. **Documentation officielle de MySQL** : https://dev.mysql.com/doc/ (Consultée en mai/juin 2026).
4. **UML 2.5 - Modélisation des Systèmes d'Information** : Ouvrages académiques de Génie Logiciel.
5. **Vite.js Build Tool Documentation** : https://vite.dev (Consultée en mai 2026).
6. **Laravel Sanctum - API Token Authentication** : https://laravel.com/docs/sanctum (Consultée en mai 2026).
7. **MDN Web Docs - CSS Reference** : https://developer.mozilla.org/fr/docs/Web/CSS (Consultée en mai/juin 2026).
8. **MDN Web Docs - JavaScript Reference** : https://developer.mozilla.org/fr/docs/Web/JavaScript (Consultée en mai/juin 2026).
9. **React Router Documentation** : https://reactrouter.com (Consultée en juin 2026).
10. **Axios HTTP Client** : https://axios-http.com (Consultée en mai 2026).
