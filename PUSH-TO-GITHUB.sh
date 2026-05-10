#!/bin/bash
# Mikail - bunu calistirmak icin Terminal'i ac, asagidaki komutu kopyala-yapistir:
#
# cd ~/Library/CloudStorage/GoogleDrive-mikaillekesiz@gmail.com/Drive\'ım/Drive/unistra/forum-symfony-repo-content && bash PUSH-TO-GITHUB.sh
#
# (Terminal acmadan once Tum okuma izinlerini ver)

set -e

echo "===> Init repository..."
git init -q
git branch -M main

echo "===> Configure user..."
git config user.email "mikaillekesiz@gmail.com"
git config user.name "Mikail Lekesiz"

echo "===> Add all files..."
git add -A

echo "===> Commit..."
git commit -q -m "Initial commit - Forum Symfony UE 6.3 LP DWCA 2025/2026

- 4 Doctrine entities (User, Category, Topic, Post)
- 4 Repositories with custom query methods
- 4 Controllers (3 CRUD + 1 custom forum)
- 11 Twig templates with Bootstrap 5 layout
- Doctrine migration + seed data
- Documentation PDFs (Activites 2, 3, 4) + diagrams"

echo "===> Add GitHub remote..."
git remote add origin https://github.com/lekesiz/lpdwca-symfony-forum.git 2>/dev/null || \
  git remote set-url origin https://github.com/lekesiz/lpdwca-symfony-forum.git

echo "===> Push to GitHub (HTTPS will use your saved credentials)..."
git push -u origin main --force

echo ""
echo "===> Tamamlandi!"
echo "Repo URL: https://github.com/lekesiz/lpdwca-symfony-forum"
