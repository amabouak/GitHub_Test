# TP5 - CI sur un projet Laravel

Ce TP démontre comment exécuter les tests automatiques sur une application Laravel.

## Fonctionnalités
- Application Laravel avec classe Calculator
- Tests de fonctionnalités avec PHPUnit
- Configuration d'environnement

## Pipeline CI
Le workflow GitHub Actions exécute :
- Copie du fichier .env.example vers .env
- Génération de la clé d'application (php artisan key:generate)
- Exécution des tests Laravel avec couverture (php artisan test --coverage-clover=coverage.xml)

## Résultat
L'application Laravel est testée automatiquement à chaque push.
