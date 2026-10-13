# EliorSupply — Landing page

Site statique de présentation d'**EliorSupply**, la plateforme de gestion des
commandes de dotation hospitalière.

Application : <https://commande-ambulatoire-dotataion-production.up.railway.app/>

Aucune dépendance de build : HTML5 sémantique, CSS3 (variables, Grid,
Flexbox), JavaScript natif. Déployable sur n'importe quel hébergement
statique.

## Structure

```text
eliorsupply-landing/
├── index.html
├── css/
│   └── style.css
├── js/
│   └── main.js
├── assets/
│   ├── images/    # captures d'écran, miniatures, photos autorisées
│   ├── videos/    # vidéo de démonstration + sous-titres .vtt
│   └── icons/     # favicon et icônes SVG
└── README.md
```

## Lancer en local

Le site est statique : ouvrez `index.html` directement, ou servez le
dossier pour un rendu identique à la production :

```bash
cd eliorsupply-landing
python3 -m http.server 8080
# http://localhost:8080
```

## Remplacer les images / captures d'écran

Les visuels produit sont des emplacements réservés, clairement identifiés
dans le HTML (classe `.media-placeholder`).

1. Capturer les écrans réels de l'application (accès authentifié requis).
2. Exporter en **WebP** (ou AVIF) pour la performance.
3. Déposer les fichiers dans `assets/images/` en utilisant les noms
   attendus par le HTML, puis remplacer chaque bloc `.media-placeholder`
   par une balise `<img>` (ou `<picture>`) avec un `alt` descriptif.
4. Ne jamais présenter une maquette fictive comme une capture réelle.

Fichiers attendus :

| Emplacement | Fichier | Section |
| --- | --- | --- |
| `assets/images/` | `hero-dashboard.webp` | Hero |
| `assets/images/` | `feature-nurse.webp` | Infirmière |
| `assets/images/` | `feature-kitchen.webp` | Responsable Cuisine |
| `assets/images/` | `feature-dietitian.webp` | Diététicienne |
| `assets/images/` | `feature-admin.webp` | Administrateur |
| `assets/images/` | `video-poster.webp` | Vidéo (miniature) |

## Ajouter la vidéo de démonstration

1. Déposer le fichier `demo.mp4` (H.264, 16:9) dans `assets/videos/`.
2. Renseigner la miniature `assets/images/video-poster.webp`.
3. Compléter le fichier de sous-titres `assets/videos/demo.vtt`
   (squelette fourni) avec la transcription réelle.
4. Dans `index.html`, retirer l'attribut `hidden` du `<video>` et
   supprimer le bloc `.video-coming-soon`.
5. Mettre à jour la transcription textuelle sous le lecteur.

Aucun autoplay sonore : le lecteur est en `preload="none"` avec `controls`.

## Configurer le formulaire de demande de démo

Le formulaire (`#demo-form`) est **fonctionnel côté client** (validation
native + états chargement/erreur/succès accessibles) mais **n'envoie rien
tant qu'aucun endpoint n'est configuré** — il affiche alors un état
informatif avec un lien de contact direct, sans simuler un envoi.

Pour l'activer :

1. Choisir un service de formulaire ou un endpoint interne acceptant du
   `JSON` (`POST`), ex. Formspree, une fonction serverless, ou l'API
   d'EliorSupply.
2. Renseigner l'attribut `data-endpoint` sur la balise `<form>` dans
   `index.html` **ou** la constante `FORM_ENDPOINT` en tête de
   `js/main.js`.
3. Ne jamais placer de secret ni de clé API privée dans `main.js`
   (fichier public côté client). Utiliser un endpoint public dédié ou
   une clé « publishable » prévue à cet effet.
4. Prévoir la page/bandeau de consentement si l'endpoint implique un
   traitement de données personnelles (RGPD).

## Déploiement

Le dossier `eliorsupply-landing/` se déploie tel quel :

- **Netlify / Vercel / Cloudflare Pages** : glisser le dossier ou pointer
  la racine de publication sur `eliorsupply-landing/`.
- **GitHub Pages** : pousser sur une branche `gh-pages` ou servir
  `eliorsupply-landing/` comme source.
- **Nginx / Apache** : copier le dossier dans le `document root`.

Une fois le domaine définitif connu :

- Décommenter et renseigner `<link rel="canonical">` dans `index.html`.
- Mettre à jour `og:url` / `og:image`.
- Vérifier `robots.txt` et renseigner le domaine dans `sitemap.xml`.

## Checklist avant publication

- [ ] Captures d'écran réelles intégrées (WebP/AVIF), `alt` renseignés
- [ ] Vidéo de démonstration + sous-titres `.vtt` réels + transcription
- [ ] Témoignages authentiques validés (autorisations écrites) — les
      emplacements « en cours de collecte » doivent être remplacés
- [ ] Endpoint du formulaire configuré et testé en conditions réelles
- [ ] URL canonique, `og:url`, `og:image` renseignés
- [ ] `sitemap.xml` mis à jour avec le domaine final
- [ ] Mentions légales et politique de confidentialité rédigées
- [ ] Liens et coordonnées vérifiés (support@eliorsupply.fr,
      01 23 45 67 89)
- [ ] Revue responsive : 375 / 768 / 1024 / 1440 px
- [ ] Revue accessibilité : navigation clavier, contrastes,
      `prefers-reduced-motion`
