
  <?php include 'header.php'; ?>

<style>
   .contact-info-two--home3 .contact-info-two__inner {
  margin: 0px;
  padding: 0px;
  border-radius: 0px;
  background-color: transparent!important; 
}
[class^="icon-"], [class*=" icon-"]{
    color:#fff!important;
}
.carousel-item {
    height: 100vh; /* Full screen */
    background: #000; /* Optional background */
}
#carouselExampleIndicators{
    top:2.5rem;
}
.slider-bg {
    width: 100%;
    height: auto;
    padding-top: 50vh;     /*  trols height - you can change */
    padding-bottom: 60vh;  /* controls height */
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-color: #000;   /* remove or change */
}
/* Mobile Slider Height */
.carousel-item img.d-md-none {
    height:55vh;          /* adjust for your design */
    object-fit: cover;      /* crop properly without distortion */
}

/* Remove extra spacing */
.carousel-item {
    overflow: hidden;
}
.form-one__control select {
    width: 100%;
    padding: 15px;
    border: 1px solid #e5e5e5;
    border-radius: 50px;
    background-color: #fff;
    font-size: 16px;
    color: #555;
}

@media (max-width: 767px) {
  [class^="icon-"], [class*=" icon-"]{
    color:#de6123!important;
}
/* Mobile View */

    .carousel-item {
        height: 55vh!important;  /* Reduce height for mobile */
    }

    .slider-bg {
        height: 60vh!important;
        background-size: cover; /* Show full image without cut */
        background-position: top center;
       
    }
    .slider-bg {
    width: 100%;
    height: auto;
    padding-top: 0px;     /* controls height - you can change */
    padding-bottom: 60vh;  /* controls height */
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-color: #000;   /* remove or change */
}


}
.swiper-pagination {
    position: initial;
    text-align: center;
    transform: translateZ(0);
    transition: opacity .3s;
    z-index: 10;
}
.swiper-wrapper h3{
    font-size:1.25rem;
}
</style>
    <div class="page-wrapper">
  
<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
      <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
  </ol>

  <div class="carousel-inner">

  
      <div class="carousel-item  active">
      <img class="d-none d-md-block w-100" src="assets/images/banner1.webp" alt="Desktop 2">
      <img class="d-block d-md-none w-100" src="assets/images/banner1.webp" alt="Mobile 2">
    </div>
    <!--  <div class="carousel-item">-->
      <!-- Desktop Image -->
    <!--  <img class="d-none d-md-block w-100" src="assets/images/banner (4).webp" alt="Desktop 1">-->

      <!-- Mobile Image -->
    <!--  <img class="d-block d-md-none w-100" src="assets/images/banner4mo.webp" alt="Mobile 1">-->
    <!--</div>-->

    <!-- SLIDE 2 -->
    <div class="carousel-item">
      <img class="d-none d-md-block w-100" src="assets/images/bannerqn.webp" alt="Desktop 2">
      <img class="d-block d-md-none w-100" src="assets/images/banner3mo.webp
" alt="Mobile 2">
    </div>

    <!-- SLIDE 3 -->
    <div class="carousel-item">
      <img class="d-none d-md-block w-100" src="assets/images/bannerqn2.webp" alt="Desktop 3">
      <img class="d-block d-md-none w-100" src="assets/images/banner4mo.webp" alt="Mobile 3">
    </div>

  </div>

  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon"></span>
    <span class="sr-only">Next</span>
  </a>

</div>

</section>
<section class="about-headline">
  <div class="container">
    <h3 style="font-size:1.4rem; line-height:2;">About Us</h3>
    <h2 style="font-weight:500;">
    Qualimax Consultants
    </h2>
    <h3 style="font-size:1.4rem; line-height:2;">Your Trusted Partner in Pharmaceutical Consulting & Compliance</h3>
  </div>
