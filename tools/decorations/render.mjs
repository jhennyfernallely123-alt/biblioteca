import { spawnSync } from 'node:child_process';
import fs from 'node:fs/promises';
import http from 'node:http';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import puppeteer from 'puppeteer-core';

const ROOT = path.dirname(fileURLToPath(import.meta.url));
const PROJECT = path.resolve(ROOT, '../..');
const CACHE = path.join(ROOT, '.cache');
const RAW = path.join(CACHE, 'rendered');
const THREE = path.join(PROJECT, 'node_modules/three');
const CHROME = process.env.CHROME_PATH ?? 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const PORT = 4179;

if (process.argv.includes('--check')) {
    const result = spawnSync('python', ['tools/decorations/normalize.py', '--check'], {
        cwd: PROJECT,
        stdio: 'inherit',
    });
    process.exit(result.status ?? 1);
}

const manifest = JSON.parse(await fs.readFile(path.join(ROOT, 'manifest.json'), 'utf8'));
await fs.mkdir(RAW, { recursive: true });

const HTML = `<!doctype html>
<html><head><meta charset="utf-8"></head>
<body style="margin:0">
<script type="importmap">
{"imports":{"three":"/three.module.js","three/addons/":"/addons/"}}
</script>
<script type="module">
import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';

window.renderModel = async (file, preset) => {
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, preserveDrawingBuffer: true });
    renderer.setSize(512, 512);
    renderer.setPixelRatio(1);
    renderer.setClearColor(0x000000, 0);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;
    document.body.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    scene.add(new THREE.HemisphereLight(0xfff6e8, 0x8b7355, 2.2));

    const key = new THREE.DirectionalLight(0xfff4e0, 2.8);
    key.position.set(3, 5, 4);
    scene.add(key);

    const fill = new THREE.DirectionalLight(0xd8c7a8, 1.2);
    fill.position.set(-4, 2, -3);
    scene.add(fill);

    const gltf = await new GLTFLoader().loadAsync('/models/' + file);
    const model = gltf.scene;
    const box = new THREE.Box3().setFromObject(model);
    const size = box.getSize(new THREE.Vector3());
    const center = box.getCenter(new THREE.Vector3());
    const scale = 1 / Math.max(size.x, size.y, size.z);

    model.scale.setScalar(scale);
    model.position.sub(center.multiplyScalar(scale));
    scene.add(model);

    const camera = new THREE.PerspectiveCamera(35, 1, 0.01, 100);
    const { azimuth, elevation, distance } = preset;
    camera.position.set(
        Math.sin(azimuth) * Math.cos(elevation) * distance,
        Math.sin(elevation) * distance,
        Math.cos(azimuth) * Math.cos(elevation) * distance
    );
    camera.lookAt(0, 0, 0);

    renderer.render(scene, camera);

    return renderer.domElement.toDataURL('image/png');
};

window.__ready = true;
</script>
</body></html>`;

const MIME = {
    '.js': 'text/javascript',
    '.glb': 'model/gltf-binary',
    '.gltf': 'model/gltf+json',
    '.bin': 'application/octet-stream',
    '.png': 'image/png',
    '.jpg': 'image/jpeg',
    '.jpeg': 'image/jpeg',
    '.webp': 'image/webp',
};

function send(res, root, relative) {
    const full = path.resolve(root, relative);

    if (!full.startsWith(root)) {
        res.writeHead(403);
        res.end();
        return;
    }

    fs.readFile(full)
        .then((data) => {
            res.setHeader('Content-Type', MIME[path.extname(full).toLowerCase()] ?? 'application/octet-stream');
            res.end(data);
        })
        .catch(() => {
            res.writeHead(404);
            res.end();
        });
}

const server = http.createServer((req, res) => {
    const url = new URL(req.url, `http://127.0.0.1:${PORT}`);

    if (url.pathname === '/') {
        res.setHeader('Content-Type', 'text/html; charset=utf-8');
        res.end(HTML);
        return;
    }

    if (url.pathname === '/three.module.js' || url.pathname === '/three.core.js') {
        send(res, THREE, `build${url.pathname}`);
        return;
    }

    if (url.pathname.startsWith('/addons/')) {
        send(res, path.join(THREE, 'examples/jsm'), url.pathname.slice('/addons/'.length));
        return;
    }

    if (url.pathname.startsWith('/models/')) {
        send(res, CACHE, url.pathname.slice('/models/'.length));
        return;
    }

    res.writeHead(404);
    res.end();
});

await new Promise((resolve) => server.listen(PORT, '127.0.0.1', resolve));

try {
    const browser = await puppeteer.launch({
        executablePath: CHROME,
        headless: 'new',
        args: ['--no-sandbox', '--enable-unsafe-swiftshader', '--use-angle=swiftshader'],
    });

    const page = await browser.newPage();
    page.on('pageerror', (error) => console.error('pageerror:', error.message));
    page.on('console', (message) => {
        if (message.type() === 'error') {
            console.error('console:', message.text());
        }
    });
    page.on('requestfailed', (request) => {
        console.error('requestfailed:', request.url(), request.failure()?.errorText);
    });
    await page.goto(`http://127.0.0.1:${PORT}/`);
    await page.waitForFunction('window.__ready === true');

    for (const entry of manifest) {
        const dataUrl = await page.evaluate(
            async (file, camera) => window.renderModel(file, camera),
            entry.file,
            entry.camera
        );
        const base64 = dataUrl.split(',')[1];
        await fs.writeFile(path.join(RAW, `${entry.kind}.png`), Buffer.from(base64, 'base64'));
        console.log(`render: ${entry.kind}`);
    }

    await browser.close();
} finally {
    server.close();
}
