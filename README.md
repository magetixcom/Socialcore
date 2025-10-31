# SocialCore v2

Un package Laravel moderne et complet pour ajouter des fonctionnalités sociales avancées à votre application.

## 🚀 Fonctionnalités

### Modules Principaux
- **👍 Likes** - Système de likes/dislikes avec types personnalisables
- **💬 Commentaires** - Commentaires hiérarchiques avec réponses
- **👥 Suivis** - Système de followers/following avec demandes d'approbation
- **🔇 Mutes** - Mise en sourdine d'utilisateurs, mots-clés et hashtags
- **🚨 Signalements** - Système de modération et signalements

### Fonctionnalités Avancées
- **🔐 Authentification** - Intégration avec Laravel Sanctum
- **🛡️ Autorisations** - Policies Laravel pour chaque module
- **⚡ Performance** - Optimisé avec mise en cache et requêtes efficaces
- **🎨 Interface de Test** - Page de test intégrée pour développement
- **📊 Analytics** - Statistiques et métriques détaillées
- **🔄 Events** - Système d'événements Laravel complet
- **📱 API REST** - API complète pour applications mobiles

## 📋 Prérequis

- PHP 8.1+
- Laravel 10.0+
- MySQL 8.0+ ou PostgreSQL 13+
- Laravel Sanctum (recommandé)

## 🛠️ Installation

### 1. Installation via Composer

```bash
composer require socialcore/socialcorev2
```

### 2. Publication des Assets

```bash
# Publier la configuration
php artisan vendor:publish --provider="SocialCorev2\SocialCoreServiceProvider" --tag="config"

# Publier les migrations
php artisan vendor:publish --provider="SocialCorev2\SocialCoreServiceProvider" --tag="migrations"

# Publier les seeders (optionnel)
php artisan vendor:publish --provider="SocialCorev2\SocialCoreServiceProvider" --tag="seeders"
```

### 3. Configuration de la Base de Données

```bash
# Exécuter les migrations
php artisan migrate

# Optionnel : Générer des données de test
php artisan db:seed --class=SocialCoreSeeder
```

### 4. Configuration

Modifiez le fichier `config/socialcore.php` selon vos besoins :

```php
return [
    // Activer/désactiver les modules
    'modules' => [
        'like' => ['enabled' => true],
        'comment' => ['enabled' => true],
        'follow' => ['enabled' => true],
        'mute' => ['enabled' => true],
        'report' => ['enabled' => true],
    ],
    
    // Configuration des routes
    'routes' => [
        'prefix' => 'socialcore',
        'middleware' => ['web'],
        'enabled' => true,
    ],
    
    // Page de test (développement uniquement)
    'testing' => [
        'enabled' => env('SOCIALCORE_TESTING_ENABLED', false),
        'only_local' => true,
    ],
];
```

## 🎯 Utilisation Rapide

### Ajouter des Traits aux Modèles

```php
use SocialCorev2\Traits\Likeable;
use SocialCorev2\Traits\Commentable;
use SocialCorev2\Traits\Followable;

class Post extends Model
{
    use Likeable, Commentable;
}

class User extends Model
{
    use Followable;
}
```

### Utilisation des Fonctionnalités

```php
// Likes
$post = Post::find(1);
$user = auth()->user();

$post->like($user);
$post->unlike($user);
$likesCount = $post->likes()->count();

// Commentaires
$comment = $post->comment($user, 'Super article !');
$reply = $comment->reply($user, 'Merci !');

// Suivis
$userToFollow = User::find(2);
$user->follow($userToFollow);
$user->unfollow($userToFollow);

// Mutes
$user->mute($userToFollow);
$user->muteKeyword('spam');

// Signalements
$post->report($user, 'Contenu inapproprié', 'spam');
```

## 🔧 API REST

### Endpoints Principaux

```bash
# Likes
POST   /api/socialcore/likes/{type}/{id}/toggle
GET    /api/socialcore/likes/{type}/{id}

# Commentaires
GET    /api/socialcore/comments/{type}/{id}
POST   /api/socialcore/comments/{type}/{id}
PUT    /api/socialcore/comments/{id}
DELETE /api/socialcore/comments/{id}

# Suivis
POST   /api/socialcore/follows/{user}/toggle
GET    /api/socialcore/follows/followers
GET    /api/socialcore/follows/following

# Mutes
POST   /api/socialcore/mutes/{user}/toggle
GET    /api/socialcore/mutes
POST   /api/socialcore/mutes/keyword

# Signalements
POST   /api/socialcore/reports
GET    /api/socialcore/reports
PUT    /api/socialcore/reports/{id}/resolve
```

