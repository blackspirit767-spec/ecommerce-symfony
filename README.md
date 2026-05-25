# Projet E-Commerce Symfony

Projet e-commerce réalisé avec Symfony 7.2 dans le cadre du module Symfony.

## Fonctionnalités

- ✅ Page d'accueil avec liste des produits
- ✅ Page des catégories
- ✅ Produits par catégorie
- ✅ Détails d'un produit
- ✅ Panier géré en session (SOLID - CartInterface / CartHandler / SessionCart)
- ✅ Inscription avec RepeatedType et hachage de mot de passe
- ✅ Connexion via form_login
- ✅ Page profil sécurisée (ROLE_USER)
- ✅ Déconnexion
- ✅ Architecture SOLID avec ApiCart (stratégie alternative)

## Installation

### Prérequis
- PHP 8.2+
- Composer
- MySQL

### Étapes

```bash
# 1. Installer les dépendances
composer install

# 2. Configurer la base de données dans .env
DATABASE_URL="mysql://root:@127.0.0.1:3306/ecommerce?serverVersion=8.0"

# 3. Créer la base de données
php bin/console doctrine:database:create

# 4. Exécuter les migrations
php bin/console doctrine:migrations:migrate

# 5. Lancer le serveur
symfony server:start
```

## Architecture SOLID - Panier

```
CartInterface (Interface)
├── SessionCart (implémentation session)
└── ApiCart    (implémentation API simulée)

CartHandler (utilise #[Autowire] pour injecter SessionCart)
```

## Structure

```
src/
├── Controller/
│   ├── HomeController.php
│   ├── CategoryController.php
│   ├── ProductController.php
│   ├── CartController.php
│   └── SecurityController.php
├── Entity/
│   ├── User.php
│   ├── Category.php
│   └── Product.php
├── Form/
│   ├── RegistrationFormType.php
│   └── AddToCartType.php
├── Interface/
│   └── CartInterface.php
├── Service/
│   ├── CartHandler.php
│   ├── SessionCart.php
│   ├── ApiCart.php
│   └── RegistrationService.php
└── Repository/
    ├── UserRepository.php
    ├── CategoryRepository.php
    └── ProductRepository.php
```
