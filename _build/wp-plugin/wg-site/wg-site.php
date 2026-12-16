<?php
/**
 * Plugin Name: West & Ginos Site Design
 * Description: Renders the approved West & Ginos design on pages that use the "West & Ginos (new design)" template. The header, footer, styles and page bodies are synced from ClickGiant's design repo by an administrator (POST /wp-json/wg/v1/sync), so this plugin rarely needs updating.
 * Version: 1.1.0
 * Author: ClickGiant
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WG_SITE_DIR', plugin_dir_path( __FILE__ ) );
define( 'WG_SITE_REPO', 'https://raw.githubusercontent.com/jerrycahalan/clickgiant-previews/main/_build/wp/' );

/** True on a page that uses the new-design template. */
function wg_is_page() {
	return is_singular( 'page' ) && 'wg-page' === get_page_template_slug( get_queried_object_id() );
}

/** True on any screen this plugin renders: new-design pages, blog posts, blog lists, search and 404. */
function wg_is_custom() {
	if ( is_admin() || is_feed() || is_embed() ) {
		return false;
	}
	return wg_is_page() || is_singular( 'post' ) || is_home() || is_archive() || is_search() || is_404();
}

/** Folder (path, url) in uploads that holds the synced CSS and JS. */
function wg_asset_dir() {
	$u = wp_upload_dir();
	return array( $u['basedir'] . '/wg-site', $u['baseurl'] . '/wg-site' );
}

/** Print a synced header/footer part. */
function wg_part( $name ) {
	$html = (string) get_option( 'wg_site_' . $name, '' );
	echo str_replace( '{{ROOT}}', esc_url( home_url( '/' ) ), $html ); // phpcs:ignore -- admin-synced markup
}

/* Offer the template in the page editor and use it when chosen. */
add_filter( 'theme_page_templates', function ( $t ) {
	$t['wg-page'] = 'West & Ginos (new design)';
	return $t;
} );
add_filter( 'template_include', function ( $tpl ) {
	if ( wg_is_page() ) {
		return WG_SITE_DIR . 'page-wg.php';
	}
	return wg_is_custom() ? WG_SITE_DIR . 'blog-wg.php' : $tpl;
}, 99 );

/* Design assets. */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! wg_is_custom() ) {
		return;
	}
	list( , $url ) = wg_asset_dir();
	$ver = get_option( 'wg_site_version', '1' );
	wp_enqueue_style( 'wg-fonts', 'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Public+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap', array(), null );
	wp_enqueue_style( 'wg-site', $url . '/site.css', array( 'wg-fonts' ), $ver );
	wp_enqueue_script( 'wg-site', $url . '/site.js', array(), $ver, array( 'in_footer' => true ) );
}, 20 );

/* On the new-design template, drop the theme's CSS and JS so the approved design renders as-is. */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! wg_is_custom() ) {
		return;
	}
	$keep = '/^(wg-|admin-bar|dashicons|contact-form-7|wpcf7|swv|yoast|query-monitor)/';
	foreach ( wp_styles()->queue as $h ) {
		if ( ! preg_match( $keep, $h ) ) {
			wp_dequeue_style( $h );
		}
	}
	foreach ( wp_scripts()->queue as $h ) {
		if ( ! preg_match( $keep, $h ) ) {
			wp_dequeue_script( $h );
		}
	}
}, 9999 );

/* Page bodies are stored as finished HTML: no auto paragraphs or curly-quote rewriting. */
add_action( 'wp', function () {
	if ( wg_is_page() ) {
		remove_filter( 'the_content', 'wpautop' );
		remove_filter( 'the_content', 'wptexturize' );
	}
} );

/* Keep the Classic Editor on the Text tab for these pages so the Visual tab can't rewrite the HTML. */
add_filter( 'user_can_richedit', function ( $can ) {
	global $post;
	if ( $post && 'wg-page' === get_page_template_slug( $post ) ) {
		return false;
	}
	return $can;
} );

/* Contact Form 7: forms are written as finished markup (no auto paragraphs), and the
   shortcode's case-type="..." attribute preselects the case type (default:shortcode_attr). */
add_filter( 'wpcf7_autop_or_not', '__return_false' );
add_filter( 'shortcode_atts_wpcf7', function ( $out, $pairs, $atts ) {
	if ( isset( $atts['case-type'] ) ) {
		$out['case-type'] = $atts['case-type'];
	}
	return $out;
}, 10, 3 );

/** Fetch one file from the design repo; '' on failure. */
function wg_fetch( $file ) {
	$res = wp_remote_get( WG_SITE_REPO . $file . '?' . time(), array( 'timeout' => 20 ) );
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return '';
	}
	return wp_remote_retrieve_body( $res );
}

/**
 * Sync: POST /wp-json/wg/v1/sync (administrators only).
 * Body: {"design":true} pulls header, footer, CSS and JS.
 *       {"pages":true} or {"slugs":["home","car-accidents"]} creates or updates pages.
 */
add_action( 'rest_api_init', function () {
	register_rest_route( 'wg/v1', '/sync', array(
		'methods'             => 'POST',
		'permission_callback' => function () {
			return current_user_can( 'manage_options' );
		},
		'callback'            => 'wg_sync',
	) );
} );

