# Procédure de déploiement Olympia

Le CI/CD construit les assets front-end sur le runner GitHub, puis les transfère par FTP. Le serveur reconstruit `vendor` avec `composer install`, installe les assets Symfony, puis exécute les migrations Doctrine et le nettoyage du cache.

## Préproduction

Chaque push sur `Dev` (ou `dev`) déploie automatiquement vers `https://test.olympia-madagascar.mg` et utilise une base de données séparée.

Le job de préproduction attend les secrets GitHub suivants :

- `PREPROD_APP_SECRET`
- `PREPROD_DB_NAME`
- `PREPROD_DB_USER`
- `PREPROD_DB_PASSWORD`
- `PREPROD_DB_HOST` (facultatif, `localhost` par défaut)
- `PREPROD_DB_SERVER_VERSION` (facultatif, `10.11.19-MariaDB` par défaut)
- `PREPROD_FTP_HOST`, `PREPROD_FTP_USER`, `PREPROD_FTP_PASSWORD` (obligatoires pour le compte FTP du sous-domaine)
- `PREPROD_SSH_SERVER_DIR` (facultatif, `/home/olympiam/domains/test.olympia-madagascar.mg/public_html` par défaut)
- `PREPROD_FTP_SERVER_DIR` (facultatif, `/public_html/` lorsque le compte FTP est positionné dans le dossier du sous-domaine)

Les identifiants SSH de production sont réutilisés par défaut. Le serveur FTP de production peut être réutilisé via `FTP_HOST`, mais le login et le mot de passe préproduction restent obligatoires afin d'éviter tout envoi avec le compte de production.

Le serveur SSH de préproduction doit disposer de PHP 8.2 ou supérieur et de Composer. Node.js est installé uniquement sur le runner GitHub ; le serveur reconstruit les dépendances PHP avec Composer.

Le mot de passe de la base ne doit pas être ajouté dans `.env`, dans le dépôt ou dans le workflow. Il doit uniquement être enregistré dans le secret GitHub `PREPROD_DB_PASSWORD`.

Les clés d'import Make sont écrites automatiquement dans `.env.local` sur le serveur par le workflow. Les secrets GitHub `ACTUALITE_IMPORT_API_KEY`, `EVENEMENT_IMPORT_API_KEY` et `PROMOTION_IMPORT_API_KEY` permettent de définir les clés respectives ; à défaut, la valeur `test-key` est utilisée.

## 1. Transférer les sources

```bash
git add .
git commit -m "Mise à jour du site"
git push origin main
```

Attendre la fin du workflow `Deploy Olympia` dans GitHub Actions.

## Relancer un déploiement

Le workflow peut être lancé manuellement depuis GitHub :

1. Ouvrir `Actions` puis `Deploy Olympia`.
2. Cliquer sur `Run workflow`.
3. Choisir la branche `main` pour la production ou `Dev` pour la préproduction.
4. Lancer le workflow.

Pour remettre à jour tout le contenu transférable après une suppression ou un déploiement incomplet, lancer `Run workflow` et activer `Forcer l'envoi de tous les fichiers une fois`. Cela utilise un nouvel état FTP et force la synchronisation complète.

### Fichier indiqué comme déjà déployé

`SamKirkland/FTP-Deploy-Action` utilise `.ftp-deploy-sync-state.json` pour mémoriser les fichiers déjà transférés. Le mode `Forcer l'envoi de tous les fichiers une fois` utilise un état neuf propre à l’exécution. Ne pas supprimer les fichiers du site pour réinitialiser la synchronisation.

### Assets compilés

Le workflow construit sur le runner GitHub puis transfère `public/build`, `public/assets`, `public/bundles` et `var/tailwind`. Le dossier `vendor` est exclu du FTP et est reconstruit sur le serveur avec `composer install`. Les dossiers `.env`, `var/cache`, `var/log`, `var/share` et `public/uploads` restent exclus car ils contiennent la configuration, le cache, les logs et les fichiers utilisateurs du serveur.

## 2. Vérifier un déploiement

```bash
ssh olympiam@web1.simafri.cloud
cd /home/olympiam/domains/olympia-madagascar.mg/public_html
test -f composer.json
test -f vendor/autoload.php
test -f public/build/app.css
php bin/console doctrine:migrations:status --env=prod
php bin/console cache:clear --env=prod --no-interaction
```
