<?php
/* West & Ginos (new design) page template, used by the West & Ginos Site Design plugin. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'wg' ); ?>>
<?php
wp_body_open();
wg_part( 'header' );
while ( have_posts() ) {
	the_post();
	the_content();
}
wg_part( 'footer' );
wp_footer();
?>
</body>
</html>
