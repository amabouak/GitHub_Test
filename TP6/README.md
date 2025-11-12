# TP6 - Linting et qualité de code

Ce TP démontre comment intégrer des outils de linting et de qualité de code dans le pipeline CI.

## Fonctionnalités
- Classe UserService avec validation d'email
- Tests unitaires avec PHPUnit
- Analyse statique avec PHPStan
- Formatage de code avec Laravel Pint

## Pipeline CI
Le workflow GitHub Actions exécute :
- Tests PHPUnit avec couverture
- Analyse PHPStan sur src/ et tests/
- Vérification du formatage avec Laravel Pint
- Upload du rapport de couverture

## Résultat
Le code est analysé pour la qualité et le respect des standards à chaque push.