</section>


   <section class="about-two section-space">
      
        <div class="container">
            
            <div class="row gutter-y-50">
                <div class="col-lg-6 wow fadeInUp" data-wow-duration="1500ms">
                    <div class="about-two__image">
                        <div class="about-two__experience">
                            <h3 class="about-two__experience__year"></h3>
                            <p class="about-two__experience__text"></p>
                        </div><!-- /.about-two__experience -->
                        <div class="about-two__image__one">
                            <img src="assets/images/about/doctor-her-patient-choosing-mammary-prosthesis-office.webp" alt="about">
                        </div><!-- /.about-two__image__one -->
                        <div class="about-two__image__two">
                            <img src="assets/images/about/qualimaxhome.webp" alt="about">
                        </div><!-- /.about-two__image__two -->
                        <img src="assets/images/shapes/about-shape-2-1.png" alt="shape" class="about-two__image__shape">
                    </div><!-- /.about-two__image -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="about-two__content">
                        <div class="sec-title">
                           
                            <h3 class="sec-title__title bw-split-in-up">We provide expert pharmaceutical consulting <br>and compliance solutions.</h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="about-two__text wow fadeInUp" data-wow-duration="1500ms">
                           we are dedicated to providing comprehensive pharmaceutical consulting services that empower organizations to achieve excellence in quality, compliance, and operational performance. With a team of seasoned industry professionals
                        </p><!-- /.about-two__text -->
                      <p class="about-two__text wow fadeInUp" data-wow-duration="1500ms">
    At Qualimax Consultants, we believe that strong quality systems form the foundation of every successful pharmaceutical organization. By integrating regulatory knowledge with hands-on industry experience, we help our clients strengthen compliance, streamline processes, and achieve consistent product quality across all operations.

</p>
<p class="about-two__text wow fadeInUp" data-wow-duration="1500ms">
    Our commitment extends beyond compliance — we aim to build long-term partnerships based on trust, transparency, and continuous improvement. Qualimax delivers reliable, end-to-end consulting support at every stage of your quality journey.
</p>
                        <div class="about-two__button wow fadeInUp" data-wow-duration="1500ms">
                            <a href="about.php" class="eolexi-btn">
                                <span class="eolexi-btn__text"><span>ABOUT MORE</span></span>
                                <span class="eolexi-btn__icon"><i class="icon-arrow-right" style="color:#de6123!important;"></i></span>
                            </a><!-- /.eolexi-btn -->
                        </div><!-- /.about-two__button -->
                    </div><!-- /.about-two__content -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row gutter-y-50 -->
        </div><!-- /.container -->
    </section><!-- /.about-three section-space -->
    <section class="services-one section-space">
        <div class="container">
            <div class="sec-title sec-title--center">
                <div class="sec-title__top">
                    <!--<img src="assets/images/shapes/sec-title-shape-1-1.png" alt="Our Best Service" class="sec-title__shape">-->
                    <h6 class="sec-title__tagline bw-split-in-up-fast">Our Best Service</h6><!-- /.sec-title__tagline -->
                    <!--<img src="assets/images/shapes/sec-title-shape-1-2.png" alt="Our Best Service" class="sec-title__shape">-->
                </div><!-- /.sec-title__top -->
                <h3 class="sec-title__title bw-split-in-up">Expert Support Across Audits,<br> Validation, Training, and Quality Systems.</h3><!-- /.sec-title__title -->
            </div><!-- /.sec-title -->
            <div class="services-one__carousel eolexi-owl__carousel eolexi-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
                "items": 1,
                "margin": 10,
                "loop": true,
                "smartSpeed": 700,
                "nav": false,
                "dots": true,
                "navText": ["<i class=\"icon-arrow-left\"></i>","<i class=\"icon-arrow-right\"></i>"],
                "autoplay": true,
                "responsive": {
                    "0": {
                        "items": 1,
                        "nav": true,
                        "dots": false,
                        "margin": 10
                    },
                    "768": {
                        "items": 2,
                        "margin": 30
                    },
                    "992": {
                        "items": 3,
                        "margin": 30
                    }
                }
            }'>
                
                  <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="service-card">
                      
                        <div class="service-card__image">
                            <img src="assets/images/services/gmpaudit.webp" alt="Market Of <br> Research">
                        </div><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__content__inner">
                                <h3 class="service-card__title"><a href="audit-service.php">GMP Audit Services</a></h3>
                                <p class="service-card__text">GMP is a globally recognized set of regulations designed to ensure that products are manufactured in a controlled, consistent, and high-quality environment. </p><br><br>
                                <a href="audit-service.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
                            </div><!-- /.service-card__content__inner -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="service-card">
                        
                        <div class="service-card__image">
                            <img src="assets/images/services/team-doctors-meeting_107420-84805.webp" alt="Technical This <br> Support">
                        </div><!-- /.service-card__image -->
                       <div class="service-card__content">
  <div class="service-card__content__inner">
    <h3 class="service-card__title"><a href="audit-service.php">Internal Audit Services</a></h3>
    <p class="service-card__text">
      We conduct detailed internal audits covering facilities, equipment, and daily operations—ensuring continuous GMP compliance, data integrity, and quality improvement across all departments.
    </p>
    <a href="audit-service.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
  </div><!-- /.service-card__content__inner -->
