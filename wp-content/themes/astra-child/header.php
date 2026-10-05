<?php
/**
 * The header for Astra Theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?><!DOCTYPE html>
<?php astra_html_before(); ?>
<html <?php language_attributes(); ?>>
<head>
<?php astra_head_top(); ?>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php 
if ( apply_filters( 'astra_header_profile_gmpg_link', true ) ) {
	?>
	 <link rel="profile" href="https://gmpg.org/xfn/11"> 
	 <?php
} 
?>
<?php wp_head(); ?>
<?php astra_head_bottom(); ?>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-2YE3R0L35P"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-2YE3R0L35P');
</script>

</head>

<body <?php astra_schema_body(); ?> <?php body_class(); ?>>
<?php astra_body_top(); ?>
<?php wp_body_open(); ?>

<a
	class="skip-link screen-reader-text"
	href="#content"
	title="<?php echo esc_attr( astra_default_strings( 'string-header-skip-link', false ) ); ?>">
		<?php echo esc_html( astra_default_strings( 'string-header-skip-link', false ) ); ?>
</a>

<div
<?php
	echo astra_attr(
		'site',
		array(
			'id'    => 'page',
			'class' => 'hfeed site',
		)
	);
	?>
>
	<?php
	// astra_header_before();

	// astra_header();

	// astra_header_after();

	// astra_content_before();
	?>
			<!-- <div class="ast-builder-layout-element ast-flex site-header-focus-item" data-section="title_tagline">
			<?php // do_action( 'astra_site_identity'); ?>
		</div> -->

	<header class="header_main"> 
		<div class="container">
			<div class="row d-flex align-items-center">
				<!-- logo start here  -->
				<div class="logo col-lg-3">
					<?php do_action( 'astra_site_identity'); ?>
				</div>
				<!-- Navigation start here  -->
				<div class="menu_section col-lg-6">
					<nav>
						<ul class="d-flex align-items-center gap-4">
							<li>
								<a href="<?php echo get_site_url(); ?>">Home</a>
							</li>
							<li>
								<a href="<?php echo get_site_url(); ?>/about">About</a>
							</li>
							<li class="has-children">
								<a href="<?php echo get_site_url(); ?>/services"
									>Services <i class="fa-solid fa-caret-down"></i
								></a>
                <ul class="submenu first-level">
                  <li><a href="<?php echo get_site_url(); ?>/services/hubspot">HubSpot Services</a></li>
                  <li><a href="<?php echo get_site_url(); ?>/services/seo">SEO Services</a></li>

                </ul>
							</li>
							<!-- <li>
								<a href="<?php // echo get_site_url(); ?>/products">Products</a>
							</li> -->
							<!-- <li>
								<a href="<?php echo get_site_url(); ?>/blog">Blog</a>
							</li> -->
							<li>
								<a href="<?php echo get_site_url(); ?>/contact">Contact Us</a>
							</li>
						</ul>
					</nav>
					<div class="hamburger-trigger">
						<span></span>
						<span></span>
						<span></span>
					</div>
				</div>
				<!-- Contact start here  -->
				<div class="header-right col-lg-3 d-flex align-items-center justify-content-end">
					<!-- <div class="mail-section">
						<span> Email us </span>
						<a href="mailto:info@socialscripts.com">info@socialscripts.com</a>
					</div> -->
					<div class="contact-btn">
						<?php if ( is_user_logged_in() ) {?>
              <a href="/my-account/" class="btn primary-btn"><span>My Account</span></a>
            <?php } else { ?>
              <a href="/my-account/" class="btn primary-btn"><span>Login</span></a>
            <?php } ?>
					</div>
					<div class="header-link-cart">
            <?php if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins') ) ) ) {
              $count = WC()->cart->cart_contents_count;
              ?>
              <a class="btn primary-btn header-cart" href="<?php echo WC()->cart->get_cart_url(); ?>" title="<?php _e( 'View your shopping cart' ); ?>">
              <i class="fas fa-shopping-cart"></i>
              <?php if ( $count > 0 ) { ?>
                <span class="count"><?php echo esc_html( $count ); ?></span>
              <?php } ?></a>
            <?php } ?>
          </div>
				</div>
			</div>
		</div>
	</header>

	<div id="content" class="site-content">
		<div class="container">
		<?php astra_content_top(); ?>
