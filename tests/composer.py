#!/usr/bin/env python3
"""Exercise Composer project creation and library use without a registry dependency."""
import argparse
import json
import os
from pathlib import Path
import subprocess
import tempfile

parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--composer', default='composer')
parser.add_argument('--php', default='php')
args = parser.parse_args()
root = Path(__file__).resolve().parents[1]
repository = {
    'type': 'path', 'url': str(root),
    'options': {'symlink': False, 'versions': {'madlab/phpcornerstone': '1.0.1'}},
}

def run(command, cwd):
    subprocess.run(command, cwd=cwd, check=True, env={**os.environ, 'COMPOSER_NO_INTERACTION': '1'})

with tempfile.TemporaryDirectory(prefix='cornerstone-composer-') as directory:
    work = Path(directory)
    run([args.composer, 'create-project', '--repository=' + json.dumps(repository),
         '--no-audit', 'madlab/phpcornerstone', 'site', '1.0.1'], work)
    site = work / 'site'
    # Execute the actual front controller, ensuring its autoloader choice works.
    result = subprocess.check_output([args.php, 'public/index.php'], cwd=site, text=True)
    assert 'Clean URLs for' in result
    run([args.php, 'tests/core.php'], site)

    consumer = work / 'consumer'
    consumer.mkdir()
    (consumer / 'composer.json').write_text(json.dumps({
        'name': 'example/site',
        'repositories': [repository, {'packagist.org': False}],
        'require': {'madlab/phpcornerstone': '^1.0.1'},
    }))
    run([args.composer, 'install'], consumer)
    (consumer / 'pages').mkdir()
    (consumer / 'pages/index.php').write_text('<?php echo Cornerstone\\escape("<hello>");')
    (consumer / 'check.php').write_text('''<?php
require __DIR__ . '/vendor/autoload.php';
$site = new Cornerstone\\Site(__DIR__);
$response = $site->handle('/');
if ($response->status !== 200 || $response->body !== '&lt;hello&gt;') {
    throw new RuntimeException('Composer library integration failed.');
}
''')
    run([args.php, 'check.php'], consumer)
print('Composer create-project and require-style installation both passed.')
