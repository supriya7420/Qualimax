
 <?php include 'header.php'; ?>


   <div class="page-wrapper">
       
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/indian-medic-reviewing-diagnostics-through-test-results-with-nurse_482257-113009.jpg);"></div>
        <div class="container"> 
            <div class="page-header__content">
                <h2 class="page-header__title">About Us</h2>
              
            </div><!-- /.page-header__content -->
        </div><!-- /.container --> 
    </section><!-- /.page-header -->
<style>
    .about-one__experience{
        background-color: #1391ac!important;
    }
    .sec-title__tagline {
    margin: 0;
    font-family: var(--eolexi-font, "DM Sans", serif);
    font-size: 22px;
    color: #000;
    font-weight: 700;
    text-transform: uppercase;
    line-height: 1.318;
}
 .contact-info-two--home3 {
    position: relative;
    padding: 64px 0px;
    overflow: hidden;
    background-image: url("assets/images/team-doctors-meeting_11zon.webp"); /* your image path */
    background-size: cover; /* makes image cover entire area */
    background-position: center; /* centers the image */
    background-repeat: no-repeat; /* prevents image from repeating */
}
/* Overlay effect */
.contact-info-two--home3::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.5); /* Adjust the opacity (0.3–0.6 for lighter/darker overlay) */
    z-index: 0;
}

/* Keep your content above the overlay */
.contact-info-two--home3 * {
    position: relative;
    z-index: 1;
}
.funfact-one__card::before, .funfact-one__card::after {
    content: "";
    width: calc(100% + 1px);
    height: calc(100% + 1px);
    background-color: #de6123;
    z-index: -1;
    transition: all 500ms 
ease;
}
.funfact-one__card:hover .funfact-one__card__icon-box {
    background-color: #1391ac!important;
}
.funfact-one__card__icon-box {
    background-color:#1391ac!important;
 
   
}

.icon{
 color:#fff!important;
}
.icon:hover{
 color:#1391ac!important;
}
.testimonials-two__quote {
    position: relative;
    margin-bottom: 19px;
    font-style: italic;
    font-weight: 500;
    color:#636363;
}
.fa-classic, .fas{
    color:#de6123;
}
.testimonials-two__quote__icon::after{
    color:#de6123!important;
}
.eolexi-slick__carousel.slick-slider .slick-dots li::after{
    border:1px solid #de6123;
}
.eolexi-slick__carousel.slick-slider .slick-dots li:hover{
     background-color:#1391ac!important;
}
.eolexi-slick__carousel.slick-slider .slick-dots li:hover, .eolexi-slick__carousel.slick-slider .slick-dots li.slick-active {
    background-color: #1391ac!important;
    
}
.testimonials-two__review__text span{
    color:#636363;
}
.testimonials-two__thumb__item::after{
   background-color: #1391ac!important; 
}
.why-choose-us {
    padding: 60px 0;
    text-align: center;
}

.why-choose-us h3 {
    font-size: 2.2rem;
    margin-bottom: 40px;
    color: #162452;
}

 .why-choose-us .cards-wrapper {
    display: flex;
    /*flex-wrap: wrap;*/
    gap: 20px;
    justify-content: center;
}

.why-choose-us .card {
    background: #fff;
    border-radius: 12px;
    padding: 15px 3px;
    /*width: 268px;*/
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    text-align: center; /* Center content */
}

.why-choose-us .card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.why-choose-us .card .icon {
    font-size: 3rem;
    margin-bottom: 15px;
    display: contents;
    /*background: #f0f0f0;*/
    border-radius: 50%;
    padding: 15px;
    color: #162452;
}

.why-choose-us .card h5 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: #162452;
}

.why-choose-us .card p {
    font-size: 0.95rem;
    color: #555;
    line-height: 1.5;
}

/* Responsive */
@media(max-width: 768px) {
    .why-choose-us .cards-wrapper {
        flex-direction: column;
        align-items: center;
    }
}
.page-header__bg::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: RGBA(var(--eolexi-black2-rgb, 22, 36, 82), 0.52);
}
.gmp-section {
    padding: 80px 0;
    background-color: #f9f9f9;
}

.gmp-container {
    max-width: 1200px;
    margin: 0 auto;
}

.gmp-row {
    display: flex;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
}

.gmp-content {
    flex: 1;
}

.gmp-content h3 {
    font-size: 2rem;
    color: #162452;
    margin-bottom: 20px;
}

.gmp-content p {
    font-size: 1rem;
    color: #555;
    line-height: 1.6;
    margin-bottom: 20px;
}

.gmp-content ul {
    list-style: none;
    padding: 0;
    margin-bottom: 25px;
}

.gmp-content ul li {
    margin-bottom: 10px;
    font-size: 0.95rem;
    color: #162452;
    position: relative;
    padding-left: 25px;
}

.gmp-content ul li::before {
    content: "✔";
    position: absolute;
    left: 0;
    color: #ff5722;
}

.btn-primary {
    display: inline-block;
    padding: 10px 25px;
    background-color: #162452;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    transition: 0.3s;
}

.btn-primary:hover {
    background-color: #ff5722;
}

.gmp-image {
    flex: 1;
    text-align: center;
}

