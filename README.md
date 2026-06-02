# 📚 BiblioApp — TP PHP POO PDO

Application CRUD de gestion de bibliothèque en PHP orienté objet avec PDO.

## Structure du projet

```
bibliotheque/
├── index.php                  ← Tableau de bord
├── schema.sql                 ← Schéma BDD + données de démo
├── config/
│   └── database.php           ← Connexion PDO (Singleton)
├── classes/
│   ├── Auteur.php             ← Modèle Auteur (CRUD)
│   ├── Categorie.php          ← Modèle Catégorie (CRUD)
│   ├── Livre.php              ← Modèle Livre (CRUD + recherche)
│   └── Emprunt.php            ← Modèle Emprunt (CRUD + retour)
├── pages/
│   ├── auteurs.php            ← Page CRUD auteurs
│   ├── categories.php         ← Page CRUD catégories
│   ├── livres.php             ← Page CRUD livres + recherche
│   ├── emprunts.php           ← Page emprunts + retours
│   └── layout/
│       ├── header.php         ← Navigation commune
│       └── footer.php         ← Pied de page commun
└── assets/
    └── css/
        └── style.css          ← Styles globaux
```

## Installation

### 1. Base de données
```bash
mysql -u root -p < schema.sql
```
Ou importez `schema.sql` via phpMyAdmin.

### 2. Configuration
Éditez `config/database.php` et adaptez vos identifiants :
```php
private string $host     = 'localhost';
private string $dbname   = 'bibliotheque';
private string $username = 'root';
private string $password = '';
```

### 3. Serveur
Placez le dossier dans `htdocs/` (XAMPP) ou `www/` (WAMP) et ouvrez :
```
http://localhost/bibliotheque/
```

## Fonctionnalités

| Module      | Lister | Ajouter | Modifier | Supprimer | Extra |
|-------------|--------|---------|----------|-----------|-------|
| Auteurs     | ✅     | ✅      | ✅       | ✅ (sécurisé) | — |
| Catégories  | ✅     | ✅      | ✅       | ✅ (sécurisé) | — |
| Livres      | ✅     | ✅      | ✅       | ✅        | 🔍 Recherche |
| Emprunts    | ✅     | ✅      | —        | ✅        | ↩ Retour livre |

## Contraintes respectées
- ✅ PDO avec requêtes préparées (aucune interpolation directe)
- ✅ Programmation orientée objet (classes séparées, Singleton Database)
- ✅ Protection XSS (`htmlspecialchars`)
- ✅ Vérifications d'intégrité (suppression bloquée si dépendances)
- ✅ Interface HTML/CSS responsive et soignée
# exo-php