</div>
<!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="service-card">
                        
                        <div class="service-card__image">
                            <img src="assets/images/services/dataintegrity.jpg" alt="Banking And <br> Financial">
                        </div><!-- /.service-card__image -->
                        <div class="service-card__content">
  <div class="service-card__content__inner">
    <h3 class="service-card__title"><a href="training-services.php">Data Integrity Audits</a></h3>
    <p class="service-card__text">
      We evaluate data governance, system controls, and documentation practices to ensure ALCOA+ compliance and reliable, traceable records across all GMP operations.
    </p><br><br>
    <a href="training-services.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
  </div><!-- /.service-card__content__inner -->
</div>
<!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="service-card">
                       
                        <div class="service-card__image">
                            <img src="assets/images/services/gap-audit.jpg" alt="Market Of <br> Research">
                        </div><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__content__inner">
                                <h3 class="service-card__title"><a href="audit-service.php">Gap analysis audits</a></h3>
                                <p class="service-card__text">
      We conduct in-depth gap analysis audits to identify discrepancies between current practices and GMP or regulatory requirements—helping you achieve full compliance and operational excellence.
    </p>
                                <a href="audit-service.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
                            </div><!-- /.service-card__content__inner -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="service-card">
                       
                        <div class="service-card__image">
                            <img src="assets/images/services/medical-devices.webp" alt="Consulting Of <br> Business">
                        </div><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__content__inner">
                                <h3 class="service-card__title"><a href="qms-support.php">Medical Devices</a></h3>
                                <p class="service-card__text">Internal audits, supplier qualification in line with ISO 13485
</p><br><br>
                                <a href="qms-support.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
                            </div><!-- /.service-card__content__inner -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="service-card">
                       
                        <div class="service-card__image">
                            <img src="assets/images/services/risk.jpg" alt="Technical And <br> Support">
                        </div><!-- /.service-card__image -->
                        <div class="service-card__content">
                            <div class="service-card__content__inner">
                                <h3 class="service-card__title"><a href="supplier-qualification-audits.php">Risk Assessments</a></h3>
                                <p class="service-card__text">Identifying, evaluating, and controlling process risks
 Implementing ICH Q9–based risk management tools</p>
                                <a href="supplier-qualification-audits.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
                            </div><!-- /.service-card__content__inner -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="service-card">
                        
                        <div class="service-card__image">
                            <img src="assets/images/services/sopwriting.webp" alt="Human Of <br> Resources">
                        </div><!-- /.service-card__image -->
                    <div class="service-card__content">
  <div class="service-card__content__inner">
    <h3 class="service-card__title"><a href="qms-support.php">SOP Writing</a></h3>
    <p class="service-card__text">
      We create clear, compliant, and user-friendly Standard Operating Procedures (SOPs) that align with cGMP and regulatory expectations. 
     — ensuring every SOP reflects current practices, minimizes errors, and stands audit-ready.
    </p>
    <a href="qms-support.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
  </div><!-- /.service-card__content__inner -->
