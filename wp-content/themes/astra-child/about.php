<?php
/**
 * Template Name: About Page
 * Description: A custom About page template with minimal distractions
 */

get_header('landing'); // You can create a custom header-landing.php if needed
?>

<!-- Two  Column Section -->
<div class="service-view-banner">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 d-flex align-items-center">
        <div class="content-wrp">
          <div class="title-wrp">
            <h1>About <br>Xa Infotech</h1>
          </div>
          <div class="des">
            <p>At xainfotech.com, we craft bespoke digital solutions designed to fuel growth, enhance engagement, and elevate performance. Our team of skilled developers, designers, and digital strategists collaborates with businesses worldwide to build powerful, user-centric platforms that deliver tangible results.
            <p>From sleek, intuitive interfaces to robust backend systems, we combine cutting-edge technology with thoughtful design to create seamless digital experiences that drive success.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="img-wrp">
          <img class="pc-img" src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/about-banner.webp" alt="Laptop" />
        </div>
      </div>
    </div>
  </div>
</div> 
<!-- Two  Column Section End -->

<!-- Services Card Section -->
<section class="icon-cards-section">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Our Values</h2>
    <div class="row g-4">
      
      <!-- Card 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="icon-card h-100">
          <i class="-icon"><svg data-lov-name="svg" data-component-line="67" data-component-name="svg" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path data-component-line="68" data-component-name="path" data-component-content="%7B%7D" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></i>
          <h3 class="fw-semibold mb-2">Excellence</h3>
          <p class="mb-0">We strive for excellence in everything we do, from code quality to customer service. We're not satisfied until our clients are thrilled with the results.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="icon-card h-100 ">
          <i class="-icon"><svg data-lov-name="svg" data-component-line="80" data-component-name="svg" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path data-component-line="81" data-component-name="path" data-component-content="%7B%7D" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg></i>
          <h3 class="fw-semibold mb-2">Innovation</h3>
          <p class="mb-0">We continuously explore new technologies and approaches to solve complex challenges and create innovative solutions for our clients.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="icon-card  h-100 ">
          <i class="-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-globe h-6 w-6 text-brand-600" data-lov-id="src/components/services/seo/ServiceCard.tsx:16:10"  data-component-line="16"  data-component-name="Icon"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg></i>
          <h3 class="fw-semibold mb-2">Partnership</h3>
          <p class="mb-0">We view our clients as partners, working collaboratively to achieve their goals. Your success is our success, and we're committed to building lasting relationships.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Services Card Section End  -->


<section class="get-started bg-gray">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <h2>Ready to Transform Your Digital Presence?</h2>
        <p>Let's discuss how we can help your business achieve its digital goals.</p>
        <div class="btn-wrapper">
          <a class="btn primary-btn" href="/contact">Get In Touch</a>
        </div>
        <div class="img-wrapper">
          <div class="left-img">
            <img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/get-started1.png" alt="Get Started" />
          </div>
          <div class="right-img">
            <img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/get-started2.png" alt="Get Started" />
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Branding Logo section start here  -->
<section class="branding__section">
  <div class="container">
    <div class="row align-items-center">
      <div class="items col-lg-3" data-aos="fade-up">
        <img class="hs-img" src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/hs.png" alt="Hubspot" />
      </div>
      <div class="items col-lg-3" data-aos="fade-up">
        <img
          class="cloud-img"
          src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/google-cloud.png"
          alt="Google Cloud"
        />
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