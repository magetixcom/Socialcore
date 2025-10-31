# Changelog

Toutes les modifications notables de ce projet seront documentées dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
et ce projet adhère au [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Non publié]

### Ajouté
- Nouvelles fonctionnalités en développement

### Modifié
- Améliorations en cours

### Corrigé
- Corrections de bugs en cours

## [2.0.0] - 2024-01-15

### 🎉 Version Initiale

#### Ajouté
- **Module Like** : Système de likes pour tout type de contenu
  - Trait `Likeable` pour les modèles de contenu
  - Trait `CanLike` pour les utilisateurs
  - API REST complète pour les likes
  - Prévention des likes multiples
  - Compteurs de likes optimisés

- **Module Comment** : Système de commentaires hiérarchiques
  - Trait `Commentable` pour les modèles de contenu
  - Trait `CanComment` pour les utilisateurs
  - Support des commentaires imbriqués (configurable)
  - API REST complète pour les commentaires
  - Système de modération intégré
  - Policies de sécurité

- **Module Follow** : Système de suivi d'utilisateurs
  - Trait `Followable` pour les utilisateurs
  - Suivi mutuel supporté
  - API REST pour followers/following
  - Compteurs optimisés
  - Détection des amis mutuels

- **Module Mute** : Système de masquage d'utilisateurs
  - Trait `CanMute` pour les utilisateurs
  - Mutes temporaires et permanents
  - API REST pour la gestion des mutes
  - Expiration automatique des mutes
  - Raisons de mute personnalisables

- **Module Report** : Système de signalement de contenu
  - Trait `Reportable` pour les modèles de contenu
  - Trait `CanReport` pour les utilisateurs
  - Catégories de signalement configurables
  - Interface d'administration pour les modérateurs
  - Seuils automatiques de masquage
  - Statuts de traitement des signalements

- **API REST Complète**
  - Authentification via Laravel Sanctum
  - Endpoints pour tous les modules
  - Pagination standardisée
  - Rate limiting configuré
  - Réponses JSON standardisées
  - Gestion d'erreurs complète

- **Système d'Événements**
  - Événements pour toutes les actions sociales
  - Listeners personnalisables
  - Support des notifications
  - Broadcasting en temps réel

- **Base de Données**
  - Migrations optimisées avec index
  - Seeders pour les données de test
  - Support MySQL et PostgreSQL
  - Contraintes d'intégrité référentielle

- **Sécurité**
  - Policies Laravel pour tous les modèles
  - Validation des données d'entrée
  - Protection CSRF
  - Prévention des injections SQL
  - Rate limiting anti-spam

- **Configuration**
  - Configuration centralisée dans `config/socialcore.php`
  - Modules activables/désactivables individuellement
  - Paramètres personnalisables par module
  - Variables d'environnement supportées

- **Tests et Debugging**
  - Page de test intégrée (`/socialcore/test`)
  - Vérification de l'état des modules
  - Tests d'intégration
  - Monitoring des performances
  - Logs détaillés

- **Documentation**
  - README complet avec exemples
  - Guide d'installation détaillé
  - Guide d'utilisation par module
  - Documentation API REST complète
  - Exemples de code

#### Fonctionnalités Techniques

- **Architecture Modulaire**
  - Chaque module peut être activé/désactivé
  - Traits réutilisables
  - Contrôleurs modulaires
  - Routes conditionnelles

- **Performance**
  - Requêtes optimisées avec eager loading
  - Cache intégré (Redis/Memcached)
  - Index de base de données optimaux
  - Pagination efficace

- **Extensibilité**
  - Modèles personnalisables
  - Contrôleurs remplaçables
  - Policies personnalisables
  - Middleware configurable

- **Compatibilité**
  - Laravel 10.0+
  - PHP 8.1+
  - MySQL 8.0+ / PostgreSQL 13+
  - Support des packages Laravel populaires

#### Structure des Tables

- `social_likes` : Stockage des likes
- `social_comments` : Stockage des commentaires
- `social_follows` : Relations de suivi
- `social_mutes` : Utilisateurs masqués
- `social_reports` : Signalements de contenu

