#!/usr/bin/env python3
"""End-to-end checks against the actual downloadable starter (Python stdlib only)."""
import argparse
import html
from html.parser import HTMLParser
import http.client
from pathlib import Path
import socket
import subprocess
import tempfile
import time
from urllib.parse import urlsplit, quote
import zipfile

parser = argparse.ArgumentParser()
parser.add_argument('--php', default='php')
args = parser.parse_args()
root = Path(__file__).resolve().parents[1]
checks = 0

def check(condition, message):
    global checks
    checks += 1
    if not condition:
        raise AssertionError(message)

class Links(HTMLParser):
    def __init__(self):
        super().__init__(); self.urls = []
    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        key = 'href' if tag in ('a', 'link') else 'src'
        if key in attrs and attrs[key].startswith('/'):
            self.urls.append(attrs[key])

with tempfile.TemporaryDirectory(prefix='cornerstone-http-') as tmp:
    with zipfile.ZipFile(root / 'public/assets/phpcornerstone.zip') as z:
        check(all('/.git/' not in n and 'config.local.php' not in n for n in z.namelist()), 'archive excludes private files')
        check(any(n.endswith('src/Site.php') for n in z.namelist()), 'archive contains core')
        z.extractall(tmp)
    site = Path(tmp) / 'phpcornerstone'
    check(not (site / 'public/assets/phpcornerstone.zip').exists(), 'archive does not recursively include itself')
    (site / 'pages/failure.php').write_text('<?php echo "PRIVATE-OUTPUT"; throw new RuntimeException("PRIVATE-ERROR");')
    (site / 'pages/created.php').write_text('<?php http_response_code(201); header("Content-Type: application/json"); echo "{\\"ok\\":true}";')
    (site / 'public/assets/secret.php').write_text('<?php echo "SECRET";')
    (site / 'public/assets/private.txt').write_text('PRIVATE')
    with socket.socket() as s:
        s.bind(('127.0.0.1', 0)); port = s.getsockname()[1]
    with tempfile.TemporaryFile() as log:
        proc = subprocess.Popen([args.php, '-S', f'127.0.0.1:{port}', '-t', 'public', 'tools/server.php'], cwd=site, stdout=log, stderr=log)
        try:
            def request(path, method='GET', headers=None):
                c = http.client.HTTPConnection('127.0.0.1', port, timeout=5)
                c.request(method, path, headers=headers or {})
                response = c.getresponse()
                result = (response.status, dict((k.lower(), v) for k,v in response.getheaders()), response.read())
                c.close()
                return result
            for _ in range(100):
                try:
                    request('/'); break
                except OSError:
                    if proc.poll() is not None: raise RuntimeError('PHP server exited')
                    time.sleep(.05)
            else: raise RuntimeError('PHP server did not start')
            pages = ['/', '/docs', '/docs/pages', '/docs/urls', '/docs/redirects', '/docs/hosting', '/examples', '/examples/hello', '/examples/includes', '/examples/greeting', '/download']
            links = set()
            for path in pages:
                status, headers, body = request(path)
                check(status == 200, f'{path} returns 200')
                check(b'Warning:' not in body and b'Fatal error:' not in body, f'{path} has no PHP errors')
                check(headers.get('x-content-type-options') == 'nosniff', f'{path} nosniff')
                document = Links(); document.feed(body.decode()); links.update(document.urls)
                head = request(path, 'HEAD')
                check(head[0] == status and head[2] == b'', f'{path} HEAD has no body')
            for key in ['hello', 'includes', 'greeting', 'header', 'footer', 'redirects']:
                status, _, body = request('/examples/source?example=' + key)
                check(status == 200 and b'<pre tabindex="0"><code>' in body, 'source visible: ' + key)
            for key in ['../../config.php', '/etc/passwd', 'missing', '']:
                check(request('/examples/source?example=' + quote(key))[0] == 404, 'source whitelist: ' + key)
            check(request('/examples/source?example[]=hello')[0] == 404, 'array source input rejected')
            for link in links:
                parsed = urlsplit(link)
                path = parsed.path + ('?' + parsed.query if parsed.query else '')
                expected = 404 if path == '/this-page-is-not-here' else None
                status = request(path)[0]
                check(status == expected if expected else status in (200, 301, 302, 308), 'internal link: ' + path)
            for path, target, status in [('/hello', '/examples/hello', 301), ('/temporary-hello', '/examples/hello', 302), ('/docs/', '/docs', 308), ('/docs/index.php?x=1&x=2', '/docs?x=1&x=2', 308)]:
                response = request(path)
                check(response[0] == status and response[1]['location'] == target and response[2] == b'', 'redirect: ' + path)
            check(request('/hello?tracking=1')[1]['location'] == '/examples/hello', 'incoming query dropped')
            check(request('/examples/greeting?name=' + quote('<script>alert(1)</script>'))[2].count(b'<script>') == 0, 'query escaped')
            check(b'&lt;script&gt;' in request('/examples/greeting?name=' + quote('<script>'))[2], 'escaped value visible')
            check(request('/examples/greeting?name[]=x')[0] == 200, 'array name handled')
            check(request('/examples/greeting', 'POST')[0] == 200, 'POST delivered')
            check(request('/docs', 'PUT')[0] == 405, 'PUT rejected')
            for path in ['/config.php', '/autoload.php', '/src/Site.php', '/vendor/autoload.php', '/partials/header.php', '/pages/index.php', '/public/index.php']:
                check(request(path)[0] == 404, 'private file inaccessible: ' + path)
            for path in ['/../config.php', '/%2e%2e/config.php', '/%252e%252e/config.php', '/docs%2findex.php', '/.git/config', '/_private/test']:
                check(request(path)[0] in (400, 404), 'unsafe path rejected: ' + path)
            check(request('/assets/secret.php')[0] == 404, 'PHP asset cannot execute')
            check(request('/assets/../../config.php')[0] == 404, 'static asset traversal rejected')
            check(request('/missing')[0] == 404, 'real custom 404')
            check(request('/assets/site.css')[1]['content-type'].startswith('text/css'), 'CSS content type')
            check(request('/assets/site.css', 'HEAD')[2] == b'', 'asset HEAD empty')
            status, headers, body = request('/created')
            check(status == 201 and headers['content-type'].startswith('application/json') and body == b'{"ok":true}', 'page controls status and type')
            status, _, body = request('/failure')
            check(status == 500 and b'PRIVATE' not in body, 'production error hides details and partial output')
            check(request('/failure', 'HEAD')[2] == b'', 'error HEAD empty')
            # Exercise the exact same starter mounted under a path, without external dependencies.
            (site / 'config.local.php').write_text("<?php return ['base_path' => '/demo'];")
            check(request('/demo/docs')[0] == 200, 'subdirectory page')
            check(request('/demo')[1]['location'] == '/demo/', 'subdirectory homepage')
            check(request('/demo/hello')[1]['location'] == '/demo/examples/hello', 'subdirectory redirect')
            check(b'href="/demo/assets/site.css"' in request('/demo/')[2], 'subdirectory asset link')
            check(request('/demo/assets/site.css')[0] == 200, 'subdirectory asset served')
            check(request('/docs')[0] == 404, 'root outside mount unavailable')
            check(request('/demolition/docs')[0] == 404, 'mount boundary respected')
        finally:
            proc.terminate(); proc.wait(timeout=5)
            log.seek(0); output = log.read().decode()
            if 'Warning:' in output or 'Parse error:' in output or 'Fatal error:' in output:
                raise AssertionError('PHP emitted warnings/errors:\n' + output)
print(f'{checks} HTTP and fresh-download checks passed.')
