#!/bin/bash

# WordPress Theme Local Deployment Script for Local WP
# Deploys to Local WP site: styleguide1

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
PURPLE='\033[0;35m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

# Configuration
THEME_NAME="karmamoving"
LOCAL_WP_SITE="styleguide1"
LOCAL_WP_PATH="$HOME/Local Sites/$LOCAL_WP_SITE/app/public"
THEME_PATH="$LOCAL_WP_PATH/wp-content/themes/$THEME_NAME"

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_header() {
    echo -e "\n${PURPLE}================================================${NC}"
    echo -e "${PURPLE}  Local WP Theme Deployment${NC}"
    echo -e "${PURPLE}  Site: $LOCAL_WP_SITE${NC}"
    echo -e "${PURPLE}  Theme: $THEME_NAME${NC}"
    echo -e "${PURPLE}================================================${NC}\n"
}

# Function to check if Local WP site exists
check_local_wp() {
    if [ ! -d "$LOCAL_WP_PATH" ]; then
        print_error "Local WP site '$LOCAL_WP_SITE' not found at: $LOCAL_WP_PATH"
        print_status "Available Local WP sites:"
        ls -1 "$HOME/Local Sites/" 2>/dev/null | grep -v ".DS_Store" || echo "  No sites found"
        exit 1
    fi
    
    print_success "Local WP site found: $LOCAL_WP_PATH"
}

# Function to run production build
run_production_build() {
    print_status "Running production build..."
    
    # Check if package.json exists
    if [ ! -f "package.json" ]; then
        print_warning "package.json not found. Skipping npm build."
        return 0
    fi
    
    # Install dependencies if needed
    if [ ! -d "node_modules" ]; then
        print_status "Installing npm dependencies..."
        npm install
    fi
    
    # Run production build
    print_status "Building production assets..."
    npm run prod 2>/dev/null || npm run build 2>/dev/null || {
        print_warning "No 'prod' or 'build' script found in package.json"
        print_status "Continuing without build step..."
    }
}

# Function to verify required files
verify_files() {
    print_status "Verifying theme files..."
    
    local required_files=("style.css" "index.php" "functions.php")
    local missing_files=()
    
    for file in "${required_files[@]}"; do
        if [ ! -f "$file" ]; then
            missing_files+=("$file")
        fi
    done
    
    if [ ${#missing_files[@]} -gt 0 ]; then
        print_error "Missing required WordPress theme files:"
        for file in "${missing_files[@]}"; do
            echo "  - $file"
        done
        exit 1
    fi
    
    print_success "All required theme files present"
}

# Function to deploy theme
deploy_theme() {
    print_status "Deploying theme to Local WP..."
    
    # Create themes directory if it doesn't exist
    mkdir -p "$LOCAL_WP_PATH/wp-content/themes"
    
    # Remove existing theme directory
    if [ -d "$THEME_PATH" ]; then
        print_status "Removing existing theme directory..."
        rm -rf "$THEME_PATH"
    fi
    
    # Create new theme directory
    mkdir -p "$THEME_PATH"
    
    print_status "Copying theme files..."
    
    # Copy all files except development files (keeping vendor/ for Composer dependencies)
    rsync -av --progress \
        --exclude='gulpfile.js' \
        --exclude='package.json' \
        --exclude='package-lock.json' \
        --exclude='tailwind.config.js' \
        --exclude='config.js' \
        --exclude='composer.json' \
        --exclude='composer.lock' \
        --exclude='README.md' \
        --exclude='deploy.sh' \
        --exclude='deploy-local.sh' \
        --exclude='.gitignore' \
        --exclude='CHANGELOG.md' \
        --exclude='scss/' \
        --exclude='node_modules/' \
        --exclude='.git/' \
        --exclude='.vscode/' \
        --exclude='.idea/' \
        ./ "$THEME_PATH/"
    
    if [ $? -eq 0 ]; then
        print_success "Theme deployed successfully!"
        print_status "Theme location: $THEME_PATH"
        print_status ""
        print_status "Next steps:"
        print_status "1. Open your Local WP site in the browser"
        print_status "2. Go to WordPress Admin > Appearance > Themes"
        print_status "3. Activate the '$THEME_NAME' theme"
    else
        print_error "Failed to deploy theme"
        exit 1
    fi
}

# Function to show deployment info
show_info() {
    print_header
    print_status "Deployment Configuration:"
    echo -e "  ${CYAN}Local WP Site:${NC} $LOCAL_WP_SITE"
    echo -e "  ${CYAN}WordPress Path:${NC} $LOCAL_WP_PATH"
    echo -e "  ${CYAN}Theme Name:${NC} $THEME_NAME"
    echo -e "  ${CYAN}Theme Path:${NC} $THEME_PATH"
    echo -e "  ${CYAN}Source Path:${NC} $(pwd)"
    echo ""
}

# Main function
main() {
    show_info
    
    # Ask for confirmation
    echo -e "${YELLOW}Deploy theme to Local WP? (y/N):${NC} "
    read -r confirmation
    
    if [[ ! $confirmation =~ ^[Yy]$ ]]; then
        print_status "Deployment cancelled"
        exit 0
    fi
    
    # Run deployment steps
    check_local_wp
    verify_files
    run_production_build
    deploy_theme
    
    print_success "Local deployment completed successfully!"
}

# Help function
show_help() {
    echo -e "${CYAN}Local WP Theme Deployment Script${NC}"
    echo ""
    echo "Usage: ./deploy-local.sh [OPTIONS]"
    echo ""
    echo "Options:"
    echo "  -h, --help     Show this help message"
    echo "  -i, --info     Show deployment configuration"
    echo "  -b, --build    Run production build only"
    echo ""
    echo "Configuration:"
    echo "  LOCAL_WP_SITE: $LOCAL_WP_SITE"
    echo "  THEME_NAME: $THEME_NAME"
    echo ""
}

# Handle command line arguments
case "${1:-}" in
    -h|--help)
        show_help
        exit 0
        ;;
    -i|--info)
        show_info
        exit 0
        ;;
    -b|--build)
        print_header
        run_production_build
        exit 0
        ;;
    "")
        main
        ;;
    *)
        print_error "Unknown option: $1"
        show_help
        exit 1
        ;;
esac