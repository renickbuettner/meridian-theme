# Third-party notices

## Fonts

The variable WOFF2 files in `assets/fonts/` are taken unmodified from the [Fontsource](https://fontsource.org) packages and are licensed under the [SIL Open Font License 1.1](https://openfontlicense.org).

| Family | Copyright |
|---|---|
| Fraunces | Copyright 2020 The Fraunces Project Authors |
| Inter | Copyright 2016 The Inter Project Authors |

Each family's licence text and copyright notice, copied unchanged from its Fontsource package, ships next to the fonts as `assets/fonts/LICENSE-<family>.txt`: `LICENSE-fraunces.txt`, `LICENSE-inter.txt`. `pnpm build`, run in the Renick.Content monorepo, copies them together with the font files.

## Bootstrap

`assets/dist/core.css` is compiled from the Sass of [Bootstrap](https://getbootstrap.com) 6.0.0-alpha.1 (MIT, Copyright 2011-2026 The Bootstrap Authors) and contains a purged subset of it. `assets/dist/js/vendor/bootstrap/` holds the minified Bootstrap ES modules the sidebar drawer needs, unchanged apart from minification.

The compiled `core.css` carries no licence banner, so the licence of Bootstrap 6.0.0-alpha.1 is reproduced here:

```text
The MIT License (MIT)

Copyright (c) 2011-2026 The Bootstrap Authors

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in
all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.
```

## World map

`assets/map/world.svg` (the project map block) is drawn from [Natural Earth](https://www.naturalearthdata.com) 110m country and coastline data, which is in the public domain, read through the `world-atlas` package. `scripts/map/world.mjs` in the monorepo regenerates it; the file contains only simplified outlines and a graticule.

## Build tooling

The stylesheets are generated with [Sass](https://sass-lang.com) (MIT) and [PurgeCSS](https://purgecss.com) (MIT); the scripts are minified with [Terser](https://terser.org) (BSD-2-Clause). These tools are not part of this package: `package.json`, `pnpm-lock.yaml` and `scripts/` live only in the Renick.Content monorepo, and `pnpm build` runs only there or in a fork of it, because it also reads the plugin's block partials and stylesheet from `plugins/renick/content`. A standalone copy of this theme cannot run `pnpm build`.

## Demo media

The demo media is original to this theme and released under the theme's [MIT licence](LICENSE). Per the theme contract (`skills/meridian/SKILL.md`) it is AI-generated or fictional artwork and shows no real people, brands or products.

| Files | Origin |
|---|---|
| `seeds/media/meridian/**/*.jpg`, `seeds/media/illustrations/*.jpg` (landing, showcase, journal and project-map images, before/after pairs, hero art, light and dark variants) | Demo images created for this theme. |
| `seeds/media/meridian/landing/logos/*.svg` | Logos of fictional companies, drawn for this theme. |
| `assets/images/theme-preview.png` | A screenshot of the theme's demo content. |
| `assets/images/favicon.svg` | Drawn for this theme. |
