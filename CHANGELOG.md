# Changelog

## [1.1] - 2026-03-14
### Modifié
- Remplacement de la dépendance dépréciée `wp-editor` par `wp-block-editor`
- Suppression du code commenté (ancienne implémentation via template_redirect)
- Extraction du SVG Google News en constante partagée dans block.js
- Correction : balise `<div>` remplacée par `<a>` dans la fonction `edit` du bloc
- Suppression de la classe utilitaire Bootstrap `mt-3` sur `.gnf-container`

## [1.0] - 2024-01-01
### Ajouté
- Bloc Gutenberg `gnf/follow-us` avec URL, texte du bouton et message configurables
- Styles front (`style.css`) et éditeur (`editor.css`)
- Icône SVG Google News intégrée
