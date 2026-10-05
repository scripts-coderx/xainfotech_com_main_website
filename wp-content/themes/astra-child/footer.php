<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<?php astra_content_bottom(); ?>
	</div> <!-- ast-container -->
	</div><!-- #content -->

<div class="footer-main">
  <footer>
    <div class="container">
      <div class="d-flex flex-wrap">
        <div class="col-12 col-md-6 col-lg-3">
          <div class="col-inner">
            <h3 class="logo-title mb-4">
              <a href="<?php echo get_site_url(); ?>"><img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/footer-logo.png" alt="Xa Infotech" style="height:30px;" ></a>
            </h3>
            <p class="description">
              Premium digital solutions for your business. We specialize in Laravel development, HubSpot solutions, SEO, and professional design services.
            </p>
            <div class="social-follow">
              <ul class="d-flex gap-3 align-items-center">
                <li>
                  <a href="https://www.facebook.com/profile.php?id=61580612842598" target="_blank"><i class="fa-brands fa-square-facebook"></i></a>
                </li>
                <li>
                  <a href="https://x.com/xainfotech" target="_blank"><i class="fa-brands fa-square-x-twitter"></i></a>
                </li>

                
              </ul>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <div class="col-inner">
            <h3>Quick Links</h3>
            <ul>
              <li><a href="<?php echo get_site_url(); ?>">Home</a></li>
              <li><a href="<?php echo get_site_url(); ?>/about">About Us</a></li>
              <li><a href="<?php echo get_site_url(); ?>/services">Services</a></li>
              <li><a href="<?php echo get_site_url(); ?>/blog">Blog</a></li>
              <li><a href="<?php echo get_site_url(); ?>/contact">Contact</a></li>
            </ul>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <div class="col-inner">
            <h3>Our Services</h3>
            <ul>
              <li><a href="<?php echo get_site_url(); ?>/services/hubspot/">HubSpot Services</a></li>
              <li><a href="<?php echo get_site_url(); ?>/services/seo/">SEO Services</a></li>
            </ul>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <div class="col-inner">
            <h3>Legal</h3>
            <ul>
              <li><a href="<?php echo get_site_url(); ?>/privacy-policy">Privacy Policy</a></li>
              <li><a href="<?php echo get_site_url(); ?>/terms">Terms & Conditions</a></li>
              <li><a href="<?php echo get_site_url(); ?>/cookies-policy">Cookies Policy</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="container footer-copyright">
      <div class="text-center text-white"><p>&copy; <?php echo date('Y'); ?> <a href="https://xainfotech.com/">xainfotech.com</a>. All rights reserved.</p></div>
    </div>
  </footer>
</div>
<?php 
	// astra_content_after();
		
	// // astra_footer_before();
		
	// astra_footer();
		
	// astra_footer_after(); 
?>
	</div><!-- #page -->
<?php 
	astra_body_bottom();    
	wp_footer(); 
?>
	</body>
</html>
