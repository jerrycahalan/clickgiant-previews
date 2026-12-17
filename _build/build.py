#!/usr/bin/env python3
"""Assemble West & Ginos preview pages from shared partials.

Usage: python3 _build/build.py   (run from the repo root)
Each entry in PAGES: (body file, output path, page title, review-bar label).
"""
import os
HERE = os.path.dirname(os.path.abspath(__file__))
SITE = os.path.join(HERE, '..', 'west-ginos')
PAGES = [
    ('home.html', 'index.html', 'West &amp; Ginos Homepage A', 'Homepage (approved)'),
    ('car-accidents.html', 'car-accidents/index.html', 'Car Accident Lawyers | West &amp; Ginos Preview', 'Car Accidents page (approved)'),
    ('truck-accidents.html', 'truck-accidents/index.html', 'Truck Accident Lawyers | West &amp; Ginos Preview', 'Truck Accidents page (draft 1)'),
    ('dog-bites.html', 'dog-bites/index.html', 'Dog Bite Lawyers | West &amp; Ginos Preview', 'Dog Bites page (draft 1)'),
    ('slip-trip-fall.html', 'slip-trip-fall/index.html', 'Slip, Trip &amp; Fall Lawyers | West &amp; Ginos Preview', 'Slip, Trip &amp; Fall page (draft 1)'),
    ('traffic-criminal.html', 'traffic-criminal/index.html', 'Traffic &amp; Criminal Defense | West &amp; Ginos Preview', 'Traffic &amp; Criminal page (draft 1)'),
    ('estate-planning.html', 'estate-planning/index.html', 'Estate Planning | West &amp; Ginos Preview', 'Estate Planning page (draft 1)'),
    ('probate.html', 'probate/index.html', 'Probate | West &amp; Ginos Preview', 'Probate page (draft 1)'),
    ('why-choose-us.html', 'why-choose-us/index.html', 'Why Choose Us | West &amp; Ginos Preview', 'Why Choose Us page (approved)'),
    ('trent-west.html', 'attorneys/trent-west/index.html', 'Trent S. West | West &amp; Ginos Preview', 'Trent West bio (approved)'),
    ('michael-ginos.html', 'attorneys/michael-ginos/index.html', 'Michael G. Ginos | West &amp; Ginos Preview', 'Michael Ginos bio (draft 2)'),
    ('reviews.html', 'reviews/index.html', 'Client Reviews | West &amp; Ginos Preview', 'Reviews page (draft 1)'),
    ('thank-you.html', 'thank-you/index.html', 'Thank You | West &amp; Ginos Preview', 'Thank-you page (draft 1)'),
    ('contact.html', 'contact/index.html', 'Contact Us | West &amp; Ginos Preview', 'Contact page (draft 1)'),
    ('attorney-referrals.html', 'attorney-referrals/index.html', 'Attorney Referrals | West &amp; Ginos Preview', 'Attorney Referrals page (draft 1)'),
    ('workers-compensation.html', 'workers-compensation/index.html', "Workers' Compensation Lawyers | West &amp; Ginos Preview", "Workers' Compensation page (draft 1)"),
    ('mesothelioma.html', 'mesothelioma/index.html', 'Mesothelioma Lawyers | West &amp; Ginos Preview', 'Mesothelioma page (draft 1)'),
    ('nursing-home-abuse.html', 'nursing-home-abuse/index.html', 'Nursing Home Abuse Lawyers | West &amp; Ginos Preview', 'Nursing Home Abuse page (draft 1)'),
    ('product-liability.html', 'product-liability/index.html', 'Product Liability Lawyers | West &amp; Ginos Preview', 'Product Liability page (draft 1)'),
    ('motorcycle-accidents.html', 'motorcycle-accidents/index.html', 'Motorcycle Accident Lawyers | West &amp; Ginos Preview', 'Motorcycle Accidents page (draft 1)'),
    ('pedestrian-accidents.html', 'pedestrian-accidents/index.html', 'Pedestrian Accident Lawyers | West &amp; Ginos Preview', 'Pedestrian Accidents page (draft 1)'),
    ('wrongful-death.html', 'wrongful-death/index.html', 'Wrongful Death Lawyers | West &amp; Ginos Preview', 'Wrongful Death page (draft 1)'),
    ('catastrophic-injury.html', 'catastrophic-injury/index.html', 'Catastrophic Injury Lawyers | West &amp; Ginos Preview', 'Catastrophic Injury page (draft 1)'),
    ('boating-accidents.html', 'boating-accidents/index.html', 'Boating Accident Lawyers | West &amp; Ginos Preview', 'Boating Accidents page (draft 1)'),
    ('dram-shop.html', 'dram-shop/index.html', 'Dram Shop Lawyers | West &amp; Ginos Preview', 'Dram Shop page (draft 1)'),
    ('litchfield-il.html', 'litchfield-il/index.html', 'Litchfield Personal Injury Lawyers | West &amp; Ginos Preview', 'Litchfield page (draft 1)'),
    ('nokomis-il.html', 'nokomis-il/index.html', 'Nokomis Personal Injury Lawyers | West &amp; Ginos Preview', 'Nokomis page (draft 1)'),
    ('hillsboro-il.html', 'hillsboro-il/index.html', 'Hillsboro Personal Injury Lawyers | West &amp; Ginos Preview', 'Hillsboro page (draft 1)'),
    ('carlinville-il.html', 'carlinville-il/index.html', 'Carlinville Personal Injury Lawyers | West &amp; Ginos Preview', 'Carlinville page (draft 1)'),
    ('springfield-il.html', 'springfield-il/index.html', 'Springfield Personal Injury Lawyers | West &amp; Ginos Preview', 'Springfield page (draft 1)'),
    ('edwardsville-il.html', 'edwardsville-il/index.html', 'Edwardsville Personal Injury Lawyers | West &amp; Ginos Preview', 'Edwardsville page (draft 1)'),
    ('taylorville-il.html', 'taylorville-il/index.html', 'Taylorville Personal Injury Lawyers | West &amp; Ginos Preview', 'Taylorville page (draft 1)'),
    ('vandalia-il.html', 'vandalia-il/index.html', 'Vandalia Personal Injury Lawyers | West &amp; Ginos Preview', 'Vandalia page (draft 1)'),
    ('effingham-il.html', 'effingham-il/index.html', 'Effingham Personal Injury Lawyers | West &amp; Ginos Preview', 'Effingham page (draft 1)'),
    ('greenville-il.html', 'greenville-il/index.html', 'Greenville Personal Injury Lawyers | West &amp; Ginos Preview', 'Greenville page (draft 1)'),
    ('staunton-il.html', 'staunton-il/index.html', 'Staunton Personal Injury Lawyers | West &amp; Ginos Preview', 'Staunton page (draft 1)'),
    ('mt-olive-il.html', 'mt-olive-il/index.html', 'Mt. Olive Personal Injury Lawyers | West &amp; Ginos Preview', 'Mt. Olive page (draft 1)'),
]
HEAD = '''<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow, noarchive">
<title>{title}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Public+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap">
<link rel="stylesheet" href="{{ROOT}}assets/site.css">
</head>
<body>
'''
def part(name):
    with open(os.path.join(HERE, 'partials', name + '.html')) as f:
        return f.read()
for body, out, title, label in PAGES:
    depth = out.count('/')
    root = '../' * depth
    with open(os.path.join(HERE, 'pages', body)) as f:
        content = f.read()
    html = (HEAD.replace("{title}", title) + part('icons') + part('review').replace('{{PAGE_LABEL}}', label)
            + '<div class="stage" id="stage">\n<div class="site">\n' + part('header') + content
            + part('footer') + '</div><!-- .site -->\n</div><!-- .stage -->\n' + part('script') + '</body>\n</html>\n')
    html = html.replace('{{ROOT}}', root)
    dest = os.path.join(SITE, out)
    os.makedirs(os.path.dirname(dest), exist_ok=True)
    with open(dest, 'w') as f:
        f.write(html)
    print('built', out, len(html) // 1024, 'KB')