function wg_sync( WP_REST_Request $req ) {
	$out = array();

	if ( $req->get_param( 'design' ) ) {
		$files = array();
		foreach ( array( 'header.html', 'footer.html', 'site.css', 'site.js' ) as $f ) {
			$files[ $f ] = wg_fetch( 'design/' . $f );
			if ( '' === $files[ $f ] ) {
				return new WP_Error( 'wg_fetch', 'Could not fetch design/' . $f . '; nothing was changed.' );
			}
		}
		list( $dir ) = wg_asset_dir();
		wp_mkdir_p( $dir );
		if ( false === file_put_contents( $dir . '/site.css', $files['site.css'] ) || false === file_put_contents( $dir . '/site.js', $files['site.js'] ) ) {
			return new WP_Error( 'wg_write', 'Could not write CSS/JS to uploads/wg-site.' );
		}
		update_option( 'wg_site_header', $files['header.html'] );
		update_option( 'wg_site_footer', $files['footer.html'] );
		update_option( 'wg_site_version', gmdate( 'YmdHis' ) );
		$out['design'] = 'updated';
	}

	if ( $req->get_param( 'recipient' ) && is_email( $req->get_param( 'recipient' ) ) ) {
		update_option( 'wg_form_recipient', sanitize_email( $req->get_param( 'recipient' ) ) );
	}
	if ( $req->get_param( 'forms' ) ) {
		if ( ! function_exists( 'wpcf7_save_contact_form' ) ) {
			return new WP_Error( 'wg_cf7', 'Contact Form 7 is not active.' );
		}
		$forms = json_decode( wg_fetch( 'forms.json' ), true );
		if ( ! is_array( $forms ) ) {
			return new WP_Error( 'wg_fetch', 'Could not read forms.json' );
		}
		$to   = get_option( 'wg_form_recipient', 'office@wglawoffice.com' );
		$host = wp_parse_url( home_url(), PHP_URL_HOST );
		foreach ( $forms as $key => $f ) {
			$found = WPCF7_ContactForm::find( array( 'title' => $f['title'], 'posts_per_page' => 1 ) );
			$form  = wpcf7_save_contact_form( array(
				'id'       => $found ? $found[0]->id() : -1,
				'title'    => $f['title'],
				'locale'   => 'en_US',
				'form'     => $f['template'],
				'mail'     => array(
					'active'             => true,
					'subject'            => $f['subject'],
					'sender'             => 'West & Ginos Website <wordpress@' . $host . '>',
					'recipient'          => $to,
					'body'               => $f['body'],
					'additional_headers' => ( false !== strpos( $f['template'], 'your-email' ) ? "Reply-To: [your-email]\n" : '' ) . 'Bcc: leads@clickgiant.com',
					'attachments'        => '',
					'use_html'           => false,
					'exclude_blank'      => true,
				),
				'messages' => array( 'mail_sent_ok' => 'Thanks! We got your message and will call you back the same business day.' ),
			) );
			$out['forms'][ $key ] = $form ? $form->id() : 'failed';
		}
		$out['recipient'] = $to;
	}

	$slugs = array_filter( (array) $req->get_param( 'slugs' ) );
	if ( $req->get_param( 'pages' ) || $slugs ) {
		$list = json_decode( wg_fetch( 'pages.json' ), true );
		if ( ! is_array( $list ) ) {
			return new WP_Error( 'wg_fetch', 'Could not read pages.json' );
		}
		foreach ( $list as $p ) {
			if ( $slugs && ! in_array( $p['slug'], $slugs, true ) ) {
				continue;
			}
			$parent_id = 0;
			if ( $p['parent'] ) {
				$parent = get_page_by_path( $p['parent'] );
				$parent_id = $parent ? $parent->ID : wp_insert_post( array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => ucwords( $p['parent'] ),
					'post_name'   => $p['parent'],
				) );
			}
			$body = wg_fetch( $p['file'] );
			if ( '' === $body ) {
				$out[ $p['slug'] ] = 'fetch failed';
				continue;
			}
			$path     = $p['parent'] ? $p['parent'] . '/' . $p['slug'] : $p['slug'];
			$existing = get_page_by_path( $path );
			$data     = array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $p['title'],
				'post_name'    => $p['slug'],
				'post_parent'  => $parent_id,
				'post_content' => wp_slash( $body ),
			);
			if ( $existing ) {
				$data['ID'] = $existing->ID;
			}
			$id = $existing ? wp_update_post( $data, true ) : wp_insert_post( $data, true );
			if ( is_wp_error( $id ) ) {
				$out[ $p['slug'] ] = $id->get_error_message();
				continue;
			}
			update_post_meta( $id, '_wp_page_template', 'wg-page' );
			if ( ! empty( $p['seo_title'] ) ) {
				update_post_meta( $id, '_yoast_wpseo_title', $p['seo_title'] );
			}
			if ( ! empty( $p['seo_desc'] ) ) {
				update_post_meta( $id, '_yoast_wpseo_metadesc', $p['seo_desc'] );
			}
			if ( 'home' === $p['slug'] ) {
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $id );
			}
			$out[ $p['slug'] ] = $id;
		}
	}
	return $out;
}
