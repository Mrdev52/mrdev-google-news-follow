# Google News Follow Us

Bloc Gutenberg qui affiche un bouton "Suivez-nous sur Google News" dans les articles ou templates GeneratePress Elements.

## Description

Ajoute un bloc `gnf/follow-us` dans l'éditeur Gutenberg. Le bloc affiche un bouton avec l'icône Google News, un texte personnalisable et un message d'accompagnement.

## Installation

1. Copier le dossier `gnews-follow-gp` dans `wp-content/plugins/`
2. Activer le plugin dans WordPress
3. Insérer le bloc **Google News Follow Us** dans un article ou un template GP Elements

## Utilisation

Dans l'éditeur, sélectionner le bloc pour accéder aux paramètres dans la barre latérale :

- **URL Google News** : l'URL de la publication sur Google News
- **Texte du bouton** : libellé affiché sur le bouton (défaut : *Suivez-nous sur Google News*)
- **Message** : texte affiché sous le bouton (défaut : *Soutenez-nous en nous ajoutant à vos favoris Google Actualités.*)

## Structure

```
gnews-follow-gp/
├── gnews-follow-gp.php   # Enregistrement du bloc
├── assets/
│   ├── block.js          # Bloc Gutenberg (edit + save)
│   ├── style.css         # Styles front-end
│   └── editor.css        # Styles éditeur
├── index.php             # Sécurité
├── CHANGELOG.md
└── README.md
```

## Compatibilité

- WordPress 5.8+
- PHP 7.4+
- GeneratePress / GP Elements (usage recommandé via template article)

## Auteur

Mathieu RIANDET