#### Endpoints API

**Likes**
- `POST /api/socialcore/likes` - Liker du contenu
- `DELETE /api/socialcore/likes/{id}` - Unliker du contenu
- `GET /api/socialcore/content/{type}/{id}/likes` - Obtenir les likes

**Comments**
- `GET /api/socialcore/comments` - Lister les commentaires
- `POST /api/socialcore/comments` - Créer un commentaire
- `PUT /api/socialcore/comments/{id}` - Modifier un commentaire
- `DELETE /api/socialcore/comments/{id}` - Supprimer un commentaire

**Follows**
- `POST /api/socialcore/follows` - Suivre un utilisateur
- `DELETE /api/socialcore/follows/{id}` - Ne plus suivre
- `GET /api/socialcore/users/{id}/followers` - Obtenir les followers
- `GET /api/socialcore/users/{id}/following` - Obtenir les suivis

**Mutes**
- `GET /api/socialcore/mutes` - Lister les mutes
- `POST /api/socialcore/mutes` - Muter un utilisateur
- `DELETE /api/socialcore/mutes/{id}` - Unmuter un utilisateur

**Reports**
- `GET /api/socialcore/reports` - Lister les signalements (admin)
- `POST /api/socialcore/reports` - Signaler du contenu
- `PUT /api/socialcore/reports/{id}` - Traiter un signalement (admin)

#### Événements Émis

- `ContentLiked` / `ContentUnliked`
- `CommentCreated` / `CommentUpdated` / `CommentDeleted`
- `UserFollowed` / `UserUnfollowed`
- `UserMuted` / `UserUnmuted`
- `ContentReported` / `ReportReviewed`

#### Configuration par Défaut

```php
'modules' => [
    'like' => ['enabled' => true],
    'comment' => ['enabled' => true, 'max_depth' => 3],
    'follow' => ['enabled' => true, 'mutual_follow' => true],
    'mute' => ['enabled' => true],
    'report' => ['enabled' => true, 'auto_hide_threshold' => 5],
],
'routes' => [
    'prefix' => 'socialcore',
    'middleware' => ['web'],
    'enabled' => true,
],
'api_routes' => [
    'prefix' => 'api/socialcore',
    'middleware' => ['api'],
    'enabled' => true,
],
```

#### Prérequis

- PHP 8.1 ou supérieur
- Laravel 10.0 ou supérieur
- Extensions PHP : PDO, JSON, MBString, OpenSSL, Tokenizer, XML
- Base de données : MySQL 8.0+ ou PostgreSQL 13+
- Composer 2.0+

#### Installation

```bash
composer require socialcore/socialcorev2
php artisan vendor:publish --provider="SocialCorev2\SocialCoreServiceProvider"
php artisan migrate
```

#### Migration depuis v1.x

- Nouvelle architecture modulaire
- API REST complètement refaite
- Nouveaux modules Mute et Report
- Configuration centralisée
- Performances améliorées
- Sécurité renforcée

### Notes de Migration

⚠️ **Breaking Changes depuis v1.x :**

1. **Namespace changé** : `SocialCore\` → `SocialCorev2\`
2. **Configuration** : Nouveau fichier `config/socialcore.php`
3. **Tables** : Nouveau préfixe `social_` pour toutes les tables
4. **API** : Endpoints complètement refaits
5. **Traits** : Nouveaux noms et méthodes

### Remerciements

- Équipe de développement SocialCore
- Contributeurs de la communauté
- Testeurs beta
- Utilisateurs pour leurs retours

---

## Légende

- 🎉 Nouvelle fonctionnalité majeure
- ✨ Nouvelle fonctionnalité mineure
- 🔧 Amélioration
- 🐛 Correction de bug
- 🔒 Sécurité
- 📚 Documentation
- 🗑️ Dépréciation
- ⚠️ Breaking change

---

Pour plus d'informations sur une version spécifique, consultez les [releases GitHub](https://github.com/socialcore/socialcorev2/releases).