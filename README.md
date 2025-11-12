# GitHub_Test - Collection de TPs CI/CD

Ce repository contient une série de travaux pratiques (TP4 à TP10) démontrant différentes approches de l'intégration continue et du déploiement continu (CI/CD) avec GitHub Actions.

## Structure du projet

### TP4 - Tests PHPUnit basiques
- Classe Calculator avec méthodes add et subtract
- Tests unitaires avec PHPUnit
- Pipeline CI simple avec couverture de code

### TP5 - Application Laravel
- Classe Calculator avec méthodes add et multiply
- Tests Feature avec Laravel
- Pipeline CI Laravel avec génération de clé

### TP6 - Qualité de code
- Classe UserService avec validation email
- Tests unitaires avancés
- Pipeline avec PHPStan et Laravel Pint

### TP7 - Gestion des secrets
- Classe DatabaseService avec connexion
- Tests avec mocks
- Pipeline utilisant des variables d'environnement

### TP8 - Pipeline multi-jobs
- Classe MathService avec division
- Tests avec gestion d'exceptions
- Pipeline avec jobs dépendants (test, lint, deploy)

### TP9 - Déploiement automatique
- Pipeline de déploiement conditionnel
- Déploiement uniquement sur la branche main
- Simulation de déploiement en production

### TP10 - Pipeline complet CI/CD
- Pipeline complet avec 4 jobs
- Tests, qualité, sécurité et déploiement
- Scan de vulnérabilités avec Trivy

## Technologies utilisées

- **PHP 8.0+**
- **PHPUnit** pour les tests unitaires
- **Composer** pour la gestion des dépendances
- **GitHub Actions** pour l'automatisation CI/CD
- **PHPStan** pour l'analyse statique
- **Laravel Pint** pour le formatage du code
- **Trivy** pour le scan de sécurité

## Installation et exécution

Chaque TP est indépendant et peut être exécuté séparément :

```bash
cd TP4
composer install
./vendor/bin/phpunit tests/
```

## Pipelines CI/CD

Tous les TPs incluent des workflows GitHub Actions configurés pour :
- Exécuter les tests automatiquement
- Générer des rapports de couverture
- Analyser la qualité du code
- Déployer automatiquement (pour TP9 et TP10)

## Résultats des tests

- **TP4**: 2 tests, 2 assertions 
- **TP5**: 2 tests, 2 assertions 
- **TP6**: 2 tests, 5 assertions 
- **TP7**: 2 tests, 4 assertions 
- **TP8**: 3 tests, 3 assertions 
- **TP9**: Pas de tests (pipeline de déploiement)
- **TP10**: Pas de tests (pipeline complet)

Total: 11 tests, 18 assertions réussis

