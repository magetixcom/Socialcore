#!/bin/bash

# Script d'installation SocialCorev2 pour Linux/Mac
# Usage: ./install.sh [target_directory] [auth_system]

# Configuration par défaut
SOURCE_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
TARGET_DIR="${1:-$(pwd)}"
AUTH_SYSTEM="${2:-web}"

# Couleurs
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

# Fonction d'affichage
print_header() {
    echo -e "${CYAN}"
    echo "╔══════════════════════════════════════════════════════════════╗"
    echo "║                    SocialCorev2 Installer                    ║"
    echo "║                     Version Linux/Mac                       ║"
    echo "╚══════════════════════════════════════════════════════════════╝"
    echo -e "${NC}"
}

print_step() {
    echo -e "${BLUE}🔄 $1${NC}"
}

print_success() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

# Vérification des prérequis
check_requirements() {
    print_step "Vérification des prérequis..."
    
    # Vérifier PHP
    if ! command -v php &> /dev/null; then
        print_error "PHP n'est pas installé ou accessible"
        exit 1
    fi
    
    # Vérifier la version PHP
    PHP_VERSION=$(php -r "echo PHP_VERSION;")
    if ! php -r "exit(version_compare(PHP_VERSION, '8.1.0', '>=') ? 0 : 1);"; then
        print_error "PHP 8.1+ requis. Version actuelle: $PHP_VERSION"
        exit 1
    fi
    
    # Vérifier Composer
    if ! command -v composer &> /dev/null; then
        print_error "Composer n'est pas installé ou accessible"
        exit 1
    fi
    
    # Vérifier le projet Laravel
    if [ ! -f "$TARGET_DIR/artisan" ]; then
        print_error "Le répertoire cible n'est pas un projet Laravel valide"
        print_error "Répertoire: $TARGET_DIR"
        exit 1
    fi
    
    print_success "Environnement validé"
}

# Affichage des informations
show_info() {
    echo "📁 Répertoire source: $SOURCE_DIR"
    echo "📁 Répertoire cible: $TARGET_DIR"
    echo "🔐 Système d'auth: $AUTH_SYSTEM"
    echo
}

# Installation
install_package() {
    print_step "Lancement de l'installation..."
    
    php "$SOURCE_DIR/install.php" \
        --source="$SOURCE_DIR" \
        --target="$TARGET_DIR" \
        --auth-system="$AUTH_SYSTEM"
    
    if [ $? -ne 0 ]; then
        print_error "Erreur lors de l'installation"
        exit 1
    fi
}

# Affichage du succès
show_success() {
    echo -e "${GREEN}"
    echo "╔══════════════════════════════════════════════════════════════╗"
    echo "║                    ✅ INSTALLATION RÉUSSIE                   ║"
    echo "║                                                              ║"
    echo "║  SocialCorev2 a été installé avec succès !                  ║"
    echo "║                                                              ║"
    echo "║  Prochaines étapes:                                          ║"
    echo "║  1. Vérifiez la configuration dans config/socialcore.php    ║"
    echo "║  2. Consultez la documentation dans docs/                   ║"
    echo "║  3. Testez les fonctionnalités avec l'API                   ║"
    echo "╚══════════════════════════════════════════════════════════════╝"
    echo -e "${NC}"
}

# Affichage de l'aide
show_help() {
    echo "SocialCorev2 Installer - Aide"
    echo "=============================="
    echo
    echo "Usage: $0 [target_directory] [auth_system]"
    echo
    echo "Arguments:"
    echo "  target_directory    Chemin vers le projet Laravel cible (défaut: répertoire courant)"
    echo "  auth_system         Système d'authentification: web|sanctum|passport (défaut: web)"
    echo
    echo "Exemples:"
    echo "  $0"
    echo "  $0 /path/to/laravel sanctum"
    echo "  $0 ../my-project passport"
    echo
    echo "Options avancées:"
    echo "  Pour des options avancées, utilisez directement:"
    echo "  php install.php --help"
}

# Traitement des arguments
case "$1" in
    -h|--help|help)
        show_help
        exit 0
        ;;
esac

# Exécution principale
main() {
    print_header
    check_requirements
    show_info
    install_package
    show_success
}

# Rendre le script exécutable s'il ne l'est pas
if [ ! -x "$0" ]; then
    chmod +x "$0"
fi

# Exécution
main "$@"