</div>
<!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="service-card">
                      
                        <div class="service-card__image">
                            <img src="assets/images/services/compliance-system.webp" alt="Technical This <br> Support">
                        </div><!-- /.service-card__image -->
                       <div class="service-card__content">
  <div class="service-card__content__inner">
    <h3 class="service-card__title"><a href="qms-support.php">Compliance Support</a></h3>
    <p class="service-card__text">
      We ensure ongoing compliance through effective CAPA implementation, deviation control, and audit follow-ups—driving continual improvement and adherence to global GxP standards.
    </p>
    <a href="qms-support.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
  </div><!-- /.service-card__content__inner -->
</div>
<!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="service-card">
                       
                        <div class="service-card__image">
                            <img src="assets/images/services/Technical trainings.webp" alt="Banking And <br> Financial">
                        </div><!-- /.service-card__image -->
                       <div class="service-card__content">
  <div class="service-card__content__inner">
    <h3 class="service-card__title"><a href="training-services.php">Technical Trainings</a></h3>
    <p class="service-card__text">
      We deliver hands-on technical training programs to enhance employee competency in GMP practices, equipment handling, documentation, and regulatory compliance.
    </p>
    <a href="training-services.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
  </div><!-- /.service-card__content__inner -->
</div>
<!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
              
             
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                    <div class="service-card">
                       
                        <div class="service-card__image">
                            <img src="assets/images/services/scientist-validation.webp" alt="Technical And <br> Support">
                        </div><!-- /.service-card__image -->
                      <div class="service-card__content">
  <div class="service-card__content__inner">
    <h3 class="service-card__title"><a href="qualification-validation.php">Validation & Qualification</a></h3>
    <p class="service-card__text">
      We ensure systems and processes are qualified and validated through protocol design, execution, and review to meet regulatory standards.
    </p>
    <a href="qualification-validation.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
  </div><!-- /.service-card__content__inner -->
</div>
<!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                    <div class="service-card">
                        
                        <div class="service-card__image">
                            <img src="assets/images/services/validation-qualification.webp" alt="Human Of <br> Resources">
                        </div><!-- /.service-card__image -->
                        <div class="service-card__content">
                           <div class="service-card__content__inner">
  <h3 class="service-card__title"><a href="qualification-validation.php">Computer System Validation</a></h3>
  <p class="service-card__text">
    We validate computerized systems to ensure data integrity, compliance with GxP guidelines, and consistent, reliable performance across all operations.
  </p>
  <a href="qualification-validation.php" class="service-card__link"><i class="icon-arrow-right-2"></i></a>
</div>
<!-- /.service-card__content__inner -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
            </div><!-- /.services-one__carousel -->
        </div><!-- /.container -->
    </section><!-- /.services-three section-space -->
    <section>
    
   </section>
</section><!-- /.projects-three section-space -->



<section class="why-choose-section">
  <div class="container-fluid">
