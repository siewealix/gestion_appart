# Gestion Appartement (PHP natif)

Application web de gestion locative modernisée en PHP natif (sans framework) avec architecture MVC légère, sécurité (CSRF, sessions, password_hash), et base MySQL/MariaDB.

## Fonctionnalités principales
- Authentification avec rôles (admin, gestionnaire, caissier).
- CRUD immeubles, appartements, locataires, baux, paiements, charges, maintenance.
- Dashboard avec métriques clés (revenus, impayés, taux d’occupation, tickets ouverts).
- Quittances PDF via Dompdf.
- Rapports + export CSV.
- Audit minimal des actions.

## Pré-requis
- PHP >= 8.1 avec extensions: pdo_mysql, mbstring.
- MySQL/MariaDB.
- Composer.

## Installation
1. Cloner le repo et installer les dépendances:
   ```bash
   composer install
   ```
2. Copier `.env.example` vers `.env` et ajuster la configuration DB.
3. Importer le schéma:
   ```bash
   mysql -u root -p gestion_appart < sql/schema.sql
   ```
4. Lancer le seed:
   ```bash
   php sql/seed.php
   ```
5. Lancer le serveur PHP:
   ```bash
   php -S localhost:8000 -t public
   ```

## Comptes de démonstration
- Admin: `admin@appart.local` / `admin123`
- Gestionnaire: `manager@appart.local` / `manager123`
- Caissier: `cashier@appart.local` / `cashier123`

## Structure du projet
- `public/` : point d’entrée (`index.php`), assets, `.htaccess`
- `app/` : Core, Controllers, Models, Views
- `sql/` : `schema.sql` + `seed.php`
- `storage/` : logs/uploads

## Workflow rapide
1. Créer un immeuble puis des appartements.
2. Ajouter un locataire.
3. Créer un bail (un appartement ne peut pas avoir 2 baux actifs).
4. Enregistrer les paiements et générer la quittance PDF.

## Notes sécurité
- Sessions sécurisées (httponly, samesite).
- CSRF sur tous les formulaires POST.
- `password_hash` / `password_verify`.
- Requêtes préparées PDO.
- Échappement des sorties HTML via `e()`.

## Décisions prises (legacy manquant)
Le legacy fourni couvre surtout la gestion des contrats et des entités de base. Certaines pages (rapports, dashboard, maintenance) n’étaient pas détaillées, donc une implémentation standard a été ajoutée (filtres simples, export CSV, métriques principales) pour une app prête à l’emploi.

## Optionnel: Docker
Un `docker-compose.yml` peut être ajouté si besoin pour MySQL + PHP.
