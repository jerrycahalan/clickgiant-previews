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
import json, os, re, shutil, sys, zipfile
from html import unescape as html_unescape
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from wp_forms import convert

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

FORMS = {}   # key -> CF7 form: created/updated in WordPress by the plugin's sync ({"forms":true})
LABELS = {'your-name': 'Name', 'your-email': 'Email', 'your-phone': 'Phone', 'case-type': 'Case type',
          'office': 'Preferred office', 'your-firm': 'Firm', 'your-message': 'Message'}

def cf7(m):
    key, tpl, cls, case = convert(m.group(0))
    fields = re.findall(r'\[(?:text|email|tel|select|textarea)\*? ([a-z-]+)', tpl)
    FORMS.setdefault(key, {'title': 'wg-' + key, 'template': tpl,
        'subject': 'New website lead: [your-name]' + (' ([case-type])' if 'case-type' in fields else ''),
        'body': '\n'.join(f'{LABELS.get(f, f)}: [{f}]' for f in fields) + '\n\nSent from: [_url]\n-- \nWebsite form on [_site_title]'})
    case_attr = f' case-type="{case}"' if case else ''
    return f'[contact-form-7 title="wg-{key}" html_class="{cls}"{case_attr}]'

def page_body(html):
    html = re.sub(r'<form .*?</form>', cf7, html, flags=re.S)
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
.ph.s-street img.photo,.ph.s-team img.photo,.ph img.photo[src*="partners-montgomery"]{object-position:50% 10%}
.ph img.photo[src*="courthouse-steps"]{object-position:50% 32%}
/* Contact Form 7 inside the design's forms */
.wpcf7-form-control-wrap{display:block}
.wpcf7 .hidden-fields-container{display:none}
.wpcf7-not-valid-tip{display:block;margin-top:4px;font-size:12.5px;color:#c0392b}
.wpcf7-response-output{grid-column:1/-1;margin:10px 0 0!important;padding:10px 12px!important;border-radius:4px;font-size:14px}
.wpcf7-spinner{display:none}
.formbar input.btn,.formcard input.btn{cursor:pointer}
.wpcf7 input.btn-primary,.wpcf7 input.btn-primary:focus{background:var(--blue)!important;color:#fff!important;border:2px solid var(--blue)!important;font:700 15px/1 var(--f-body)!important;letter-spacing:.06em;text-transform:uppercase;padding:0 26px!important;border-radius:4px}
.wpcf7 input.btn-primary:hover{filter:brightness(1.08)}
.formcard .wpcf7-form-control-wrap + br{display:none}
.formbar .field .wpcf7-form-control-wrap{position:absolute!important;left:0!important;right:0!important;bottom:0!important;height:50px}
.formbar .field .wpcf7-form-control-wrap .wpcf7-not-valid-tip{position:absolute;top:100%;left:0;white-space:nowrap}
.formcard input.btn-primary{width:100%;height:54px;margin-top:4px;box-sizing:border-box;white-space:normal;line-height:1.15!important}
.wpcf7,.wpcf7 form,.wpcf7 .field,.wpcf7-form-control-wrap{min-width:0;max-width:100%}
.wpcf7 input,.wpcf7 select,.wpcf7 textarea{box-sizing:border-box;max-width:100%;min-width:0}
/* Blog posts, blog lists, search, 404 (blog-wg.php) */
.blog-hero{background:var(--ink);color:#fff;padding-block:64px 56px}
.blog-hero .h-xl{margin:14px 0 0;max-width:22ch;font-size:clamp(36px,4.6cqi,60px)}
.blog-band{background:var(--paper)}
.wg-post{max-width:820px;margin:0 auto;background:#fff;border:1.5px solid var(--line);border-radius:6px;overflow:hidden}
.wg-post-img{margin:0}.wg-post-img img{display:block;width:100%;height:auto;max-height:460px;object-fit:cover}
.wg-prose{padding:40px clamp(20px,4cqi,56px);font-size:17px;line-height:1.7;color:var(--text);max-width:820px;margin:0 auto}
.wg-prose h2,.wg-prose h3{font-family:var(--f-display);text-transform:uppercase;color:var(--navy);line-height:1.05;margin:1.6em 0 .5em}
.wg-prose h2{font-size:32px}.wg-prose h3{font-size:24px}
.wg-prose a{color:var(--blue)}.wg-prose img{max-width:100%;height:auto}
.wg-prose ul,.wg-prose ol{padding-left:1.3em}
.wg-post-cta{display:grid;gap:10px;justify-items:start;margin:0 clamp(20px,4cqi,56px) 40px;padding:24px;border-radius:6px;background:var(--navy);color:var(--on-dark)}
.wg-post-cta b{font:800 24px/1.1 var(--f-display);text-transform:uppercase;color:#fff}.wg-post-cta a{color:#fff}
.wg-cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
.wg-card{display:flex;flex-direction:column;background:#fff;border:1.5px solid var(--line);border-radius:6px;overflow:hidden;text-decoration:none;color:var(--text)}
.wg-card:hover{border-color:var(--blue)}
.wg-card-img img{display:block;width:100%;aspect-ratio:16/9;object-fit:cover;height:auto}
.wg-card-body{display:grid;gap:8px;padding:20px}.wg-card-body small{color:var(--muted)}
.wg-card-body b{font:800 22px/1.1 var(--f-display);text-transform:uppercase;color:var(--navy)}
.wg-pager{display:flex;gap:10px;justify-content:center;margin-top:36px}.wg-pager a,.wg-pager span{padding:8px 12px;border:1.5px solid var(--line);border-radius:4px;background:#fff;color:var(--navy);text-decoration:none}
@container site (max-width:900px){.wg-cards{grid-template-columns:minmax(0,1fr)}}
'''
write(os.path.join(D, 'site.css'), css)

pages = []
for body, out, title, label in PAGES:
    path = out[:-len('index.html')].strip('/')
    slug = path.split('/')[-1] if path else 'home'
    parent = path.split('/')[0] if '/' in path else ''
    clean = 'Home' if slug == 'home' else re.sub(r'\s*\|\s*West &amp; Ginos Preview$', '', title).replace('&amp;', '&')
    src_html = read(HERE, 'pages', body)
    write(os.path.join(OUT, 'pages', slug + '.html'), page_body(src_html))
    lede = re.search(r'<p class="lede"[^>]*>(.*?)</p>', src_html, re.S)
    desc = re.sub(r'\s+', ' ', re.sub(r'<[^>]+>', '', lede.group(1))).strip() if lede else ''
    desc = (desc[:152].rsplit(' ', 1)[0] + '...') if len(desc) > 155 else desc
    seo = 'Personal Injury Lawyers in Litchfield & Nokomis, IL | West & Ginos' if slug == 'home' else clean + ' | West & Ginos Law'
    pages.append({'slug': slug, 'parent': parent, 'title': clean, 'file': 'pages/' + slug + '.html', 'seo_title': seo, 'seo_desc': html_unescape(desc)})
write(os.path.join(OUT, 'pages.json'), json.dumps(pages, indent=1))
write(os.path.join(OUT, 'forms.json'), json.dumps(FORMS, indent=1))

plug = os.path.join(HERE, 'wp-plugin', 'wg-site')
with zipfile.ZipFile(os.path.join(OUT, 'wg-site.zip'), 'w', zipfile.ZIP_DEFLATED) as z:
    for f in sorted(os.listdir(plug)):
        z.write(os.path.join(plug, f), 'wg-site/' + f)
print('design: 4 files | pages:', len(pages), '| plugin zip:', sorted(os.listdir(plug)))
