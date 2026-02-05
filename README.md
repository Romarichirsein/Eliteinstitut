# Elite Institut Website

Ce dépôt contient le code source du site web Elite Institut.

## 📂 Structure du Projet

- **`index.html`** : Page d'accueil (Version Statique du site)
- **`css/`** : Feuilles de style (Design System)
- **`js/`** : Scripts Javascript pour les animations
- **`ELITE_PRO_THEME/`** : Code source complet du thème WordPress
- **`Elite_Theme_ULTIMATE.zip`** : Le fichier du thème WordPress (Prêt à être installé)

## 🌍 Hébergement sur GitHub Pages

GitHub Pages peut héberger la **version statique** du site (`index.html`).

1. Allez dans les **Settings** (Paramètres) de ce dépôt sur GitHub.
2. Cliquez sur l'onglet **Pages** (dans la barre latérale gauche).
3. Sous **Build and deployment**, choisissez **Source: Deploy from a branch**.
4. Sélectionnez la branche **main** et le dossier **/(root)**.
5. Cliquez sur **Save**.

Votre site sera accessible via un lien du type `https://votre-pseudo.github.io/le-nom-du-repo/`.

> **Note Importante** : Le thème WordPress (dossier `ELITE_PRO_THEME`) et le fichier `.zip` ne peuvent pas être "exécutés" sur GitHub Pages car WordPress nécessite un serveur PHP/MySQL. GitHub Pages affichera uniquement la partie statique (HTML/CSS).
