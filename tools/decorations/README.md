# Pipeline de decoraciones

Carpeta local para generar las imágenes de `public/assets/decorations/`. No se ejecuta en el servidor: InfinityFree solo recibe los PNG ya generados.

## Por qué esta carpeta

Las fuentes de assets (3D Asset Server, Poly Haven, Kenney) se consultan solo en local, porque el hosting compartido no tiene Node ni SSH. Los modelos crudos se guardan en `.cache/`, ignorada por Git, y solo se versionan los PNG finales y `SOURCES.md`.

## Comandos

```bash
npm install
node tools/decorations/search.mjs
node tools/decorations/render.mjs
python tools/decorations/normalize.py
node tools/decorations/render.mjs --check
```

## Requisitos

- Python 3.13 con Pillow 12.
- `three` 0.187 (dependencia existente del proyecto).
- `puppeteer-core` y `adm-zip` (devDependencies).
- Chrome instalado. Si no está en `C:\Program Files\Google\Chrome\Application\chrome.exe`, definir `CHROME_PATH` con la ruta correcta.

## Licencias

`search.mjs` descarta cualquier resultado con `attributionRequired=true` o `commercialUse=false`. Además, `TITLE_HINTS` evita falsos positivos (por ejemplo, una bola de discoteca para `crystal_ball` o un rifle para `cage`). Las licencias y páginas de origen quedan en `public/assets/decorations/SOURCES.md` y en `manifest.json`.
