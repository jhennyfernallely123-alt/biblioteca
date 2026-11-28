import json
import sys
from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parent
RAW = ROOT / '.cache' / 'rendered'
OUT = ROOT.parent.parent / 'public' / 'assets' / 'decorations'
SIZE = 256
PADDING = 0.12


def entries():
    return json.loads((ROOT / 'manifest.json').read_text(encoding='utf-8'))


def normalize():
    OUT.mkdir(parents=True, exist_ok=True)

    for item in entries():
        source = RAW / f"{item['kind']}.png"
        if not source.exists():
            raise SystemExit(f'Falta el render de {item["kind"]}: {source}')

        with Image.open(source) as raw:
            image = raw.convert('RGBA')

        bbox = image.getchannel('A').getbbox()
        if bbox is None:
            raise SystemExit(f'Render vacío: {source}')

        cropped = image.crop(bbox)
        target = int(SIZE * (1 - 2 * PADDING))
        scale = target / max(cropped.size)
        resized = cropped.resize(
            (max(1, round(cropped.width * scale)), max(1, round(cropped.height * scale))),
            Image.LANCZOS,
        )

        canvas = Image.new('RGBA', (SIZE, SIZE), (0, 0, 0, 0))
        canvas.alpha_composite(resized, ((SIZE - resized.width) // 2, (SIZE - resized.height) // 2))
        canvas.save(OUT / f"{item['kind']}.png", optimize=True)

        print(f'normalize: {item["kind"]}')


def check():
    errors = []

    for item in entries():
        target = OUT / f"{item['kind']}.png"

        if not target.exists():
            errors.append(f'Falta {target.name}')
            continue

        with Image.open(target) as image:
            if image.size != (SIZE, SIZE):
                errors.append(f'{target.name}: tamaño {image.size}')
            if image.mode != 'RGBA':
                errors.append(f'{target.name}: modo {image.mode}')
            extrema = image.getchannel('A').getextrema()
            if extrema[0] != 0 or extrema[1] != 255:
                errors.append(f'{target.name}: alfa {extrema}')

    if errors:
        for error in errors:
            print(error)
        sys.exit(1)

    print(f'OK: {len(entries())} PNG de {SIZE}x{SIZE} RGBA con alfa real')


if __name__ == '__main__':
    if '--check' in sys.argv:
        check()
    else:
        normalize()
