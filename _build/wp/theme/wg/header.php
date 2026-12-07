<?php $wg_root = esc_url( home_url( '/' ) ); $wg_img = esc_url( get_stylesheet_directory_uri() . '/wg/img/' ); ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'wg' ); ?>>
<?php wp_body_open(); ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="two" viewBox="0 0 400 300"><g fill="#0b1520" fill-opacity=".72"><circle cx="135" cy="92" r="34"/><path d="M60 300c0-80 30-150 75-150s75 70 75 150z"/><circle cx="268" cy="112" r="32"/><path d="M196 300c0-72 30-136 72-136s72 64 72 136z"/></g></symbol>
    <symbol id="one" viewBox="0 0 400 300"><g fill="#0b1520" fill-opacity=".72"><circle cx="200" cy="96" r="38"/><path d="M110 300c0-90 38-162 90-162s90 72 90 162z"/></g></symbol>
    <symbol id="three" viewBox="0 0 400 300"><g fill="#0b1520" fill-opacity=".7"><circle cx="105" cy="122" r="27"/><path d="M45 300c0-70 25-128 60-128s60 58 60 128z"/><circle cx="200" cy="104" r="30"/><path d="M134 300c0-76 28-142 66-142s66 66 66 142z"/><circle cx="296" cy="122" r="27"/><path d="M236 300c0-70 25-128 60-128s60 58 60 128z"/></g></symbol>
    <symbol id="team" viewBox="0 0 400 300"><g fill="#0b1520" fill-opacity=".7"><circle cx="60" cy="150" r="20"/><path d="M18 300c0-56 18-104 42-104s42 48 42 104z"/><circle cx="128" cy="138" r="22"/><path d="M82 300c0-60 20-112 46-112s46 52 46 112z"/><circle cx="200" cy="130" r="23"/><path d="M152 300c0-64 22-118 48-118s48 54 48 118z"/><circle cx="272" cy="138" r="22"/><path d="M226 300c0-60 20-112 46-112s46 52 46 112z"/><circle cx="340" cy="150" r="20"/><path d="M298 300c0-56 18-104 42-104s42 48 42 104z"/></g></symbol>
    <symbol id="i-car" viewBox="0 0 48 48"><path d="M8 30l4-11c.6-1.8 2.3-3 4.2-3h15.6c1.9 0 3.6 1.2 4.2 3l4 11v8h-5v-3H13v3H8z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><circle cx="15" cy="30" r="2.5" fill="currentColor"/><circle cx="33" cy="30" r="2.5" fill="currentColor"/></symbol>
    <symbol id="i-truck" viewBox="0 0 48 48"><path d="M4 12h24v20H4zM28 20h9l7 7v5H28z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><circle cx="12" cy="35" r="4" fill="none" stroke="currentColor" stroke-width="3"/><circle cx="36" cy="35" r="4" fill="none" stroke="currentColor" stroke-width="3"/></symbol>
    <symbol id="i-moto" viewBox="0 0 48 48"><circle cx="11" cy="32" r="7" fill="none" stroke="currentColor" stroke-width="3"/><circle cx="37" cy="32" r="7" fill="none" stroke="currentColor" stroke-width="3"/><path d="M11 32l9-12h9l8 12M24 20l-3-6h-5M29 20h6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></symbol>
    <symbol id="i-dog" viewBox="0 0 48 48"><path d="M10 20c0-6 5-10 11-10h3l4-4 2 6c5 2 8 6 8 12v4l-5 3v9h-6v-7H17v7h-6v-9c-2-2-3-5-3-8z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><circle cx="30" cy="18" r="2" fill="currentColor"/></symbol>
    <symbol id="i-fall" viewBox="0 0 48 48"><circle cx="30" cy="9" r="4" fill="currentColor"/><path d="M28 15l-8 9 8 5-4 11M20 24l-9-3M28 29l9 3M6 42h36" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></symbol>
    <symbol id="i-heart" viewBox="0 0 48 48"><path d="M24 40S7 30 7 18a9 9 0 0117-4 9 9 0 0117 4c0 12-17 22-17 22z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></symbol>
    <symbol id="i-walk" viewBox="0 0 48 48"><circle cx="26" cy="8" r="4" fill="currentColor"/><path d="M24 15l-6 12 7 4-3 12M24 15l7 9 6 1M18 27l-6 2" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></symbol>
    
    <symbol id="i-boat" viewBox="0 0 48 48"><path d="M6 30h36l-5 8H11zM24 30V8l12 18H24M4 42c4 0 4-2 8-2s4 2 8 2 4-2 8-2 4 2 8 2 4-2 8-2" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/></symbol>
    
    
    <symbol id="i-glass" viewBox="0 0 48 48"><path d="M12 6h24l-3 16a9 9 0 0 1-18 0zM24 31v11M16 42h16M13 14h22" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"/></symbol>
    <symbol id="i-plus" viewBox="0 0 48 48"><rect x="8" y="8" width="32" height="32" rx="4" fill="none" stroke="currentColor" stroke-width="3"/><path d="M24 16v16M16 24h16" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/></symbol>
  </defs>