<center>  <h3 class="sec-title__title bw-split-in-up">Why Choose Us?</h3></center>
  <br>
    <p class="section-subtitle">
      At Qualimax Consultants, we combine deep regulatory knowledge with practical industry experience. 
      Our expert team ensures your organization stays compliant, audit-ready, and quality focused.
    </p>

    <div class="why-choose-grid">
      <!-- Box 1 -->
      <div class="why-box">
        <div class="icon"><i class="fas fa-industry"></i></div>
        <h3>Regulatory & Industry Expertise</h3>
        <p>
          Our team brings in-depth knowledge of global pharmaceutical regulations, ensuring strong support 
          in audits, QMS implementation, and validation activities.
        </p>
      </div>

      <!-- Box 2 -->
      <div class="why-box">
        <div class="icon"><i class="fas fa-sliders-h"></i></div>
        <h3>customized & Practical Solutions</h3>
        <p>
          We customize our services to fit your operational needs—covering audits, QMS support, training, and qualification activities.
        </p>
      </div>

      <!-- Box 3 -->
      <div class="why-box">
        <div class="icon"><i class="fas fa-clipboard-check"></i></div>
        <h3>Audit & Compliance Excellence</h3>
        <p>
          Stay inspection-ready with our expert guidance. We help you minimize compliance risks and build a strong quality culture.
        </p>
      </div>

      <!-- Box 4 -->
      <div class="why-box">
        <div class="icon"><i class="fas fa-project-diagram"></i></div>
        <h3>Efficient Project Execution</h3>
        <p>
         We drive seamless project planning and execution — from QMS implementation to qualification and training — ensuring clear milestones, proactive coordination, and on-time, compliant delivery.
        </p>
      </div>

    

      <!-- Box 6 -->
      <div class="why-box">
        <div class="icon"><i class="fas fa-dollar-sign"></i></div>
        <h3>Cost-Effective Quality Solutions</h3>
        <p>
         We deliver high-impact quality and compliance solutions that optimize resources, reduce risks, and maximize long-term value.
        </p>
      </div>
      <!-- Box 5 -->
<div class="why-box">
  <div class="icon"><i class="fas fa-check-double"></i></div>
  <h3>Qualification & Validation Mastery</h3>
  <p>
    Our experts execute IQ, OQ, PQ, cleaning validation, process validation, 
    and qualification with complete documentation and regulatory alignment.
  </p>
</div>

    </div>
  </div>
</section>




<br><br>
<!-- ===== Slider HTML ===== -->
<section class="section-space-bottom">
<center>  <h3 class="sec-title__title bw-split-in-up">Our Blogs</h3></center>
<div class="simple-slider">
   
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">

      <!-- ✅ Card 1 -->
      <div class="swiper-slide">
        <div class="card">
          <img src="assets/images/blog/cultureblog.jpg" alt="QMS Support"><br>
          <h3>Building a sustainable quality culture in the Pharmaceutical industry.</h3>
          <p>The pharmaceutical industry is a high-stakes environment where quality is a matter of life and death.</p>
          <a href="building-a-sustainable-quality.php" class="read-more-btn">Read More</a>
        </div>
      </div>

      <!-- ✅ Card 2 -->
      <div class="swiper-slide">
        <div class="card">
          <img src="assets/images/blog/virtual-audit.avif" alt="Internal Audit"><br>
          <h3>Virtual Audits- Let’s Conduct Successfully!</h3>
          <p>As the COVID 19 outbreak has compelled entire world to perform possible activities virtually, pharmaceutical industry is also not an exception to this.</p>
      <a href="virtual-audit.php" class="read-more-btn">Read More</a>
        </div>
      </div>

      <!-- ✅ Card 3 -->
      <div class="swiper-slide">
        <div class="card">
          <img src="assets/images/blog/sop-writing.avif" alt="Validation Services"><br>
          <h3>Facing difficulties during SOP writing?</h3>
          <p> The expectation of SOP is to fulfill both; a combination of technical and fundamental requirements through its instructions.</p><br>
      <a href="SOP-writing.php" class="read-more-btn">Read More</a>
        </div>
      </div>

      <!-- ✅ Card 4 -->
      <div class="swiper-slide">
        <div class="card">
          <img src="assets/images/blog/data-intigrity.avif" alt="Training Programs"><br>
          <h3>Data Integrity- Tough Task! Really?</h3><br>
          <p>Since Pharma industry has grown and practices are enhanced. Expectations of the regulatory agencies are very high from the pharmaceutical industry.</p>
        <a href="data-integrity.php" class="read-more-btn">Read More</a>
        </div>
      </div>

      <!-- ✅ Card 5 -->
      <div class="swiper-slide">
        <div class="card">
          <img src="assets/images/blog/quality-system.avif" alt="Regulatory Compliance"><br>
          <h3>Quality Management System in Pharmaceutical Company</h3>
          <p>We all know as a basic principle that any product has its identity in the market by its Quality.</p>
       <a href="quality-management-system.php" class="read-more-btn">Read More</a>
        </div>
      </div>

    </div>
