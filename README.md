# 🌸 Matcha Blossom — Boutique e-commerce

Projet académique individuel réalisé en **L3 MIASHS — Semestre 5**.

## Présentation

Matcha Blossom est une boutique fictive spécialisée dans l'univers du matcha (thés, pâtisseries, accessoires, bien-être).  
Il s'agit d'une application web complète avec gestion des utilisateurs, catalogue produits, panier, commandes et système d'avis.

## Fonctionnalités

- 🛒 Catalogue produits avec photos, descriptions et notes
- 👤 Inscription et connexion client (authentification sécurisée avec hash bcrypt)
- 🧺 Panier en session + validation de commande
- 📋 Historique des commandes par client
- ⭐ Commentaires et notes (réservés aux acheteurs)
- ❓ Système de questions/réponses imbriquées sur chaque article
- 💳 Intégration Stripe (paiement en mode test)
- 🔁 Convertisseur € / FRF
- 🤖 Filtre IA sur les contenus soumis

## Stack technique

- **Back-end** : PHP 8+, PDO/MySQL
- **Base de données** : MySQL
- **Front-end** : HTML5, CSS3 (vanilla), JavaScript
- **Paiement** : Stripe PHP SDK
- **Serveur local** : MAMP

## Installation locale

1. Cloner ce repo dans le dossier `htdocs` de MAMP
2. Copier `bd.example.php` en `bd.php` et renseigner vos identifiants
3. Importer `matcha_blossom.sql` dans MySQL via phpMyAdmin
4. Installer les dépendances : `composer install`
5. Ouvrir `http://localhost:8888/matcha-blossom/` dans votre navigateur

> **Note :** Le paiement Stripe nécessite une clé API test valide dans `stripe.php`.  
> Sans clé valide, l'inscription et le paiement fonctionnent quand même (mode dégradé).

## Auteure

**Chloé Ribault** — L3 MIASHS, 2024–2025