</svg>
<div class="site">
<!-- ========== HEADER ========== -->
<div class="topbar"><div class="wrap">
  <div><strong>Litchfield</strong> (217) 324-7777 &nbsp;|&nbsp; <strong>Nokomis</strong> (217) 563-7777<a class="espanol" href="<?php echo $wg_root; ?>#attorneys" lang="es">Se habla español</a></div>
  <div class="topbar-right"><span class="promise">Phones answered 24/7 &nbsp;·&nbsp; Calls returned the same business day</span><a class="paybill" href="https://secure.lawpay.com/pages/wglawoffice/operating" target="_blank" rel="noopener">Pay My Bill</a></div>
</div></div>
<header class="main"><div class="wrap">
  <a class="logo" href="<?php echo $wg_root; ?>" aria-label="Law Offices of West &amp; Ginos, LLC home"><img src="<?php echo $wg_img; ?>logo-white.svg" alt="Law Offices of West &amp; Ginos, LLC"></a>
  <nav class="primary" aria-label="Main">
    <div class="dd"><a href="<?php echo $wg_root; ?>why-choose-us/">Why Choose Us</a><div class="dd-menu"><a href="<?php echo $wg_root; ?>why-choose-us/">Why Choose Us</a><a href="<?php echo $wg_root; ?>attorneys/trent-west/">Trent S. West</a><a href="<?php echo $wg_root; ?>attorneys/michael-ginos/">Michael G. Ginos</a><a href="#">Meet Our Team</a><a href="<?php echo $wg_root; ?>#results">Results</a><a href="<?php echo $wg_root; ?>reviews/">Reviews</a></div></div>
    <div class="dd"><a href="<?php echo $wg_root; ?>#cases">Injury Cases</a><div class="dd-menu"><a href="<?php echo $wg_root; ?>car-accidents/">Car Accidents</a><a href="<?php echo $wg_root; ?>truck-accidents/">Truck Accidents</a><a href="<?php echo $wg_root; ?>motorcycle-accidents/">Motorcycle Accidents</a><a href="<?php echo $wg_root; ?>dog-bites/">Dog Bites</a><a href="<?php echo $wg_root; ?>slip-trip-fall/">Slip, Trip &amp; Fall</a><a href="<?php echo $wg_root; ?>pedestrian-accidents/">Pedestrian Accidents</a><a href="<?php echo $wg_root; ?>wrongful-death/">Wrongful Death</a><a href="<?php echo $wg_root; ?>catastrophic-injury/">Catastrophic Injury</a><a href="<?php echo $wg_root; ?>boating-accidents/">Boating Accidents</a><a href="<?php echo $wg_root; ?>dram-shop/">Dram Shop</a><a href="<?php echo $wg_root; ?>workers-compensation/">Workers' Compensation</a><a href="<?php echo $wg_root; ?>mesothelioma/">Mesothelioma</a><a href="<?php echo $wg_root; ?>nursing-home-abuse/">Nursing Home Abuse</a><a href="<?php echo $wg_root; ?>product-liability/">Product Liability</a></div></div>
    <a href="<?php echo $wg_root; ?>traffic-criminal/">Traffic &amp; Criminal</a>
    <div class="dd"><a href="<?php echo $wg_root; ?>estate-planning/">Estate Law</a><div class="dd-menu"><a href="<?php echo $wg_root; ?>estate-planning/">Estate Planning</a><a href="<?php echo $wg_root; ?>probate/">Probate</a></div></div>
    <a href="<?php echo $wg_root; ?>attorney-referrals/">Attorney Referrals</a><a href="<?php echo $wg_root; ?>contact/">Contact</a>
  </nav>
  <a class="hdr-call" href="tel:+12173247777"><small>Free injury consultation</small><span>(217) 324-7777</span></a>
  <button class="menu-btn" type="button" id="menu-btn" aria-expanded="false" aria-controls="mnav">Menu</button>
