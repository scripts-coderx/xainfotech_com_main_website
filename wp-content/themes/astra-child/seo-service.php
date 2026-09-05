<?php
/**
 * Template Name: SEO Service Page
 * Description: A custom SEO Service page template with minimal distractions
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
            <h1>Search Engine Optimization (SEO) Services</h1>
          </div>
          <div class="des">Get Found Online. Drive More Traffic. Grow Your Business. Our SEO services help you rise above your competition by improving your search rankings, increasing organic traffic, and enhancing your overall web presence.</div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="img-wrp">
          <img class="pc-img" src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/seo-service-banner.webp" alt="Search Engine Optimization (SEO) Services" />
        </div>
      </div>
    </div>
  </div>
</div> 
<!-- Two  Column Section End -->

<!-- Services Card Section -->
<section class="icon-cards-section">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Our SEO Services Include</h2>
    <div class="row g-4">
      
      <!-- Card 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="icon-card h-100">
          <i class="-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-search h-6 w-6 text-brand-600" data-lov-id="src/components/services/seo/ServiceCard.tsx:16:10"  data-component-line="16"  data-component-name="Icon"><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M4.268 21a2 2 0 0 0 1.727 1H18a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v3"></path><path d="m9 18-1.5-1.5"></path><circle cx="5" cy="14" r="3"></circle></svg></i>
          <h3 class="fw-semibold mb-2">Website SEO Audit</h3>
          <p class="mb-0">We begin with a deep analysis of your current website to identify technical issues, content gaps, and missed opportunities. You get a clear roadmap for SEO improvement.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="icon-card h-100 ">
          <i class="-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search h-6 w-6 text-brand-600" data-lov-id="src/components/services/seo/ServiceCard.tsx:16:10"  data-component-line="16"  data-component-name="Icon"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg></i>
          <h3 class="fw-semibold mb-2">Keyword Research & Strategy</h3>
          <p class="mb-0">Using industry tools and trends, we determine how your potential customers are searching. This helps us build a keyword strategy that aligns with your business goals.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="icon-card  h-100 ">
          <i class="-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-globe h-6 w-6 text-brand-600" data-lov-id="src/components/services/seo/ServiceCard.tsx:16:10"  data-component-line="16"  data-component-name="Icon"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg></i>
          <h3 class="fw-semibold mb-2">On-Page SEO</h3>
          <p class="mb-0">From page titles and meta descriptions to content formatting and proper linking, we make sure every part of your site is fully optimized for search engines.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="icon-card  h-100 ">
          <i class="-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-no-axes-column-increasing h-6 w-6 text-brand-600" data-component-line="16" ><line x1="12" x2="12" y1="20" y2="10"></line><line x1="18" x2="18" y1="20" y2="4"></line><line x1="6" x2="6" y1="20" y2="16"></line></svg></i>
          <h3 class="fw-semibold mb-2">Technical SEO</h3>
          <p class="mb-0">We begin with a deep analysis of your current website to identify technical issues, content gaps, and missed opportunities. You get a clear roadmap for SEO improvement.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="icon-card  h-100 ">
          <i class="-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-link h-6 w-6 text-brand-600" data-component-line="16" data-component-name="Icon"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg></i>
          <h3 class="fw-semibold mb-2">Link Building</h3>
          <p class="mb-0">We build high-quality backlinks through ethical and effective outreach to increase your domain authority and improve your rankings.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="icon-card  h-100 ">
          <i class="-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up h-6 w-6 text-brand-600" data-component-line="16" data-component-name="Icon"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg></i>
          <h3 class="fw-semibold mb-2">Monthly Reporting</h3>
          <p class="mb-0">You receive easy-to-understand reports showing keyword rankings, traffic data, and the measurable results of our work.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Services Card Section End  -->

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
            <i><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="512" height="512" fill="01acf1"><path d="m12,0C5.383,0,0,5.383,0,12s5.383,12,12,12,12-5.383,12-12S18.617,0,12,0Zm-.091,15.419c-.387.387-.896.58-1.407.58s-1.025-.195-1.416-.585l-2.782-2.696,1.393-1.437,2.793,2.707,5.809-5.701,1.404,1.425-5.793,5.707Z"/></svg></i>
            <div class="item">
              <h5>Discovery</h5>
              <p>We meet to understand your business goals, digital situation, and required tech features.</p>
            </div>
          </div>

          <div class="icon-box d-flex align-items-start mb-4 col-lg-6">
            <i><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="512" height="512" fill="01acf1"><path d="m12,0C5.383,0,0,5.383,0,12s5.383,12,12,12,12-5.383,12-12S18.617,0,12,0Zm-.091,15.419c-.387.387-.896.58-1.407.58s-1.025-.195-1.416-.585l-2.782-2.696,1.393-1.437,2.793,2.707,5.809-5.701,1.404,1.425-5.793,5.707Z"/></svg></i>
            <div class="item">
              <h5>Implementation</h5>
              <p>We execute the plan with precision, applying our technical expertise and industry best practices.</p>
            </div>
          </div>

          <div class="icon-box d-flex align-items-start mb-4 col-lg-6">
            <i><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="512" height="512" fill="01acf1"><path d="m12,0C5.383,0,0,5.383,0,12s5.383,12,12,12,12-5.383,12-12S18.617,0,12,0Zm-.091,15.419c-.387.387-.896.58-1.407.58s-1.025-.195-1.416-.585l-2.782-2.696,1.393-1.437,2.793,2.707,5.809-5.701,1.404,1.425-5.793,5.707Z"/></svg></i>
            <div class="item">
              <h5>Strategy</h5>
              <p>Our experts develop a customized plan tailored to your specific needs and objectives.</p>
            </div>
          </div>

          <div class="icon-box d-flex align-items-start col-lg-6">
            <i><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="512" height="512" fill="01acf1"><path d="m12,0C5.383,0,0,5.383,0,12s5.383,12,12,12,12-5.383,12-12S18.617,0,12,0Zm-.091,15.419c-.387.387-.896.58-1.407.58s-1.025-.195-1.416-.585l-2.782-2.696,1.393-1.437,2.793,2.707,5.809-5.701,1.404,1.425-5.793,5.707Z"/></svg></i>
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
<!-- Our Process Section  End -->


    <!-- Why Work With Us? Section Start -->
<section class="how-we-work Our-Process  two-column-seo-botttom">
  <div class="container">
    <div class="row align-items-start">
    
      <!-- Left Column (Image) -->
      <div class="col-md-5 text-center mt-4 mt-md-0 imgbox">
        <div class="imgInner">
          <img src="<?php echo get_site_url(); ?>/wp-content/themes/astra-child/assets/images/Process-media.png" alt="Working Woman" class="img-fluid rounded" />
        </div>
      </div>

        <!-- Right Column (Text & Icons) -->
      <div class="col-md-7">
        <div class="inner_wrp">
          <h2 class="mb-3 title">Why Work With Us?</h2>
          <div class="d-flex row mt-5">
            <div class="icon-box d-flex align-items-start mb-4 col-lg-6">
              <i><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="512" height="512" fill="01acf1"><path d="m12,0C5.383,0,0,5.383,0,12s5.383,12,12,12,12-5.383,12-12S18.617,0,12,0Zm-.091,15.419c-.387.387-.896.58-1.407.58s-1.025-.195-1.416-.585l-2.782-2.696,1.393-1.437,2.793,2.707,5.809-5.701,1.404,1.425-5.793,5.707Z"/></svg></i>
              <div class="item">
                <h5>Proven SEO Strategies</h5>
                <p>We use data-driven, tested SEO techniques tailored specifically to your business needs and goals.</p>
              </div>
            </div>

            <div class="icon-box d-flex align-items-start mb-4 col-lg-6">
              <i><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="512" height="512" fill="01acf1"><path d="m12,0C5.383,0,0,5.383,0,12s5.383,12,12,12,12-5.383,12-12S18.617,0,12,0Zm-.091,15.419c-.387.387-.896.58-1.407.58s-1.025-.195-1.416-.585l-2.782-2.696,1.393-1.437,2.793,2.707,5.809-5.701,1.404,1.425-5.793,5.707Z"/></svg></i>  
              <div class="item">
                <h5>Competitive Pricing</h5>
                <p>We offer professional SEO services at fair prices, with packages designed to deliver measurable ROI.</p>
              </div>
            </div>

            <div class="icon-box d-flex align-items-start mb-4 col-lg-6">
              <i><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="512" height="512" fill="01acf1"><path d="m12,0C5.383,0,0,5.383,0,12s5.383,12,12,12,12-5.383,12-12S18.617,0,12,0Zm-.091,15.419c-.387.387-.896.58-1.407.58s-1.025-.195-1.416-.585l-2.782-2.696,1.393-1.437,2.793,2.707,5.809-5.701,1.404,1.425-5.793,5.707Z"/></svg></i>
              <div class="item">
                <h5>Transparent Reporting</h5>
                <p>Monthly detailed reports show your progress in rankings, traffic, conversions, and return on investment.</p>
              </div>
            </div>

            <div class="icon-box d-flex align-items-start col-lg-6">
              <i><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="512" height="512" fill="01acf1"><path d="m12,0C5.383,0,0,5.383,0,12s5.383,12,12,12,12-5.383,12-12S18.617,0,12,0Zm-.091,15.419c-.387.387-.896.58-1.407.58s-1.025-.195-1.416-.585l-2.782-2.696,1.393-1.437,2.793,2.707,5.809-5.701,1.404,1.425-5.793,5.707Z"/></svg></i>
              <div class="item">
                <h5>Support Team</h5>
                <p>Our friendly, knowledgeable team is always available to answer questions and provide guidance.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Why Work With Us? Section  End -->


    <!-- Faq Start -->

<section class="faq-section">
<div class="container">
<div class="text-center mb-4 topinner">
  <h2 class="fw-bold">Frequently Asked Questions About Website Development</h2>
  <p class="des">Have questions about our services? Find answers to common questions below.</p>
</div>

<div class="accordion" id="faqAccordion">
  <div class="accordion-item active">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
        How long does it take to see results from SEO?
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
      <div class="accordion-body ">
        SEO is a long-term strategy. While some improvements can be seen within a few weeks, significant results typically take 3-6 months. The timeline depends on your website's current state, competition level, and the aggressiveness of your SEO strategy.
      </div>
    </div>
  </div>

  <!-- Repeatable Accordion Items -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
        Do you guarantee first-page rankings?
      </button>
    </h2>
    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
      <div class="accordion-body ">
        While we'd love to promise specific rankings, ethical SEO doesn't work that way. Search algorithms change constantly (Google makes thousands of updates yearly). Instead of empty guarantees, we deliver:

        <li>Sustainable ranking improvements based on your industry's realistic potential</li>
        <li>Protection against risky "quick-fix" tactics that often lead to penalties</li>
        <li>Focus on what matters most - increasing your qualified traffic and conversions</li>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="headingThree">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
        What makes your SEO approach more effective?
      </button>
    </h2>
    <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
      <div class="accordion-body ">
        We treat SEO as your digital growth engine, not just keyword rankings. Our difference comes from:

        <li><b>360° Optimization</b> - Perfect alignment between technical SEO, high-value content, and user experience</li>
        <li><b>Adaptive Strategies</b> - Monthly adjustments based on algorithm updates and your performance data</li>
        <li><b>Transparent Partnership</b> - No jargon-filled reports; just clear explanations and actionable insights</li>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="headingFour">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
        How do you prove your SEO delivers results?
      </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
      <div class="accordion-body ">
        We measure success through what impacts your business:

        <li><b>Visibility Growth</b> (ranking improvements for 50+ relevant keyword)</li>
        <li><b>Traffic Quality</b> (organic visitor increases + engagement metrics)</li>
        <li><b>Conversion Uplift</b> (how searches turn into leads/sales)</li>
        <li><b>uthority Building</b> (quality backlinks and domain strength)</li>
      </div>
    </div>
  </div>
</div>
</div>
</section>

      <!-- Faq End -->

      <section class="get-started">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h2>Ready to get started?</h2>
          <p>
            Contact us today to discuss your requirements and get a personalized solution.
          </p>
          <div class="btn-wrapper">
            <a class="btn primary-btn" href="/contact">Request a Quote</a>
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