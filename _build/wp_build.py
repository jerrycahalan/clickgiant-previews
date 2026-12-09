#!/usr/bin/env python3
"""Turn the approved West & Ginos mockup into WordPress pieces.

Usage: python3 _build/wp_build.py   (run from the repo root, after build.py)

Writes _build/wp/ (never edit by hand; the partials and pages in _build/ stay the single source):
  design/header.html, footer.html, site.css, site.js   pulled by the plugin's sync ({"design":true})
  pages/<slug>.html + pages.json                        pulled by the plugin's sync ({"pages":true})
  wg-site.zip    the "West & Ginos Site Design" plugin, zipped from _build/wp-plugin/wg-site/.
                 Uploaded once in WP admin (Plugins > Add New > Upload). Design and page changes
                 then reach staging through the sync, with no plugin re-upload.
Links are root-relative ("{{ROOT}}" in header/footer becomes home_url('/') at render time).
Images point at the media library (/wp-content/uploads/2026/12/).
"""
import json, os, re, shutil, zipfile

HERE = os.path.dirname(os.path.abspath(__file__))
REPO = os.path.join(HERE, '..')
OUT = os.path.join(HERE, 'wp')
UPLOADS = '/wp-content/uploads/2026/12/'

src = open(os.path.join(HERE, 'build.py')).read()
PAGES = eval(src[src.index('PAGES = [') + 8: src.index(']\nHEAD') + 1])

def read(*p):
    with open(os.path.join(*p)) as f:
        return f.read()

def write(path, text):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'w') as f:
        f.write(text)

G_DATA = re.compile(r'data:image/png;base64,[A-Za-z0-9+/=]+')

def page_body(html):
    html = html.replace('{{ROOT}}assets/img/', UPLOADS)
    html = G_DATA.sub(UPLOADS + 'google-g.png', html)
    return html.replace('{{ROOT}}', '/')

def part(html):
    html = html.replace('{{ROOT}}assets/img/', UPLOADS)
    # Pages that exist in WordPress but have no mockup
    html = html.replace('<a href="#">Reviews</a>', '<a href="{{ROOT}}reviews/">Reviews</a>')
    return html

if os.path.isdir(OUT):
    shutil.rmtree(OUT)
D = os.path.join(OUT, 'design')

write(os.path.join(D, 'header.html'), read(HERE, 'partials', 'icons.html') + '<div class="site">\n' + part(read(HERE, 'partials', 'header.html')))
write(os.path.join(D, 'footer.html'), part(read(HERE, 'partials', 'footer.html')) + '</div><!-- .site -->\n')

js = read(HERE, 'partials', 'script.html').replace('<script>', '').replace('</script>', '')
skip = ('stage', 'v-desk', 'wgA-view', '#mobile', 'set(false)')   # preview-only desktop/mobile toggle
write(os.path.join(D, 'site.js'), '\n'.join(l for l in js.split('\n') if not any(s in l for s in skip)).strip() + '\n')

css = read(REPO, 'west-ginos', 'assets', 'site.css') + '''
/* ---- WordPress overrides (wp_build.py) ---- */
body.wg{background:var(--white)}
.wg .site img{max-width:100%}
'''
write(os.path.join(D, 'site.css'), css)

pages = []
for body, out, title, label in PAGES:
    path = out[:-len('index.html')].strip('/')
    slug = path.split('/')[-1] if path else 'home'
    parent = path.split('/')[0] if '/' in path else ''
    clean = 'Home' if slug == 'home' else re.sub(r'\s*\|\s*West &amp; Ginos Preview$', '', title).replace('&amp;', '&')
    write(os.path.join(OUT, 'pages', slug + '.html'), page_body(read(HERE, 'pages', body)))
    pages.append({'slug': slug, 'parent': parent, 'title': clean, 'file': 'pages/' + slug + '.html'})
write(os.path.join(OUT, 'pages.json'), json.dumps(pages, indent=1))

plug = os.path.join(HERE, 'wp-plugin', 'wg-site')
with zipfile.ZipFile(os.path.join(OUT, 'wg-site.zip'), 'w', zipfile.ZIP_DEFLATED) as z:
    for f in sorted(os.listdir(plug)):
        z.write(os.path.join(plug, f), 'wg-site/' + f)
print('design: 4 files | pages:', len(pages), '| plugin zip:', sorted(os.listdir(plug)))
