<?php
/* Blog posts, blog lists, search and 404 in the West & Ginos design. Used by the West & Ginos Site Design plugin. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$wg_blog_url = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
if ( is_singular( 'post' ) ) {
	$wg_title = single_post_title( '', false );
	$wg_kicker = get_the_date();
} elseif ( is_search() ) {
	$wg_title = 'Search results';
	$wg_kicker = 'For "' . get_search_query() . '"';
} elseif ( is_404() ) {
	$wg_title = 'Page not found';
	$wg_kicker = 'Sorry, we couldn\'t find that page.';
} elseif ( is_home() ) {
	$wg_title = 'Blog';
	$wg_kicker = 'Illinois injury, traffic and estate law, explained';
} else {
	$wg_title = wp_strip_all_tags( get_the_archive_title() );
	$wg_kicker = 'Blog';
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'wg wg-blog' ); ?>>
<?php
wp_body_open();
wg_part( 'header' );
?>
<section class="blog-hero"><div class="wrap">
	<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span>›</span><a href="<?php echo esc_url( $wg_blog_url ); ?>">Blog</a></nav>
	<span class="eyebrow"><?php echo esc_html( $wg_kicker ); ?></span>
	<h1 class="h-xl"><?php echo esc_html( $wg_title ); ?></h1>
</div></section>
<section class="band blog-band"><div class="wrap">
<?php if ( is_singular( 'post' ) ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
	<article class="wg-post">
		<?php if ( has_post_thumbnail() ) : ?><figure class="wg-post-img"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
		<div class="wg-prose"><?php the_content(); ?></div>
		<aside class="wg-post-cta">
			<b>Hurt in Illinois? Talk to Trent or Michael for free.</b>
			<span>Litchfield <a href="tel:+12173247777">(217) 324-7777</a> · Nokomis <a href="tel:+12175637777">(217) 563-7777</a></span>
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Get a free consultation</a>
		</aside>
	</article>
	<?php endwhile; ?>
<?php elseif ( is_404() ) : ?>
	<div class="wg-prose"><p>The page may have moved when we updated our website. Try the <a href="<?php echo esc_url( home_url( '/' ) ); ?>">homepage</a>, our <a href="<?php echo esc_url( $wg_blog_url ); ?>">blog</a>, or call us: Litchfield <a href="tel:+12173247777">(217) 324-7777</a>, Nokomis <a href="tel:+12175637777">(217) 563-7777</a>.</p></div>
<?php elseif ( have_posts() ) : ?>
	<div class="wg-cards">
	<?php while ( have_posts() ) : the_post(); ?>
		<a class="wg-card" href="<?php the_permalink(); ?>">
			<?php if ( has_post_thumbnail() ) : ?><span class="wg-card-img"><?php the_post_thumbnail( 'medium_large' ); ?></span><?php endif; ?>
			<span class="wg-card-body"><small><?php echo esc_html( get_the_date() ); ?></small><b><?php the_title(); ?></b><span><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></span></span>
		</a>
	<?php endwhile; ?>
	</div>
	<nav class="wg-pager"><?php echo paginate_links( array( 'prev_text' => '‹ Newer', 'next_text' => 'Older ›' ) ); // phpcs:ignore ?></nav>
<?php else : ?>
	<div class="wg-prose"><p>Nothing found. Try the <a href="<?php echo esc_url( $wg_blog_url ); ?>">blog</a>.</p></div>
<?php endif; ?>
</div></section>
<?php
wg_part( 'footer' );
wp_footer();
?>
</body>
</html>
