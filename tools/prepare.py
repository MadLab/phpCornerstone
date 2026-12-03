#!/usr/bin/env python3
"""Maintainer tool: make the standalone starter download.
No network, Git mutation, release, or publication. Requires Python 3 only.
"""
from pathlib import Path
import shutil
import zipfile

root = Path(__file__).resolve().parents[1]

# Explicit release contents: never include .git, local config, tests, or private files.
entries = ['pages', 'partials', 'errors', 'public', 'src', 'autoload.php', 'config.php',
           'redirects.php', 'composer.json', 'README.md', 'tools/server.php']
for name in ['LICENSE', 'LICENSE.md', 'LICENSE.txt']:
    if (root / name).is_file():
        entries.append(name)
archive = root / 'public/assets/phpcornerstone.zip'
staging = root / 'dist'
staging.mkdir(exist_ok=True)
output = staging / 'phpcornerstone.zip'
with zipfile.ZipFile(output, 'w', zipfile.ZIP_DEFLATED) as bundle:
    for name in entries:
        path = root / name
        for source in sorted(path.rglob('*')) if path.is_dir() else [path]:
            if not source.is_file() or source == archive:
                continue
            if source.is_symlink():
                raise ValueError(f'Refusing to bundle symlink: {source}')
            relative = source.relative_to(root)
            if any(p.startswith('.') for p in relative.parts) and source.name != '.htaccess':
                continue
            info = zipfile.ZipInfo('phpcornerstone/' + relative.as_posix(), (2026, 1, 1, 0, 0, 0))
            info.external_attr = 0o100644 << 16
            info.compress_type = zipfile.ZIP_DEFLATED
            bundle.writestr(info, source.read_bytes())
shutil.copy2(output, archive)
print(f'Prepared {archive} ({archive.stat().st_size:,} bytes). Nothing published.')
