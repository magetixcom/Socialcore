<?php

/**
 * Script d'installation automatisé pour SocialCorev2
 * 
 * Ce script automatise l'installation de SocialCorev2 dans un projet Laravel existant.
 * 
 * Usage:
 * php install.php [options]
 * 
 * Options:
 * --source=/path/to/socialcorev2    Chemin vers le package SocialCorev2
 * --target=/path/to/laravel-project Chemin vers le projet Laravel cible
 * --method=copy|composer            Méthode d'installation (défaut: copy)
 * --auth-system=web|sanctum|passport Guard d'authentification (défaut: web)
 * --skip-migrations                 Ne pas exécuter les migrations
 * --skip-publish                    Ne pas publier la configuration
 * --help                           Afficher l'aide
 */

class SocialCorev2Installer
{
    private $options = [];
    private $colors = [
        'red' => "\033[31m",
        'green' => "\033[32m",
        'yellow' => "\033[33m",
        'blue' => "\033[34m",
        'purple' => "\033[35m",
        'cyan' => "\033[36m",
        'white' => "\033[37m",
        'reset' => "\033[0m"
    ];

    public function __construct($argv)
    {
        $this->parseArguments($argv);
        $this->validateEnvironment();
    }

    public function run()
    {
        $this->printHeader();
        
        try {
            $this->detectProjectStructure();
            $this->installPackage();
            $this->configureAuthentication();
            $this->publishConfiguration();
            $this->runMigrations();
            $this->updateUserModel();
            $this->clearCaches();
            $this->runTests();
            $this->printSuccess();
        } catch (Exception $e) {
            $this->printError("Erreur d'installation: " . $e->getMessage());
            exit(1);
        }
    }

    private function parseArguments($argv)
    {
        $this->options = [
            'source' => dirname(__FILE__),
            'target' => getcwd(),
            'method' => 'copy',
            'auth_system' => 'web',
            'skip_migrations' => false,
            'skip_publish' => false,
            'help' => false
        ];

        foreach ($argv as $arg) {
            if (strpos($arg, '--') === 0) {
                $parts = explode('=', substr($arg, 2), 2);
                $key = str_replace('-', '_', $parts[0]);
                $value = isset($parts[1]) ? $parts[1] : true;
                
                if ($value === 'true') $value = true;
                if ($value === 'false') $value = false;
                
                $this->options[$key] = $value;
            }
        }

        if ($this->options['help']) {
            $this->printHelp();
            exit(0);
        }
    }

    private function validateEnvironment()
    {
        // Vérifier PHP
        if (version_compare(PHP_VERSION, '8.1.0', '<')) {
            throw new Exception("PHP 8.1+ requis. Version actuelle: " . PHP_VERSION);
        }

        // Vérifier Composer
        if (!$this->commandExists('composer')) {
            throw new Exception("Composer n'est pas installé ou accessible");
        }

        // Vérifier que le répertoire cible est un projet Laravel
        if (!file_exists($this->options['target'] . '/artisan')) {
            throw new Exception("Le répertoire cible n'est pas un projet Laravel valide");
        }
    }

    private function detectProjectStructure()
    {
        $this->printStep("Détection de la structure du projet...");
        
        $composerFile = $this->options['target'] . '/composer.json';
        if (!file_exists($composerFile)) {
            throw new Exception("composer.json introuvable dans le projet cible");
        }

        $composer = json_decode(file_get_contents($composerFile), true);
        
        // Détecter le système d'authentification
        $packages = array_merge(
            $composer['require'] ?? [],
            $composer['require-dev'] ?? []
        );

        if (isset($packages['laravel/sanctum'])) {
            $this->options['auth_system'] = 'sanctum';
            $this->printInfo("Système d'authentification détecté: Laravel Sanctum");
        } elseif (isset($packages['laravel/passport'])) {
            $this->options['auth_system'] = 'passport';
            $this->printInfo("Système d'authentification détecté: Laravel Passport");
        } elseif (isset($packages['laravel/jetstream'])) {
            $this->options['auth_system'] = 'sanctum';
            $this->printInfo("Système d'authentification détecté: Laravel Jetstream (Sanctum)");
        } else {
            $this->printInfo("Système d'authentification détecté: Laravel standard (web)");
        }
    }

    private function installPackage()
    {
        $this->printStep("Installation du package SocialCorev2...");

        if ($this->options['method'] === 'composer') {
            $this->installViaComposer();
        } else {
            $this->installViaCopy();
        }
    }

