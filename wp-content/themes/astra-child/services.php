<?php
/**
 * Template Name: Services Page
 * Description: A custom services page template with minimal distractions
 */

get_header('landing'); // You can create a custom header-landing.php if needed
?>

<!-- Hero Banner Section -->
<section class="hero-section text-center serviceBnr">
  <div class="container">
    <div class="inner-wrp">
      <h1 class="fw-bold">Professional Digital Solutions</h1>
      <p class="des"> From custom development to digital marketing, we deliver comprehensive solutions that transform your online presence and drive measurable business growth.
      </p>
    </div>
  </div>
</section>
<!-- Hero Banner Section End -->

<!-- Resulted Card Section -->
<section class="resulted-section position-relative">
  <div class="container position-relative" style="margin-top: -200px; z-index: 2">
    <div class="row gy-4 " style="row-gap: 100px;">
      <div class="col-12 col-md-6 col-lg-6  px-4">
        <div class="card-inner">
          <div class="imgwrp">
            <img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/Professional.png" alt="Professional Logo Design" />
          </div>
          <div class="title">
            <h5>Professional Logo <br> Design</h5>
            <div class="des">
              <p>Create a memorable brand identity with professionally designed logos that make lasting impressions.</p>
            </div>
            <ul>
              <li>Multiple design concepts</li>
              <li>Unlimited revisions</li>
              <li>Complete brand package</li>
              <li>All source files included</li>
            </ul>
            <div class="btn-wrp">
              <a href="" class="btn primary-btn">View Detail</a>
            </div>
          </div>
        </div>
      </div>

        <div class="col-12 col-md-6 col-lg-6  px-4">
        <div class="card-inner">
          <div class="imgwrp" style="background-color: #EADEFB;">
            <img
              src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/html.png"
              alt="Professional Logo Design" style="height: 70px;"
            />
          </div>
          <div class="title">
            <h5>HTML Design & <br> Development</h5>
            <div class="des">
              <p>Pixel-perfect HTML templates and responsive web designs optimized for performance and user experience.</p>
            </div>
            <ul>
              <li>Responsive layouts</li>
              <li>Cross-browser compatibility</li>
              <li>Clean, semantic code</li>
              <li>SEO-optimized structure</li>
            </ul>
            <div class="btn-wrp">
              <a href="" class="btn primary-btn">View Detail</a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6 col-lg-4  px-4 d-none">
        <div class="card-inner">
          <div class="imgwrp" style="background-color: #F4EAC4;">
            <img
              src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/social.png"
              alt="Professional Logo Design"
            />
          </div>
          <div class="title">
            <h5>SocialEngine Themes <br>Development</h5>
            <div class="des">
              <p>Custom-designed, responsive themes that reflect your brand identity and provide exceptional user experiences.</p>
            </div>
            <ul>
              <li>Custom brand integration</li>
              <li>Mobile-first responsive design</li>
              <li>Performance optimization</li>
              <li>SEO-friendly structure</li>
            </ul>
            <div class="btn-wrp">
              <a href="" class="btn primary-btn">View Detail</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Resulted Card Section End  -->


<!-- Our Process Section Start -->
<section class="how-we-work Our-Process">
  <div class="container">
    <div class="row align-items-center">
      <!-- Left Column (Text & Icons) -->
      <div class="col-md-7">
        <h2 class="mb-3 title">Our Process</h2>
        <p class="mb-4 top-des">We follow a structured approach to ensure every project is delivered on time, within budget, and exceeds expectations.</p>

        <div class="d-flex row mt-5">
          <div class="icon-box d-flex align-items-start mb-4 col-lg-6">
            <img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/Our-Process1.png" alt="Icon" width="24" height="24" class="me-3" />
            <div class="item">
              <h5>Discovery</h5>
              <p>We meet to understand your business goals, digital situation, and required tech features.</p>
            </div>
          </div>

          <div class="icon-box d-flex align-items-start mb-4 col-lg-6">
            <img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/Our-Process1.png" alt="Icon" width="24" height="24" class="me-3" />
            <div class="item">
              <h5>Implementation</h5>
              <p>We execute the plan with precision, applying our technical expertise and industry best practices.</p>
            </div>
          </div>

          <div class="icon-box d-flex align-items-start mb-4 col-lg-6">
            <img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/Our-Process1.png" alt="Icon" width="24" height="24" class="me-3" />
            <div class="item">
              <h5>Strategy</h5>
              <p>Our experts develop a customized plan tailored to your specific needs and objectives.</p>
            </div>
          </div>

          <div class="icon-box d-flex align-items-start col-lg-6">
            <img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/Our-Process1.png" alt="Icon" width="24" height="24" class="me-3" />
            <div class="item">
              <h5>Optimization</h5>
              <p>We continuously refine and improve your solution based on performance data and feedback.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column (Image) -->
      <div class="col-md-5 text-center mt-4 mt-md-0 imgbox">
        <div class="imgInner">
          <img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/Process-media.png" alt="Working Woman" class="img-fluid rounded" />
        </div>
      </div>
    </div>
  </div>
</section>
<!-- How We Work Section End -->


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