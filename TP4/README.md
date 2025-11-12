# TP4 - Génération de rapports PHPUnit

Ce TP démontre comment générer des rapports HTML ou XML après l'exécution des tests PHPUnit avec couverture de code.

## Fonctionnalités
- Classe Calculator avec méthodes add et subtract
- Tests unitaires avec PHPUnit
- Génération de rapports de couverture et de tests

## Pipeline CI
Le workflow GitHub Actions exécute :
- Installation des dépendances
- Exécution de PHPUnit avec couverture (--coverage-clover=coverage.xml --log-junit=report.xml)
- Upload des rapports en artifacts

## Résultat
Les rapports sont disponibles dans l'onglet Artifacts après l'exécution du pipeline.
