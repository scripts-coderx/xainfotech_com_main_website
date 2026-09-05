<?php
/**
 * Template Name: Contact Page
 * Description: A custom Contact page template with minimal distractions
 */

get_header('landing'); // You can create a custom header-landing.php if needed
?>

<section class="contact-section ">
  <div class="container">
    <div class="row align-items-start">
      <!-- Left Content -->
      <div class="col-lg-5 mb-4">
        <h2 class="fw-bold mb-3">Let's talk!</h2>
        <p class="mb-4">Tell us how we can support you. We’ll review your needs and explore together whether we’re the right fit for your business. Please complete the form below, and we’ll be in touch shortly.</p>

        <div class="contact-info">

        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-7">
        <div class="form-main">
          <h4 class="mb-4">How can we help you?</h4>
          <?php echo do_shortcode('[contact-form-7 id="bbb6f52" title="Contact form 1"]'); ?>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Contact  start here  -->


<!-- Branding Logo section start here  -->
<section class="branding__section">
  <div class="container">
    <div class="row align-items-center">
      <div class="items col-lg-3" data-aos="fade-up">
        <img class="hs-img" src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/hs.png" alt="Hubspot" />
      </div>
      <div class="items col-lg-3" data-aos="fade-up">
        <img class="cloud-img" src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/google-cloud.png" alt="Google Cloud" />
      </div>
      <div class="items col-lg-3" data-aos="fade-up">
        <img class="aws-img" src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/aws.png" alt="AWS" />
      </div>
      <div class="items col-lg-3" data-aos="fade-up">
        <img class="wp-img" src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/wp-img.png" alt="Wordpress" />
      </div>
    </div>
  </div>
</section>

<?php 
get_footer('landing'); // You can create a custom footer-landing.php if needed
?>