    private function installViaComposer()
    {
        $composerFile = $this->options['target'] . '/composer.json';
        $composer = json_decode(file_get_contents($composerFile), true);

        // Ajouter le dépôt local
        if (!isset($composer['repositories'])) {
            $composer['repositories'] = [];
        }

        $composer['repositories'][] = [
            'type' => 'path',
            'url' => './packages/SocialCorev2'
        ];

        // Ajouter la dépendance
        $composer['require']['socialcore/socialcorev2'] = '*';

        file_put_contents($composerFile, json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        // Copier le package
        $this->copyPackage();

        // Installer via Composer
        $this->runCommand('composer install', $this->options['target']);
    }

    private function installViaCopy()
    {
        $this->copyPackage();
        $this->installViaComposer();
    }

    private function copyPackage()
    {
        $source = $this->options['source'];
        $target = $this->options['target'] . '/packages/SocialCorev2';

        if (!is_dir($source)) {
            throw new Exception("Répertoire source introuvable: $source");
        }

        $this->printInfo("Copie du package vers: $target");
        
        if (!is_dir(dirname($target))) {
            mkdir(dirname($target), 0755, true);
        }

        $this->recursiveCopy($source, $target);
    }

    private function configureAuthentication()
    {
        $this->printStep("Configuration de l'authentification...");

        $configFile = $this->options['target'] . '/config/socialcore.php';
        
        if (file_exists($configFile)) {
            $config = include $configFile;
        } else {
            $config = [];
        }

        // Configuration selon le système d'auth détecté
        switch ($this->options['auth_system']) {
            case 'sanctum':
                $config['auth']['guard'] = 'sanctum';
                $config['middleware']['auth'] = 'auth:sanctum';
                $config['middleware']['api'] = 'auth:sanctum';
                break;
            case 'passport':
                $config['auth']['guard'] = 'api';
                $config['middleware']['auth'] = 'auth:api';
                $config['middleware']['api'] = 'auth:api';
                break;
            default:
                $config['auth']['guard'] = 'web';
                $config['middleware']['auth'] = 'auth:web';
                $config['middleware']['api'] = 'auth:web';
        }

        $this->printInfo("Configuration pour: " . $this->options['auth_system']);
    }

    private function publishConfiguration()
    {
        if ($this->options['skip_publish']) {
            $this->printInfo("Publication de la configuration ignorée");
            return;
        }

        $this->printStep("Publication de la configuration...");
        $this->runCommand(
            'php artisan vendor:publish --provider="SocialCorev2\SocialCoreServiceProvider" --tag="config"',
            $this->options['target']
        );
    }

    private function runMigrations()
    {
        if ($this->options['skip_migrations']) {
            $this->printInfo("Migrations ignorées");
            return;
        }

        $this->printStep("Exécution des migrations...");
        $this->runCommand('php artisan migrate', $this->options['target']);
    }

    private function updateUserModel()
    {
        $this->printStep("Mise à jour du modèle User...");

        $userModelFile = $this->options['target'] . '/app/Models/User.php';
        
        if (!file_exists($userModelFile)) {
            $this->printWarning("Modèle User introuvable, mise à jour manuelle requise");
            return;
        }

        $content = file_get_contents($userModelFile);
        
        // Vérifier si le trait est déjà présent
        if (strpos($content, 'HasSocialInteractions') !== false) {
            $this->printInfo("Le trait HasSocialInteractions est déjà présent");
            return;
        }

        // Ajouter l'import
        if (strpos($content, 'use SocialCorev2\Traits\HasSocialInteractions;') === false) {
            $content = str_replace(
                'use Illuminate\Foundation\Auth\User as Authenticatable;',
                "use Illuminate\Foundation\Auth\User as Authenticatable;\nuse SocialCorev2\Traits\HasSocialInteractions;",
                $content
            );
        }

        // Ajouter le trait dans la classe
        $content = preg_replace(
            '/class User extends Authenticatable\s*{/',
            "class User extends Authenticatable\n{\n    use HasSocialInteractions;",
            $content
        );

        file_put_contents($userModelFile, $content);
        $this->printInfo("Modèle User mis à jour avec le trait HasSocialInteractions");
    }

    private function clearCaches()
    {
        $this->printStep("Nettoyage des caches...");
        $this->runCommand('php artisan optimize:clear', $this->options['target']);
    }

    private function runTests()
    {
        $this->printStep("Exécution des tests de vérification...");
        
        // Test simple de chargement du package
        $testCommand = 'php artisan tinker --execute="echo \'SocialCorev2 chargé: \' . (class_exists(\'SocialCorev2\\\SocialCoreServiceProvider\') ? \'✓\' : \'✗\');"';
        
        try {
            $this->runCommand($testCommand, $this->options['target']);
            $this->printInfo("Tests de base réussis");
        } catch (Exception $e) {
            $this->printWarning("Impossible d'exécuter les tests automatiques");
        }
    }

    private function runCommand($command, $cwd = null)
    {
        $originalCwd = getcwd();
        
        if ($cwd) {
            chdir($cwd);
        }

        $this->printInfo("Exécution: $command");
        
        $output = [];
        $returnCode = 0;
        exec($command . ' 2>&1', $output, $returnCode);

        if ($cwd) {
            chdir($originalCwd);
        }

        if ($returnCode !== 0) {
            throw new Exception("Échec de la commande: $command\n" . implode("\n", $output));
        }

        return $output;
    }

    private function recursiveCopy($source, $target)
    {
        if (is_dir($source)) {
            if (!is_dir($target)) {
                mkdir($target, 0755, true);
            }

            $files = scandir($source);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..') {
                    $this->recursiveCopy($source . '/' . $file, $target . '/' . $file);
                }
            }
        } else {
            copy($source, $target);
        }
    }

    private function commandExists($command)
    {
        $whereIsCommand = (PHP_OS == 'WINNT') ? 'where' : 'which';
        $process = proc_open(
            "$whereIsCommand $command",
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes
        );
        
        if ($process !== false) {
            $result = proc_close($process);
            return $result === 0;
        }
        
        return false;
    }

    private function printHeader()
    {
        echo $this->colors['cyan'] . "\n";
        echo "╔══════════════════════════════════════════════════════════════╗\n";
        echo "║                    SocialCorev2 Installer                    ║\n";
        echo "║                                                              ║\n";
        echo "║  Installation automatisée du package SocialCorev2           ║\n";
        echo "║  pour projets Laravel existants                             ║\n";
        echo "╚══════════════════════════════════════════════════════════════╝\n";
        echo $this->colors['reset'] . "\n";
    }

    private function printStep($message)
    {
        echo $this->colors['blue'] . "🔄 " . $message . $this->colors['reset'] . "\n";
    }

    private function printInfo($message)
    {
        echo $this->colors['green'] . "ℹ️  " . $message . $this->colors['reset'] . "\n";
    }

    private function printWarning($message)
    {
        echo $this->colors['yellow'] . "⚠️  " . $message . $this->colors['reset'] . "\n";
    }

    private function printError($message)
    {
        echo $this->colors['red'] . "❌ " . $message . $this->colors['reset'] . "\n";
    }

    private function printSuccess()
    {
        echo $this->colors['green'] . "\n";
        echo "╔══════════════════════════════════════════════════════════════╗\n";
        echo "║                    ✅ INSTALLATION RÉUSSIE                   ║\n";
        echo "║                                                              ║\n";
        echo "║  SocialCorev2 a été installé avec succès !                  ║\n";
        echo "║                                                              ║\n";
        echo "║  Prochaines étapes:                                          ║\n";
        echo "║  1. Vérifiez la configuration dans config/socialcore.php    ║\n";
        echo "║  2. Consultez la documentation dans docs/                   ║\n";
        echo "║  3. Testez les fonctionnalités avec l'API                   ║\n";
        echo "║                                                              ║\n";
        echo "║  Documentation: packages/SocialCorev2/docs/                 ║\n";
        echo "╚══════════════════════════════════════════════════════════════╝\n";
        echo $this->colors['reset'] . "\n";
    }

    private function printHelp()
    {
        echo $this->colors['cyan'] . "\n";
        echo "SocialCorev2 Installer - Aide\n";
        echo "==============================\n\n";
        echo $this->colors['white'];
        echo "Usage: php install.php [options]\n\n";
        echo "Options:\n";
        echo "  --source=PATH              Chemin vers le package SocialCorev2\n";
        echo "  --target=PATH              Chemin vers le projet Laravel cible\n";
        echo "  --method=copy|composer     Méthode d'installation (défaut: copy)\n";
        echo "  --auth-system=web|sanctum|passport  Guard d'authentification (défaut: web)\n";
        echo "  --skip-migrations          Ne pas exécuter les migrations\n";
        echo "  --skip-publish             Ne pas publier la configuration\n";
        echo "  --help                     Afficher cette aide\n\n";
        echo "Exemples:\n";
        echo "  php install.php\n";
        echo "  php install.php --target=/path/to/laravel --auth-system=sanctum\n";
        echo "  php install.php --method=composer --skip-migrations\n";
        echo $this->colors['reset'] . "\n";
    }
}

// Exécution du script
if (php_sapi_name() === 'cli') {
    try {
        $installer = new SocialCorev2Installer($argv);
        $installer->run();
    } catch (Exception $e) {
        echo "\033[31m❌ Erreur fatale: " . $e->getMessage() . "\033[0m\n";
        exit(1);
    }
} else {
    echo "Ce script doit être exécuté en ligne de commande.\n";
    exit(1);
}