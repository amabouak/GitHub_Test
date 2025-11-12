# TP10 - Pipeline complet CI/CD

Ce TP démontre un pipeline CI/CD complet avec toutes les bonnes pratiques.

## Fonctionnalités
- Tests unitaires avec couverture
- Analyse de qualité de code (PHPStan, Pint)
- Scan de sécurité (Trivy)
- Déploiement conditionnel

## Pipeline CI
Le workflow GitHub Actions comprend 4 jobs :
1. **test** : Tests PHPUnit avec rapports de couverture et résultats
2. **quality** : Analyse statique et formatage du code
3. **security** : Scan de vulnérabilités avec Trivy
4. **deploy** : Déploiement final (dépend des 3 autres jobs)

## Résultat
Pipeline complet assurant qualité, sécurité et automatisation du déploiement.