</div>
<nav class="mnav" id="mnav" aria-label="Mobile" hidden>
  <div class="mnav-in">
    <details><summary>Why Choose Us</summary><a href="<?php echo $wg_root; ?>why-choose-us/">Why Choose Us</a><a href="<?php echo $wg_root; ?>attorneys/trent-west/">Trent S. West</a><a href="<?php echo $wg_root; ?>attorneys/michael-ginos/">Michael G. Ginos</a><a href="#">Meet Our Team</a><a href="<?php echo $wg_root; ?>#results">Results</a><a href="<?php echo $wg_root; ?>reviews/">Reviews</a></details>
    <details><summary>Injury Cases</summary><a href="<?php echo $wg_root; ?>car-accidents/">Car Accidents</a><a href="<?php echo $wg_root; ?>truck-accidents/">Truck Accidents</a><a href="<?php echo $wg_root; ?>motorcycle-accidents/">Motorcycle Accidents</a><a href="<?php echo $wg_root; ?>dog-bites/">Dog Bites</a><a href="<?php echo $wg_root; ?>slip-trip-fall/">Slip, Trip &amp; Fall</a><a href="<?php echo $wg_root; ?>pedestrian-accidents/">Pedestrian Accidents</a><a href="<?php echo $wg_root; ?>wrongful-death/">Wrongful Death</a><a href="<?php echo $wg_root; ?>catastrophic-injury/">Catastrophic Injury</a><a href="<?php echo $wg_root; ?>boating-accidents/">Boating Accidents</a><a href="<?php echo $wg_root; ?>dram-shop/">Dram Shop</a><a href="<?php echo $wg_root; ?>workers-compensation/">Workers' Compensation</a><a href="<?php echo $wg_root; ?>mesothelioma/">Mesothelioma</a><a href="<?php echo $wg_root; ?>nursing-home-abuse/">Nursing Home Abuse</a><a href="<?php echo $wg_root; ?>product-liability/">Product Liability</a></details>
    <a class="mtop" href="<?php echo $wg_root; ?>traffic-criminal/">Traffic &amp; Criminal</a>
    <details><summary>Estate Law</summary><a href="<?php echo $wg_root; ?>estate-planning/">Estate Planning</a><a href="<?php echo $wg_root; ?>probate/">Probate</a></details>
    <a class="mtop" href="<?php echo $wg_root; ?>attorney-referrals/">Attorney Referrals</a>
    <a class="mtop" href="<?php echo $wg_root; ?>contact/">Contact</a>
    <a class="mtop" href="https://secure.lawpay.com/pages/wglawoffice/operating" target="_blank" rel="noopener">Pay My Bill</a>
  </div>
</nav>
</header>
