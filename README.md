# drelmajhad-theme

Thème WordPress sur mesure du cabinet de **cardiologie et maladies vasculaires du Dr Amine El Majhad** (Témara), site drelmajhad.com.
Français à la racine, arabe en RTL sous `/ar/` (Polylang). Préfixe du code : `elm` (constantes `ELM_`, fonctions `elm_`, métas `_elm_*`).

## Contenu du dépôt
- `theme/drelmajhad/` : le thème (modules `inc/` : setup, security, polylang… complétés à l'intégration de la maquette).
- `server/root.htaccess` : `.htaccess` racine versionné (fichiers sensibles et archives bloqués, bloc WordPress, **handler PHP 8.3 LiteSpeed de cPanel** à conserver).
- `server/uploads.htaccess` : interdit tout script dans les uploads.
- `.cpanel.yml` : copie le thème et les deux `.htaccess`.

## Déploiement
GitHub → cPanel « Git Version Control » : *Update from Remote* puis *Deploy HEAD Commit*.
**On ne modifie jamais le thème directement sur le serveur.**

## Hors dépôt (à savoir)
- `wp-content/mu-plugins/elm-vitrine-provisoire.php` : tant qu'il existe, les visiteurs non connectés voient l'ancienne page (`index-ancien.html`). **Le supprimer = bascule** vers le nouveau site.
- `/app/` : ancien WordPress (application « Avis – Réclamations »), maintenu en PHP 7.4 par son propre `.htaccess`. Hors périmètre pour l'instant.

## Contenus
- Pont REST Polylang : champs `langue` et `traduction_de` (pages et articles).
