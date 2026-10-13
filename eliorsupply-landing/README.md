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

## Images / captures d'écran

Les captures intégrées sont des **écrans réels de l'application en ligne**
(comptes de test beta, aucune donnée personnelle), optimisées en WebP
1600×1000 (~30-60 Ko chacune) :

| Fichier | Section | Source |
| --- | --- | --- |
| `hero-dashboard.webp` | Hero | Tableau de bord infirmière |
| `feature-nurse.webp` | Infirmière | Catalogue produits |
| `feature-kitchen.webp` | Responsable Cuisine | File de commandes |
| `feature-dietitian.webp` | Diététicienne | Rapports hebdomadaires |
| `feature-admin.webp` | Administrateur | Gestion des utilisateurs |
| `video-poster.webp` | Vidéo (miniature) | Rapports hebdomadaires |

Captures alternatives disponibles dans le même dossier :
`feature-nurse-orders.webp` (suivi des commandes) et
`feature-admin-audit.webp` (journal d'audit).

Pour remplacer une capture : exporter un nouvel écran réel en WebP dans
`assets/images/` sous le même nom. Ne jamais présenter une maquette
fictive comme une capture réelle.

## Vidéo de démonstration

`assets/videos/demo.mp4` contient une **captation réelle** des parcours
par profil (≈ 1 min 38, 16:9, H.264, faststart), enregistrée sur
l'application en production avec les comptes de test beta :

- Infirmière : dashboard → catalogue → panier → checkout → suivi
- Responsable Cuisine : file de commandes → ajustement → préparation →
  produits → rapports
- Diététicienne : rapports hebdomadaires et détail par service
- Administrateur : utilisateurs → services → journal d'audit → paramètres

Sous-titres descriptifs : `assets/videos/demo.vtt` (FR, piste par défaut).
Miniature : `assets/images/video-poster.webp`. Transcription textuelle
présente dans la section `#demonstration` (bloc repliable).

Pour remplacer la vidéo : déposer un nouveau `demo.mp4`, mettre à jour
`demo.vtt` et la transcription. Aucun autoplay sonore : le lecteur est en
`preload="none"` avec `controls`.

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

- [x] Captures d'écran réelles intégrées (WebP), `alt` renseignés
- [x] Vidéo de démonstration + sous-titres `.vtt` + transcription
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