</div>
    <!-- Navigation -->
   <div class="view-more-container">
  <a href="blog.php" class="view-more-btn">View More</a>
</div>
  
  </div>
</section>




 <section class="faq-one section-space-bottom">
     <center> <h3 class="sec-title__title bw-split-in-up">Frequently Asked Questions </h3></center>
        <div class="container mt-5">
             
            <div class="row gutter-y-40">
                <div class="col-lg-6">
                    <div class="faq-one__content">
                        <div class="sec-title">
                           
                            <div class="sec-title__top">
                                <!--<img src="assets/images/shapes/sec-title-shape-1-1.png" alt="Our Faq Us" class="sec-title__shape">-->
                               <!-- /.sec-title__tagline -->
                            </div><!-- /.sec-title__top -->
                            <h3 class="sec-title__title bw-split-in-up"> Have questions about our pharma consulting and compliance services? We’re here to help.</h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="faq-one__text wow fadeInUp" data-wow-duration="1500ms">
                           We focus on building a strong quality culture, improving operational efficiency, and ensuring your systems and processes align with GMP, GLP, GDP, and WHO guidelines.
                        </p><!-- /.faq-one__text -->
                        <div class="faq-one__image wow fadeInUp" data-wow-duration="1500ms">
                            <img src="assets/images/resources/qualimaxfaq.jpg" alt="faq">
                            <span class="faq-one__image__text">?</span>
                        </div><!-- /.faq-one__image -->
                    </div><!-- /.faq-one__content -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6 wow fadeInUp" data-wow-duration="1500ms">
                    <div class="faq-one__accordion">
                        <div class="faq-accordion eolexi-accordion" data-grp-name="eolexi-accordion">
                            <div class="faq-accordion__content">
                                <div class="accordion active">
                                    <div class="accordion-title">
                                        <h4>
                                            <span class="accordion-title__number"></span>
                                           What are Pharma Consulting Services?
                                        </h4>
                                        <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                            <p>The pharmaceutical industry is a high-stakes environment where quality is a matter of life and death. Ensuring the quality of pharmaceutical products is essential to protecting public health and safety. </p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                                <div class="accordion">
                                    <div class="accordion-title">
                                        <h4>
                                            <span class="accordion-title__number"></span>
                                           What is GxP and why is it important?
                                        </h4>
                                        <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                            <p>GxP stands for Good Practices, including GMP (Manufacturing), GLP (Laboratory), GDP (Distribution), and GCP (Clinical). Compliance ensures product quality, patient safety, and regulatory adherence.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                                <div class="accordion">
                                    <div class="accordion-title">
                                        <h4>
                                            <span class="accordion-title__number"></span>
                                           Why should my company hire a Pharma Consultant?
                                        </h4>
                                        <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                           <ul>
                                               <li>Ensure regulatory compliance</li>

<li>Maintain product quality and safety</li>

<li>Reduce operational and compliance risks</li>

<li>Prepare for audits and inspections</li>

