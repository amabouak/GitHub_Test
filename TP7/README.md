# TP7 - Variables et secrets

Ce TP démontre comment gérer les variables d'environnement et les secrets dans le pipeline CI.

## Fonctionnalités
- Classe DatabaseService utilisant getenv() pour les variables d'environnement
- Tests unitaires avec PHPUnit
- Gestion des secrets dans GitHub Actions

## Pipeline CI
Le workflow GitHub Actions exécute :
- Tests PHPUnit avec variables d'environnement définies
- Upload du rapport de couverture

## Variables d'environnement
- DB_HOST: localhost
- DB_USER: testuser
- DB_PASS: testpass

## Résultat
Les tests utilisent des variables d'environnement simulées pour les connexions à la base de données.
