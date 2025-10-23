#!/bin/bash

# Script de vérification du projet BalafonWiki
# Usage: bash check_project.sh

echo "🔍 Vérification du projet BalafonWiki..."
echo ""

# Couleurs
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Compteurs
total=0
passed=0
failed=0

# Fonction de vérification
check_file() {
    total=$((total + 1))
    if [ -f "$1" ]; then
        echo -e "${GREEN}✅${NC} $2"
        passed=$((passed + 1))
    else
        echo -e "${RED}❌${NC} $2 - Fichier manquant: $1"
        failed=$((failed + 1))
    fi
}

check_dir() {
    total=$((total + 1))
    if [ -d "$1" ]; then
        echo -e "${GREEN}✅${NC} $2"
        passed=$((passed + 1))
    else
        echo -e "${RED}❌${NC} $2 - Répertoire manquant: $1"
        failed=$((failed + 1))
    fi
}

echo "📁 Vérification de la structure..."
echo ""

# Fichiers principaux
check_file "README.md" "README.md"
check_file "INSTALL.md" "Guide d'installation"
check_file "CONTRIBUTING.md" "Guide de contribution"
check_file "PROJECT_SUMMARY.md" "Récapitulatif du projet"
check_file "balafon.config.json" "Configuration Balafon"
check_file "BalafonWikiController.php" "Contrôleur principal"
check_file ".global.php" "Fonctions globales"

echo ""
echo "📂 Vérification des répertoires..."
echo ""

# Répertoires
check_dir "Configs" "Dossier Configs"
check_dir "Configs/Lang" "Dossier Lang"
check_dir "Data" "Dossier Data"
check_dir "Data/assets" "Dossier assets"
check_dir "Lib" "Dossier Lib"
check_dir "Lib/Classes" "Dossier Classes"
check_dir "Lib/Classes/Actions" "Dossier Actions"
check_dir "Lib/Classes/Models" "Dossier Models"
check_dir "Lib/Classes/Database" "Dossier Database"
check_dir "Scripts" "Dossier Scripts"
check_dir "Styles" "Dossier Styles"
check_dir "Views" "Dossier Views"

echo ""
echo "📄 Vérification des fichiers essentiels..."
echo ""

# Configs
check_file "Configs/routes.php" "Routes"
check_file "Configs/Lang/lang.fr.presx" "Langue française"
check_file "Configs/Lang/lang.en.presx" "Langue anglaise"
check_file "Configs/.htaccess" "Protection Configs"

# Data
check_file "Data/config.xml" "Configuration XML"
check_file "Data/data.schema.xml" "Schéma de base de données"
check_file "Data/sample_data.php" "Données d'exemple"
check_file "Data/assets/.htaccess" "Assets htaccess"

# Lib
check_file "Lib/.htaccess" "Protection Lib"
check_file "Lib/Classes/Actions/WikiAction.php" "WikiAction"
check_file "Lib/Classes/Models/ModelBase.php" "ModelBase"
check_file "Lib/Classes/Models/WikiArticles.php" "Model WikiArticles"
check_file "Lib/Classes/Models/WikiCategories.php" "Model WikiCategories"
check_file "Lib/Classes/Models/WikiTags.php" "Model WikiTags"
check_file "Lib/Classes/Database/InitData.php" "InitData"

# Scripts & Styles
check_file "Scripts/default.js" "JavaScript principal"
check_file "Scripts/.htaccess" "Protection Scripts"
check_file "Styles/default.pcss" "Styles CSS"
check_file "Styles/.htaccess" "Protection Styles"

# Views
check_file "Views/default.phtml" "Vue principale"
check_file "Views/.header.pinc" "Header"
check_file "Views/.footer.pinc" "Footer"

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "📊 Résultats:"
echo "   Total: $total vérifications"
echo -e "   ${GREEN}Réussies: $passed${NC}"

if [ $failed -gt 0 ]; then
    echo -e "   ${RED}Échouées: $failed${NC}"
    echo ""
    echo -e "${RED}⚠️  Certains fichiers sont manquants !${NC}"
    exit 1
else
    echo ""
    echo -e "${GREEN}✨ Tous les fichiers sont présents !${NC}"
    echo ""
    echo "🎉 Le projet BalafonWiki est complet et prêt à être utilisé !"
    echo ""
    echo "📖 Prochaines étapes:"
    echo "   1. Lisez INSTALL.md pour l'installation"
    echo "   2. Configurez votre base de données"
    echo "   3. Lancez les migrations"
    echo "   4. Accédez à /wiki"
    echo ""
    echo "🚀 Bon développement !"
fi

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
