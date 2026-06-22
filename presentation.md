---
marp: true
theme: default
class: lead
backgroundColor: #1a1a2e
color: #fff
style: |
  h1, h2 { color: #e94560; }
  a { color: #0f3460; }
  section { font-family: 'Inter', sans-serif; }
---

# Gym Management System
**Conception et Réalisation d'une Application Web**
*Antigravity Gym*

---

## 🏋️‍♂️ Problématique
- **Gestion manuelle** : Fiches papier et fichiers Excel obsolètes.
- **Pertes de données** : Suivi difficile des cotisations et des membres.
- **Sécurité et accès** : Manque de contrôle numérique à l'entrée.
- **Manque de suivi** : Difficulté à tracer la progression physique et financière.

---

## 💡 Solution Proposée
Une plateforme web complète et moderne :
- **Centralisée** : Tous les membres, coachs et paiements au même endroit.
- **Automatisée** : Scans d'accès, renouvellements et gestion financière fluides.
- **Multi-rôles** : Espaces dédiés pour l'Administrateur, les Coachs et les Membres.

---

## 🛠️ Technologies Utilisées
L'application repose sur une architecture moderne découplée :

- **Backend** : Laravel (PHP) & Sanctum pour une API RESTful sécurisée.
- **Frontend** : React.js (SPA) avec CSS pur pour un design "Glassmorphism" réactif.
- **Base de Données** : MySQL pour la fiabilité et les relations complexes.

---

## 📊 Dashboard & Statistiques (Admin)
- **KPIs en Temps Réel** : Revenus, membres actifs, total des coachs.
- **Suivi des Inscriptions** : Graphiques de croissance mensuelle.
- **Vue Globale** : Identifie instantanément l'état de la salle et les paiements en attente.

---

## 👥 Gestion des Membres & Coachs
**Membres** :
- Création rapide de profils avec codes d'identification uniques (QR).
- Suivi des plans d'abonnement et de leurs dates d'expiration.

**Coachs** :
- Répertoire complet avec spécialités et dates d'embauche.
- Gestion de la masse salariale et des statuts d'activité.

---

## 💳 Paiements & Tarification
- **Journal Financier** : Historique complet des paiements (Espèces, Carte, Virement).
- **Plans Flexibles** : Formules standards (Mensuel, Annuel) entièrement personnalisables.
- **Promotions Saisonnières** : Gestion des offres avec alertes dynamiques et calcul automatique des économies.

---

## 📲 Scanner de Contrôle d'Accès
- **Sécurité Optimisée** : Simulation de scanner QR/Code-barres à l'entrée.
- **Vérification Instantanée** : Valide en temps réel l'abonnement du membre.
- **Historique** : Journal détaillé des entrées approuvées et refusées.

---

## 🚀 Conclusion & Perspectives
- **Objectifs atteints** : Automatisation complète de l'administration du club.
- **Perspectives futures** : 
  - Application mobile (React Native).
  - Intégration de paiements en ligne (Stripe).
  - Portique de sécurité matériel.

---

# Merci de votre attention
*Des questions ?*
