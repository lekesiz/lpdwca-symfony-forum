#!/bin/bash
# Bu dosyaya cift tikla acilir - Terminal'de calismayi baslatir
# (Ilk acilista "izin ver" demen gerekebilir)

set -e
cd "$(dirname "$0")"

echo "===================================="
echo "Forum Symfony - GitHub Push"
echo "===================================="
echo ""

# Init git repo if not already initialized
if [ ! -d .git ]; then
    echo "[1/5] Git repo initializing..."
    git init -q
    git branch -M main
fi

# Configure git user
git config user.email "mikaillekesiz@gmail.com"
git config user.name "Mikail Lekesiz"

# Configure remote
echo "[2/5] Configuring GitHub remote..."
git remote remove origin 2>/dev/null || true
git remote add origin https://github.com/lekesiz/lpdwca-symfony-forum.git

# Add all files
echo "[3/5] Adding files..."
git add -A

# Commit (skip if nothing changed)
echo "[4/5] Committing..."
git commit -q -m "Initial commit - Forum Symfony UE 6.3 LP DWCA 2025/2026

- 4 Doctrine entities (User, Category, Topic, Post)
- 4 Repositories with custom query methods
- 4 Controllers (3 CRUD generated + 1 custom forum)
- 11 Twig templates with Bootstrap 5 layout
- Doctrine migration + seed data
- Documentation PDFs (Activites 2, 3, 4) + UML diagrams" 2>&1 || echo "(rien a commit)"

# Pull then push
echo "[5/5] Push to GitHub..."
git push -u origin main --force

echo ""
echo "===================================="
echo "TAMAMLANDI!"
echo "===================================="
echo ""
echo "Repo URL: https://github.com/lekesiz/lpdwca-symfony-forum"
echo ""
echo "DigitalUni'ye yuklemek icin bu URL'i kullanabilirsin."
echo ""
read -n 1 -s -r -p "Cikmak icin herhangi bir tusa bas..."
