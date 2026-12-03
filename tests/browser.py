#!/usr/bin/env python3
"""Optional browser QA. Requires Playwright and an installed Chromium browser."""
import argparse
from pathlib import Path
from playwright.sync_api import sync_playwright

parser = argparse.ArgumentParser()
parser.add_argument('--url', default='http://localhost:3000')
parser.add_argument('--chromium', default='/usr/bin/chromium')
parser.add_argument('--output', type=Path, default=Path('/tmp/cornerstone-review'))
args = parser.parse_args()
args.output.mkdir(parents=True, exist_ok=True)
paths = ['/', '/docs', '/docs/pages', '/docs/urls', '/docs/redirects', '/docs/hosting', '/examples', '/examples/source?example=greeting', '/download', '/examples/includes', '/examples/greeting', '/missing']
errors = []
count = 0
with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=args.chromium, headless=True, args=['--no-sandbox'])
    page = browser.new_page()
    page.on('pageerror', lambda error: errors.append(str(error)))
    for width in [375, 768, 1440]:
        page.set_viewport_size({'width':width, 'height':900})
        for path in paths:
            response = page.goto(args.url + path)
            assert response.status == (404 if path == '/missing' else 200), path
            assert page.locator('h1').count() == 1, path + ' one main heading'
            assert page.evaluate('document.documentElement.scrollWidth <= innerWidth'), f'Horizontal page overflow: {path} at {width}'
            count += 1
            if path == '/' and width in [375,1440]:
                page.screenshot(path=str(args.output / f'homepage-{width}.png'), full_page=True)
            if path == '/docs' and width == 375:
                page.screenshot(path=str(args.output / 'docs-375.png'), full_page=True)
    page.goto(args.url + '/examples')
    # Displayed source must be byte-for-byte the actual example source.
    source = page.locator('#greeting pre code').inner_text()
    expected = (Path(__file__).resolve().parents[1] / 'pages/examples/greeting.php').read_text()
    assert source == expected, 'live source matches actual file'
    page.locator('#greeting a', has_text='Open the page').click()
    page.get_by_label('Your name', exact=True).fill('<b>Sam</b>')
    page.get_by_role('button', name='Say hello').click()
    assert page.get_by_role('heading', level=1).inner_text() == 'Hello, <b>Sam</b>.'
    assert page.locator('h1 b').count() == 0, 'user content is text, not markup'
    page.goto(args.url + '/docs')
    page.keyboard.press('Tab')
    assert page.evaluate('document.activeElement.textContent') == 'Skip to content', 'keyboard skip link first'
    page.keyboard.press('Enter')
    assert page.evaluate('location.hash') == '#main', 'skip link destination'
    page.goto(args.url + '/download')
    with page.expect_download() as event:
        page.get_by_role('link', name='Download the starter', exact=True).click()
    download = event.value
    download.save_as(str(args.output / 'browser-download.zip'))
    assert (args.output / 'browser-download.zip').stat().st_size > 10000
    assert not errors, errors
    browser.close()
print(f'{count} page/viewport combinations passed; source fidelity, escaped form, keyboard navigation, and download passed.')
