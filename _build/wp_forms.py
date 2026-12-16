#!/usr/bin/env python3
"""Turn the design's static forms into Contact Form 7 forms.

Imported by wp_build.py. convert(form_html) -> (key, cf7_template, html_class, case_default).
Forms with the same key share one CF7 form; the preselected case type is passed through the
shortcode's case="..." attribute (the plugin whitelists it for CF7's default:shortcode_attr).
"""
import hashlib, html, re

def _attrs(tag):
    return dict(re.findall(r'([a-zA-Z-]+)(?:="([^"]*)")?', tag))

def _field_name(id_, label):
    base = {'who': 'your-name', 'name': 'your-name', 'email': 'your-email', 'phone': 'your-phone',
            'type': 'case-type', 'msg': 'your-message', 'office': 'office', 'firm': 'your-firm'}
    key = id_.split('-', 1)[-1]
    return base.get(key, re.sub(r'[^a-z0-9]+', '-', label.lower()).strip('-') or key)

def convert(form):
    cls = re.search(r'<form class="([^"]*)"', form).group(1).replace('js-form', '').strip()
    body = re.sub(r'^<form[^>]*>|</form>$', '', form.strip()).strip()
    body = re.sub(r'\s*<p class="form-note"[^>]*>.*?</p>', '', body, flags=re.S)
    case_default = ''

    def inp(m):
        a = _attrs(m.group(0))
        id_ = a.get('id', 'f')
        kind = {'email': 'email', 'tel': 'tel'}.get(a.get('type', 'text'), 'text')
        req = '*' if 'required' in a or kind in ('email', 'tel') or id_.endswith(('who', 'name')) else ''
        opts = [f'id:{id_}']
        if a.get('autocomplete') and a['autocomplete'] != 'off':
            opts.append('autocomplete:' + a['autocomplete'])
        return f'[{kind}{req} {_field_name(id_, "")} {" ".join(opts)}]'
    body = re.sub(r'<input[^>]*>', inp, body)

    def sel(m):
        nonlocal case_default
        a = _attrs(m.group(1))
        id_ = a.get('id', 's')
        options = re.findall(r'<option( selected)?>([^<]*)</option>', m.group(2))
        vals = [html.unescape(v) for _, v in options]
        for s, v in options:
            if s and _field_name(id_, '') == 'case-type':
                case_default = html.unescape(v)
        extra = ' default:shortcode_attr' if _field_name(id_, '') == 'case-type' else ''
        quoted = ' '.join('"' + v.replace('"', '') + '"' for v in vals)
        return f'[select {_field_name(id_, "")} id:{id_}{extra} {quoted}]'
    body = re.sub(r'<select([^>]*)>(.*?)</select>', sel, body, flags=re.S)

    def ta(m):
        a = _attrs(m.group(1))
        id_ = a.get('id', 't')
        ph = f' placeholder "{a["placeholder"]}"' if a.get('placeholder') else ''
        return f'[textarea {_field_name(id_, "")} id:{id_} x{a.get("rows", "4")}{ph}]'
    body = re.sub(r'<textarea([^>]*)></textarea>', ta, body)

    body = re.sub(r'<button class="([^"]*)" type="submit">([^<]*)</button>',
                  lambda m: '[submit ' + ' '.join('class:' + c for c in m.group(1).split()) + ' "' + html.unescape(m.group(2)) + '"]', body)
    body = re.sub(r'\n\s*', '\n', body)
    key = hashlib.sha1((cls + body).encode()).hexdigest()[:10]
    return key, body, cls, case_default
