# 🚀 Guide de Migration WordPress & Elementor - Elite Institut

Ce guide vous accompagne pas à pas pour recréer votre site Elite Institut sur WordPress afin qu'il soit **100% modifiable avec Elementor**.

## 1. Préparation de l'environnement

### A. Installation de WordPress
Vous avez deux choix :
1.  **En Ligne (Recommandé)** : Achetez un hébergement (Hostinger, LWS, OVH) et un nom de domaine (ex: elite-institut.com). Installez WordPress via leur panneau.
2.  **Sur votre PC (Local)** : Téléchargez et installez **[LocalWP](https://localwp.com/)**. Créez un nouveau site "Elite Institut".

### B. Installation des Outils (Extensions)
Allez dans **Tableau de bord > Extensions > Ajouter** et installez :
1.  **Elementor Website Builder** (Gratuit)
2.  **Elementor Header & Footer Builder** (Pour le menu et le pied de page)
3.  **Thème : Hello Elementor** (Dans Apparence > Thèmes)

---

## 2. Configuration du Design System (Couleurs & Polices)

Pour gagner du temps, configurez Elementor avec vos couleurs dès le début.
*Allez dans : Modifier une page avec Elementor > Menu Hamburger (haut gauche) > Réglages du site.*

### 🎨 Couleurs Globales (Global Colors)
Ajoutez ces couleurs dans "Couleurs Globales" :
*   **Primaire (Bleu foncé)** : `#1F4788`
*   **Secondaire (Bleu clair)** : `#3B82F6`
*   **Texte (Gris foncé)** : `#374151`
*   **Accent (Jaune/Or allemand)** : `#FFCE00`
*   **Rouge Allemand** : `#DD0000`
*   **Noir Allemand** : `#000000`

### 🅰️ Polices (Global Fonts)
*   **Titres** : Famille `Outfit` (Poids: 700 / Bold)
*   **Texte** : Famille `Inter` (Poids: 400 / Normal)

---

## 3. Reconstruction des Pages (Structure)

Voici comment recréer chaque section dans Elementor.

### En-tête (Header)
*Utilisez le plugin "Elementor Header & Footer Builder" pour créer un Header qui s'affiche sur tout le site.*
*   **Structure** : Section à 2 colonnes (Logo à gauche, Menu à droite).
*   **Logo** : Widget Image.
*   **Menu** : Widget "Navigation Menu".
*   **Bouton** : Widget Bouton "Pré-inscription" (Lien: `/contact`).

### Page d'Accueil (Home)
1.  **Section Hero (Haut de page)**
    *   **Fond** : Couleur dégradé `#1F4788` vers `#2D5BA8`.
    *   **Contenu** : 2 Colonnes.
        *   Gauche : Grand Titre "Votre passerelle vers l'Allemagne", Texte descriptif, Bouton "Commencer".
        *   Droite : Widget Image (étudiants).
2.  **Section Calendrier (Prochaines Rentrées)**
    *   Créez une section interne avec 3 colonnes pour les mois (Février, Mars, Avril).
    *   Utilisez des "Boîtes d'image" ou des widgets texte stylisés.

### Page Contact (Formulaire ADS Style)
Pour avoir exactement le même formulaire :
1.  Ajoutez un widget **HTML** dans Elementor.
2.  Copiez-collez tout le code HTML du formulaire (celui qui commence par `<div class="ads-container">`) depuis votre fichier `contact.html`.
3.  Ajoutez un autre widget **HTML** pour copier le CSS spécifique (entre les balises `<style>...</style>`).
    *   *Note : Elementor Pro a un widget Formulaire avancé, mais pour garder le style exact "Néon Allemand" gratuitement, le widget HTML est la meilleure solution.*

---

## 4. L'Animation Néon (CSS Personnalisé)

Si vous voulez ajouter l'animation un peu partout, vous pouvez ajouter ce CSS dans *Apparence > Personnaliser > CSS additionnel* :

```css
/* Animation Drapeau Allemand */
@keyframes neonGerman {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
.neon-border {
    background: linear-gradient(90deg, #000000, #DD0000, #FFCE00);
    background-size: 300% 300%;
    animation: neonGerman 3s ease infinite;
}
```

Ensuite, ajoutez la classe CSS `neon-border` à n'importe quel widget Elementor (dans l'onglet Avancé > Classes CSS) pour lui donner cet effet.