<li>Implement industry best practices efficiently</li>
                                           </ul>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                                <div class="accordion">
                                    <div class="accordion-title">
                                        <h4>
                                            <span class="accordion-title__number"></span>
                                           Are your services customized for different organizations?
                                        </h4>
                                        <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                            <p>Yes. Qualimax Consultants provides customized solutions based on your company’s size, processes, and regulatory requirements.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                                <div class="accordion">
                                    <div class="accordion-title">
                                        <h4>
                                            <span class="accordion-title__number"></span>
                                          Do you provide support for regulatory inspections?
                                        </h4>
                                        <span class="accordion-title__icon"></span><!-- /.accordion-title__icon -->
                                    </div><!-- /.accordion-title -->
                                    <div class="accordion-content">
                                        <div class="inner">
                                            <p>Absolutely. We guide your team through regulatory inspections, provide mock audits, and ensure your documentation, systems, and processes are fully compliant.</p>
                                        </div><!-- /.inner -->
                                    </div><!-- /.accordion-content -->
                                </div><!-- /.accordion-item -->
                            </div><!-- /.faq-accordion__content -->
                        </div><!-- /.faq-accordion -->
                    </div><!-- /.faq-one__accordion -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row gutter-y-40 -->
        </div><!-- /.container -->
    </section><!-- /.faq-one section-space-bottom -->

   

<section class="contact-section">
  <div class="contact-card">
    <!-- Left: Contact Form -->
    <div class="contact-form">
      <h2>Contact Us</h2>
      <p>We’d love to hear from you. Fill out the form and we’ll get back to you shortly.</p>
      <form action="send-email.php" method="POST">
          <div class="row">
             <div class="col-md-6">
        <div class="form-group">
          <input type="text" name="name" placeholder="Your Name" required>
        </div></div>
         
         <div class="col-md-6">
         <div class="form-group">
          <input id="phone" type="tel" name="phone" placeholder="Your Phone *">
           </div></div>
           
           </div>
           <div class="row">
            <div class="col-md-6">
        <div class="form-group">
          <input type="email" name="email" placeholder="Your Email" required>
        </div></div>
         <div class="col-md-6">
        <div class="form-group">
          <input type="text" name="subject" placeholder="Subject">
        </div>
        </div></div>
          <div class="form-one__control">
    <select name="service" aria-label="Select Service">
        <option selected disabled>Select Service</option>
        <option value="Audit-service">Audit-service</option>
        <option value="QMS-Support">QMS-Support</option>
        <option value="Training-services">Training-services</option>
        <option value="Qualification-Validation Service">Qualification-Validation Service</option>
          <option value="Supplier-Qualification-Audits Service">Supplier-Qualification-Audits Service</option>
    </select>
</div>
<br>
        <div class="form-group">
          <textarea placeholder="Your Message" name="msg" rows="5"></textarea>
        </div>
        <button type="submit" class="btn-submit">Send Message</button>
      </form>
    </div>

    <!-- Right: Map -->
    <div class="contact-map">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d9705.809707335296!2d73.80881406374786!3d20.041069312967068!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bddebd3a2000e33%3A0x27ffb31dc2dee694!2sQualimax%20Consultants!5e0!3m2!1sen!2sin!4v1760337776500!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>

            <div class="search-popup">
        <div class="search-popup__overlay search-toggler"></div>
        <!-- /.search-popup__overlay -->
        <div class="search-popup__content">
            <form role="search" method="get" class="search-popup__form" action="#">
                <input type="text" id="search" placeholder="Search Here..." />
                <button type="submit" aria-label="search submit" class="eolexi-btn">
                    <span><i class="icon-search"></i></span>
                </button>
            </form>
        </div>
        <!-- /.search-popup__content -->
    </div>
    <?php include 'footer.php'; ?>
    <!-- ✅ Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<script>
var swiper = new Swiper(".mySwiper", {
  slidesPerView: 3,
  spaceBetween: 25,
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    320: { slidesPerView: 1 },
    768: { slidesPerView: 2 },
    1024: { slidesPerView: 3 }
  }
});
</script>
    <script>
$(document).ready(function () {

    $(".contact-one__form__form").on("submit", function (e) {
        e.preventDefault(); // Stop normal form submit

        $.ajax({
            url: "send-email.php",
            type: "POST",
            data: $(this).serialize(),
            success: function () {
                $("#successMessage").fadeIn();

                // Reset form fields
                $(".contact-one__form__form")[0].reset();
            },
            error: function () {
                alert("Oops! Something went wrong. Please try again.");
            }
        });
    });

});
</script>
