# TP8 - Pipeline multi-jobs

Ce TP démontre comment créer un pipeline CI avec plusieurs jobs dépendants.

## Fonctionnalités
- Classe MathService avec méthodes add et divide
- Tests unitaires avec PHPUnit
- Pipeline multi-étapes

## Pipeline CI
Le workflow GitHub Actions comprend 3 jobs :
1. **test** : Exécute les tests PHPUnit et upload la couverture
2. **lint** : Analyse le code avec PHPStan et vérifie le formatage avec Pint
3. **deploy** : Déploiement simulé (dépend des jobs test et lint)

## Résultat
Le pipeline assure que les tests passent et le code est de qualité avant le déploiement.
