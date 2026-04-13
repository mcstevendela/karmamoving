#!/bin/bash

# WordPress Theme Deployment Script
# Supports multi-server deployment with production optimization

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
PURPLE='\033[0;35m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

# Configuration
THEME_NAME="karmamoving-moving-theme"
LOCAL_PATH=$(pwd)

# Multi-server configuration
# Add your servers here in the format "user@host:/path/to/theme"
SERVERS=(
  # "user@example.com:/var/www/html/wp-content/themes/your-theme"
  # "user2@example2.com:/var/www/html/wp-content/themes/your-theme"
)

# Production files to remove (development files)
DEV_FILES_TO_REMOVE=(
  "gulpfile.js"
  "package.json"
  "package-lock.json"
  "tailwind.config.js"
  "config.js"
  "composer.json"
  "composer.lock"
  "README.md"
  "deploy.sh"
  ".gitignore"
  "CHANGELOG.md"
  "scss/"
  "node_modules/"
  "vendor/"
  ".git/"
  ".vscode/"
  ".idea/"
)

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
    echo -e "${PURPLE}  WordPress Theme Deployment Script${NC}"
    echo -e "${PURPLE}  Theme: $THEME_NAME${NC}"
    echo -e "${PURPLE}================================================${NC}\n"
}

# Function to check if servers are configured
check_server_config() {
    if [ "$USE_LOCAL_DEPLOYMENT" = true ]; then
        print_status "Using local deployment mode"
        return 0
    fi
    
    if [ ${#SERVERS[@]} -eq 0 ]; then
        print_warning "No servers configured in deploy.sh"
        print_status "Please edit deploy.sh and add your server details to the SERVERS array"
        print_status "Example: SERVERS=(\"user@example.com:/path/to/theme\")"
        print_status "Or set USE_LOCAL_DEPLOYMENT=true for local deployment"
        exit 1
    fi
}

# Function to run production build
run_production_build() {
    print_status "Running production build..."
    
    # Install dependencies if needed
    if [ ! -d "node_modules" ]; then
        print_status "Installing npm dependencies..."
        npm install
    fi
    
    # Run production build
    print_status "Building production assets..."
    npm run prod
    
    if [ $? -eq 0 ]; then
        print_success "Production build completed successfully"
    else
        print_error "Production build failed"
        exit 1
    fi
}

# Function to deploy to a single server
deploy_to_server() {
    local server=$1
    print_status "Deploying to: $server"
    
    # Extract user, host, and path
    local user_host=$(echo $server | cut -d':' -f1)
    local remote_path=$(echo $server | cut -d':' -f2)
    
    # Git operations on remote server
    print_status "Performing git operations on $user_host..."
    ssh $user_host << EOF
        cd $remote_path
        echo "Current directory: \$(pwd)"
        echo "Resetting to HEAD~2 and pulling latest changes..."
        git reset --hard HEAD~2
        git pull origin main
        echo "Git operations completed"
EOF
    
    if [ $? -eq 0 ]; then
        print_success "Git operations completed on $user_host"
    else
        print_error "Git operations failed on $user_host"
        return 1
    fi
    
    # Clean up development files on remote server
    print_status "Cleaning up development files on $user_host..."
    for file in "${DEV_FILES_TO_REMOVE[@]}"; do
        ssh $user_host "cd $remote_path && rm -rf $file" 2>/dev/null
    done
    
    # Verify CSS and JS files exist
    print_status "Verifying production files on $user_host..."
    ssh $user_host << EOF
        cd $remote_path
        if [ -f "css/bundle.css" ] && [ -f "css/aos.css" ] && [ -f "js/bundle.js" ]; then
            echo "✓ All required files present"
        else
            echo "✗ Missing required files"
            ls -la css/ js/ 2>/dev/null || echo "CSS/JS directories not found"
        fi
EOF
    
    print_success "Deployment to $server completed"
}

# Function to verify local files before deployment
verify_local_files() {
    print_status "Verifying local files..."
    
    local missing_files=()
    
    if [ ! -f "css/bundle.css" ]; then
        missing_files+=("css/bundle.css")
    fi
    
    if [ ! -f "css/aos.css" ]; then
        missing_files+=("css/aos.css")
    fi
    
    if [ ! -f "js/bundle.js" ]; then
        missing_files+=("js/bundle.js")
    fi
    
    if [ ${#missing_files[@]} -gt 0 ]; then
        print_error "Missing required files:"
        for file in "${missing_files[@]}"; do
            echo "  - $file"
        done
        print_status "Run 'npm run prod' to build missing files"
        exit 1
    fi
    
    print_success "All required files present locally"
}

# Function to show deployment summary
show_summary() {
    print_header
    print_status "Deployment Summary:"
    echo -e "  ${CYAN}Theme:${NC} $THEME_NAME"
    echo -e "  ${CYAN}Local Path:${NC} $LOCAL_PATH"
    echo -e "  ${CYAN}Servers:${NC} ${#SERVERS[@]}"
    
    for server in "${SERVERS[@]}"; do
        echo -e "    - $server"
    done
    
    echo -e "  ${CYAN}Build Files:${NC}"
    echo -e "    - css/bundle.css ($(du -h css/bundle.css 2>/dev/null | cut -f1 || echo 'missing'))"
    echo -e "    - css/aos.css ($(du -h css/aos.css 2>/dev/null | cut -f1 || echo 'missing'))"
    echo -e "    - js/bundle.js ($(du -h js/bundle.js 2>/dev/null | cut -f1 || echo 'missing'))"
    echo ""
}

# Main deployment function
main() {
    print_header
    
    # Check if servers are configured
    check_server_config
    
    # Show summary
    show_summary
    
    # Ask for confirmation
    echo -e "${YELLOW}Do you want to continue with deployment? (y/N):${NC} "
    read -r confirmation
    
    if [[ ! $confirmation =~ ^[Yy]$ ]]; then
        print_status "Deployment cancelled"
        exit 0
    fi
    
    # Verify local files
    verify_local_files
    
    # Run production build
    run_production_build
    
    # Deploy to each server
    local success_count=0
    local total_servers=${#SERVERS[@]}
    
    for server in "${SERVERS[@]}"; do
        if deploy_to_server "$server"; then
            ((success_count++))
        fi
    done
    
    # Final status
    echo ""
    if [ $success_count -eq $total_servers ]; then
        print_success "Deployment completed successfully on all $total_servers servers!"
    else
        print_warning "Deployment completed on $success_count out of $total_servers servers"
    fi
    
    print_status "Deployment finished"
}

# Help function
show_help() {
    echo -e "${CYAN}WordPress Theme Deployment Script${NC}"
    echo ""
    echo "Usage: ./deploy.sh [OPTIONS]"
    echo ""
    echo "Options:"
    echo "  -h, --help     Show this help message"
    echo "  -v, --verify   Verify local files only (no deployment)"
    echo "  -b, --build    Run production build only (no deployment)"
    echo ""
    echo "Configuration:"
    echo "  Edit the SERVERS array in this script to add your deployment targets"
    echo "  Example: SERVERS=(\"user@example.com:/path/to/theme\")"
    echo ""
}

# Handle command line arguments
case "${1:-}" in
    -h|--help)
        show_help
        exit 0
        ;;
    -v|--verify)
        print_header
        verify_local_files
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