.gmp-image img {
    max-width: 100%;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* Responsive */
@media(max-width: 992px) {
    .gmp-row {
        flex-direction: column-reverse;
    }
    .gmp-image {
        margin-bottom: 30px;
    }
}
  .contact-info-two--home3 .contact-info-two__inner {
  margin: 0px;
  padding: 0px;
  border-radius: 0px;
  background-color: transparent!important;
}



</style>
    <section class="about-one section-space">
        <div class="container">
            <div class="row gutter-y-50">
                <div class="col-lg-6 wow fadeInUp" data-wow-duration="1500ms">
                    <div class="about-one__image">
                        <img src="assets/images/about/about-1-1.jpg" alt="about" class="about-one__image__one">
                        <img src="assets/images/shapes/about-shape-1-1.png" alt="shape" class="about-one__image__shape">
                      <!-- /.about-one__experience -->
                    </div><!-- /.about-one__image -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="about-one__content">
                        <div class="sec-title">
                            <div class="sec-title__top">
                                <!--<img src="assets/images/shapes/sec-title-shape-1-1.png" alt="OUR ABOUT US" class="sec-title__shape">-->
                                <!--<h6 class="sec-title__tagline bw-split-in-up-fast">OUR ABOUT US</h6><!-- /.sec-title__tagline -->
                            </div><!-- /.sec-title__top -->
                            <h3 class="sec-title__title bw-split-in-up">Welcome to Qualimax Consultants, your trusted partner in pharmaceutical consulting <br>  and compliance solutions.</h3><!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->
                        <p class="about-one__text wow fadeInUp" data-wow-duration="1500ms">
                            We specialize in providing expert guidance, technical support, and professional training to help pharmaceutical, biotechnology, and life sciences organizations meet global regulatory and quality standards.
                        </p><!-- /.about-one__text -->
                       <h2>Our Expertise</h2>
                       <p>We provide a complete range of pharma consulting services, including</p>
                       <ul>
                            <li>GxP Audits –Conducting internal and supplier audits to ensure compliance and readiness for regulatory inspections.</li>
                            <li>Validation & Qualification of Processes – Verifying every process performs consistently and meets GMP and quality expectations.</li>
                             <li>Computer System Validation (CSV) –Validating computerized systems to ensure accuracy and security.</li>
                            <li>Data Integrity Awareness –Ensuring accuracy, reliability, and traceability of all critical data.</li>
                            <li>GxP Trainings –Empowering teams with practical knowledge of Good Practices and regulatory compliance.</li>
                      
                      
                       </ul>
                       
                    </div><!-- /.about-one__content -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row gutter-y-50 -->
        </div><!-- /.container -->
    </section><!-- /.about-one section-space -->

   
<!--<section class="gmp-section">-->
<!--  <div class="container gmp-container">-->
<!--    <div class="gmp-row">-->
      <!-- Left side: Content -->
<!--      <div class="gmp-content">-->
<!--        <h3>GMP Audit Services</h3>-->
<!--        <p>At <strong>Qualimax Consultants</strong>, we provide comprehensive GMP (Good Manufacturing Practice) audit services to help pharmaceutical companies ensure product quality, regulatory compliance, and operational excellence. Our expert team identifies gaps, evaluates processes, and provides actionable recommendations to maintain the highest standards.</p>-->
<!--        <ul>-->
<!--          <li>✅ Comprehensive Facility Audits</li>-->
<!--          <li>✅ Documentation Review</li>-->
          
<!--        </ul>-->
<!--        <a href="#contact" class="btn-primary">Learn More</a>-->
<!--      </div>-->

      <!-- Right side: Image -->
<!--      <div class="gmp-image">-->
<!--        <img src="assets/images/backgrounds/doctor-using-microscope-check-covid-sample_23-2148747864.jpg" alt="GMP Audit Services">-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->

<section class="empower-gmp-section">
  <div class="container">
    <div class="empower-content">
      <h2>Empower GMP</h2>
      <h3>Building Quality. Inspiring Compliance.</h3>
      <p>
         we help the organization to nurture the culture of quality and continuous improvement.
        Our goal is to empower pharmaceutical and life science teams with the right systems, training, and strategies to
        achieve <strong>Good Manufacturing Practice (GMP)</strong> excellence across every stage of operation.
      </p>
      <p>
        From QMS implementation and validation to audit readiness and data integrity assurance,
        we enable organizations to strengthen quality, ensure patient safety, and build trust that lasts.
      </p>
      <!--<a href="about.php" class="empower-btn">Learn More</a>-->
    </div>

    <div class="empower-image">
      <img src="assets/images/backgrounds/doctor-using-microscope-check-covid-sample_23-2148747864.jpg" alt="Empower GMP - Quality Excellence">
    </div>
  </div>
</section>
   
<section class="mission-vision-values">
  <div class="container-fluid">
    <div class="section-header">
      <h3>Our Core Principles</h3>
      <h2>Mission, Vision & Our Values</h2>
      <p>At Qualimax Consultants, we are driven by a clear purpose, forward-looking vision, and unwavering values that define every service we provide.</p>
    </div>

    <div class="card-wrapper">
      <!-- Mission -->
      <div class="info-card">
       
        <img src="assets/images/target.png">
        
        <br><br>
        <h2>Our Mission</h2>
        <p>Mission of the company is to provide a helping hand to pharmaceutical organizations as well as professionals working in the pharmaceutical industry. Our mission is to set higher benchmark of trust in the domain of supplier qualification.</p>
      </div>

      <!-- Vision -->
      <div class="info-card">
       
           <img src="assets/images/shared-vision.png">
        <br><br>
        <h2>Our Vision</h2>
        <p>To be the most trusted global partner in pharmaceutical consulting by enabling clients to maintain the highest standards of quality and innovation.</p>
      </div>

      <!-- Values -->
      <div class="info-card">
       
           <img src="assets/images/diamond.png">
     <br><br>
        <h2>Our Values</h2>
        <p>Integrity, excellence, and collaboration guide everything we do — ensuring transparency, client satisfaction, and continual improvement.</p>
      </div>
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