### Authentification API

```php
// Dans votre middleware API
'middleware' => ['api', 'auth:sanctum']
```

## 🧪 Tests et Développement

### Page de Test

Activez la page de test en développement :

```bash
# Dans votre .env
SOCIALCORE_TESTING_ENABLED=true
```

Accédez à : `http://votre-app.local/socialcore/test`

### Commandes Artisan

```bash
# Installation complète
php artisan socialcore:install

# Génération de données de test
php artisan db:seed --class=SocialCoreSeeder

# Nettoyage des données
php artisan socialcore:cleanup
```

## 📊 Monitoring et Analytics

### Métriques Disponibles

```php
use SocialCorev2\Analytics\SocialAnalytics;

$analytics = new SocialAnalytics();

// Statistiques globales
$stats = $analytics->getGlobalStats();

// Statistiques par utilisateur
$userStats = $analytics->getUserStats($user);

// Tendances
$trends = $analytics->getTrends('last_week');
```

## 🔒 Sécurité

### Policies Intégrées

Le package inclut des policies Laravel pour chaque module :

- `CommentPolicy` - Gestion des autorisations de commentaires
- `LikePolicy` - Contrôle des likes/dislikes
- `FollowPolicy` - Gestion des suivis
- `MutePolicy` - Autorisations de mise en sourdine
- `ReportPolicy` - Gestion des signalements

### Rate Limiting

```php
// Configuration dans config/socialcore.php
'rate_limiting' => [
    'enabled' => true,
    'likes_per_minute' => 10,
    'comments_per_minute' => 5,
    'follows_per_hour' => 50,
]
```

## 🎨 Personnalisation

### Vues Personnalisées

```bash
# Publier les vues
php artisan vendor:publish --provider="SocialCorev2\SocialCoreServiceProvider" --tag="views"
```

### Modèles Personnalisés

```php
// Dans un ServiceProvider
use SocialCorev2\Models\Like;

Like::setCustomModel(App\Models\CustomLike::class);
```

### Events Personnalisés

```php
// Écouter les événements
Event::listen('socialcore.like.created', function ($like) {
    // Votre logique personnalisée
});
```

## 📚 Documentation Avancée

### Structure des Tables

```sql
-- Likes
social_likes (id, user_id, likeable_type, likeable_id, type, created_at)

-- Commentaires
social_comments (id, user_id, commentable_type, commentable_id, content, parent_id, status, created_at)

-- Suivis
social_follows (id, follower_id, following_id, status, created_at)

-- Mutes
social_mutes (id, user_id, muted_type, muted_id, reason, expires_at, created_at)

-- Signalements
social_reports (id, reporter_id, reportable_type, reportable_id, category, reason, status, created_at)
```

### Configuration Avancée

```php
// config/socialcore.php
return [
    'database' => [
        'table_prefix' => 'social_',
        'user_table' => 'users',
    ],
    
    'cache' => [
        'enabled' => true,
        'ttl' => 3600,
        'prefix' => 'socialcore:',
    ],
    
    'notifications' => [
        'enabled' => true,
        'channels' => ['database', 'broadcast'],
    ],
];
```

## 🤝 Contribution

1. Fork le projet
2. Créez une branche feature (`git checkout -b feature/nouvelle-fonctionnalite`)
3. Committez vos changements (`git commit -am 'Ajout nouvelle fonctionnalité'`)
4. Push vers la branche (`git push origin feature/nouvelle-fonctionnalite`)
5. Créez une Pull Request

## 📝 Changelog

### v2.0.0
- ✨ Refonte complète de l'architecture
- 🚀 Amélioration des performances
- 🔒 Sécurité renforcée
- 📱 API REST complète
- 🧪 Page de test intégrée

## 📄 Licence

Ce package est open-source sous licence MIT.

## 🆘 Support

- 📧 Email : support@socialcore.dev
- 💬 Discord : [SocialCore Community](https://discord.gg/socialcore)
- 📖 Documentation : [docs.socialcore.dev](https://docs.socialcore.dev)
- 🐛 Issues : [GitHub Issues](https://github.com/socialcore/socialcorev2/issues)

## 🙏 Remerciements

Merci à tous les contributeurs qui ont rendu ce projet possible !

---

**SocialCore v2** - Transformez votre application Laravel en plateforme sociale moderne ! 🚀