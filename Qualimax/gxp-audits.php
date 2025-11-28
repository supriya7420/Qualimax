<?php include 'header.php'; ?>

<!--<div class="preloader">-->
<!--    <div class="preloader__image" style="background-image: url(assets/images/loader.png);"></div>-->
<!--</div>-->
<!-- /.preloader -->    <div class="page-wrapper">
    <style>
        .contact-info-two__inner {
    margin-top: 86px;
    padding: 64px 66px;
    border-radius: 10px;
    background-color: #1391ac!important;
}
.service-details__title {
    /*margin-bottom: 12px;*/
    font-size: 27px;
    color: var(--eolexi-black, #222222);
    font-weight: 500;
    line-height: 1.318;
}
.scroll-to-top__text{
    color:#1391ac!important;;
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
.gxpaudit-cards {
    padding: 60px 0;
    /*background: #f9f9f9;*/
    text-align: center;
}

.section-title {
    font-size: 2rem;
    color: #162452;
    margin-bottom: 40px;
}

.cards-wrapper {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.card {
    /*background: #fff;*/
    border-radius: 12px;
    padding: 25px 20px;
    /*width: 220px;*/
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
    text-align: center;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.card .icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
    /*background: #162452;*/
    color: #fff;
    width: 60px;
    height: 60px;
    line-height: 60px;
    border-radius: 50%;
    display: inline-block;
    transition: transform 0.3s, background 0.3s;
}

.card:hover .icon {
    transform: scale(1.1);
    /*background: #ff5722;*/
}

.card p {
    font-size: 0.95rem;
    color: #555;
    line-height: 1.5;
}

/* Responsive */
@media(max-width: 768px) {
    .cards-wrapper {
        flex-direction: column;
        align-items: center;
    }
}
.industries-section {
    padding: 60px 0;
    /*background-color: #f5f7fa;*/
    text-align: center;
}

.section-title {
    font-size: 2rem;
    color: #162452;
    margin-bottom: 40px;
}

.industries-wrapper {
    display: flex;
    /*flex-wrap: wrap;*/
    justify-content: center;
    gap: 25px;
}

.industry-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px 20px;
    width: 220px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
    text-align: center;
}

.industry-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    background: linear-gradient(135deg, #162452, #ff5722);
    color: #fff;
}

.industry-card .icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
    display: inline-block;
    transition: transform 0.3s, color 0.3s;
}

.industry-card:hover .icon {
    transform: scale(1.2);
    color: #fff;
}

.industry-card p {
    font-size: 1rem;
    color: #162452;
    line-height: 1.4;
    margin: 0;
}

.industry-card:hover p {
    color: #fff;
}

/* Responsive */
@media(max-width: 768px) {
    .industries-wrapper {
        flex-direction: column;
        align-items: center;
    }
}


    </style>    
     <section class="page-header">
            <div class="page-header__bg" style="background-image: url(assets/images/services/audit2.webp);"></div>
            <div class="container">
                <div class="page-header__content">
                    <h2 class="page-header__title">GxP Audit</h2>
                   
                </div><!-- /.page-header__content -->
            </div><!-- /.container -->
        </section><!-- /.page-header -->

        <section class="service-details section-space">
            <div class="container">
                <div class="row gutter-y-50">
                 
                </div><!-- /.row -->
                <div class="service-details__content">
                    <div class="service-details__box service-details__box--1 wow fadeInUp" data-wow-duration="1500ms">
                        <h3 class="service-details__title">GxP Audit</h3><!-- /.service-details__title -->
                        <p class="service-details__text">
                            we provide comprehensive GxP Audit Services to ensure your pharmaceutical, biotechnology, and life sciences operations meet the highest levels of regulatory compliance, product quality, and data integrity.<br>
                            Our GxP audits are designed to evaluate your systems, facilities, and processes against global standards such as GMP (Good Manufacturing Practice), GLP (Good Laboratory Practice), GCP (Good Clinical Practice), and GDP (Good Distribution Practice). We help organizations identify compliance gaps, strengthen their quality management systems, and prepare confidently for regulatory inspections.
                        </p><!-- /.service-details__text -->
                    </div><!-- /.service-details__box -->
                    <div class="service-details__inner">
                        <div class="row gutter-y-30">
                            <div class="col-xl-6">
                                <div class="service-details__inner__content wow fadeInUp" data-wow-duration="1500ms">
                                    <h4>Our GxP Audit Services Include:</h4><br>
                                    <ul class="service-details__list list-unstyled">
                                        <li>
                                            <span class="service-details__list__icon"></span>
                                           Internal Compliance Audits: Independent assessment of your manufacturing, laboratory, and quality systems to ensure alignment with GxP requirements.
                                        </li>
                                        <li>
                                            <span class="service-details__list__icon"></span>
                                           Regulatory Readiness Audits: Preparing your team, documentation, and processes for inspections by FDA, EMA, WHO, MHRA, and other authorities.
                                        </li>
                                        <li>
                                            <span class="service-details__list__icon"></span>
                                           Process & System Audits: Detailed review of equipment qualification, data integrity, validation, and documentation systems.
                                        </li>
                                         <li>
                                            <span class="service-details__list__icon"></span>
                                          CAPA Implementation Support: Guidance on corrective and preventive actions to address audit findings effectively.
                                        </li>
                                    </ul><!-- /.service-details__list -->
                                  
                                </div><!-- /.service-details__inner__content -->
                            </div><!-- /.col-xl-6 -->
                            <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1500ms">
                                <div class="service-details__inner__image">
                                    <img src="assets/images/services/service-d-inner-1-1.jpg" alt="service details">
                                </div><!-- /.service-details__inner__image -->
                            </div><!-- /.col-xl-3 col-md-6 -->
                            <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1500ms">
                                <div class="service-details__inner__image">
                                    <img src="assets/images/services/service-d-inner-1-2.jpg" alt="service details">
                                </div><!-- /.service-details__inner__image -->
                            </div><!-- /.col-xl-3 col-md-6 -->
                        </div><!-- /.row gutter-y-30 -->
                    </div><!-- /.service-details__inner -->
                    <section class="gxpaudit-cards">
  <div class="container">
    <h3 class="section-title">Key Benefits of Our GxP Audit Services</h3>
    <div class="cards-wrapper">
      <div class="card">
        <div class="icon">⚡</div>
        <p>Ensures ongoing regulatory compliance and inspection readiness.</p>
      </div>
      <div class="card">
        <div class="icon">📈</div>
        <p>Improves the effectiveness of your Quality Management System (QMS).</p>
      </div>
      <div class="card">
        <div class="icon">🔍</div>
        <p>Identifies process weaknesses before they become compliance issues.</p>
      </div>
      <div class="card">
        <div class="icon">🛡️</div>
        <p>Strengthens data integrity and documentation practices.</p>
      </div>
      <div class="card">
        <div class="icon">🤝</div>
        <p>Builds confidence among clients, stakeholders, and regulatory bodies.</p>
      </div>
    </div>
  </div>
</section>
<!-- /.service-details__box -->
                 <section class="industries-section">
  <div class="container">
    <h3 class="section-title">Industries We Serve</h3>
    <div class="industries-wrapper">
      <div class="industry-card">
        <div class="icon">💊</div>
        <p>Pharmaceutical Manufacturing</p>
      </div>
      <div class="industry-card">
        <div class="icon">🧬</div>
        <p>Biopharmaceuticals</p>
      </div>
      <div class="industry-card">
        <div class="icon">🔬</div>
        <p>Clinical Research Organizations (CROs)</p>
      </div>
      <div class="industry-card">
        <div class="icon">🏭</div>
        <p>Contract Manufacturing & Testing Labs</p>
      </div>
      <div class="industry-card">
        <div class="icon">🚚</div>
        <p>Distribution & Supply Chain Partners</p>
      </div>
    </div>
  </div>
</section>

                </div><!-- /.service-details__content -->
               
            <p>At Qualimax Consultants, our mission is to support your organization in achieving regulatory excellence and quality assurance through professional, independent, and globally aligned GxP audits.
Partner with us to ensure your operations remain compliant, efficient, and inspection-ready at every time.<br><br>
<span style="font-weight:bold;">📞 Contact us today to learn how our experts can help streamline your compliance journey.</span></p>
            </div><!-- /.container -->
            

            <section class="contact-info-two">
                <div class="container">
                    <div class="contact-info-two__inner">
                        <div class="row gutter-y-40 align-items-center">
                            <div class="col-lg-8 col-lg-7 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                <div class="contact-info-two__content">
                                    <h3 class="contact-info-two__title">Connect with Qualimax Consultants to discuss your organization quality, compliance, and regulatory needs.</h3>
                                    <div class="contact-info-two__info">
                                        <ul class="contact-info-two__list list-unstyled">
                                            <li>
                                                <span class="contact-info-two__list__icon"><i class="icon-phone-2"></i></span>
                                                <div class="contact-info-two__list__content">
                                                    <h3 class="contact-info-two__list__title">Get Contact Now</h3>
                                                    <a href="tel:+11234751328" class="contact-info-two__list__text">+91 9561084851</a>
                                                </div>
                                            </li>
                                            <li>
                                                <span class="contact-info-two__list__icon"><i class="icon-email-2"></i></span>
                                                <div class="contact-info-two__list__content">
                                                    <h3 class="contact-info-two__list__title">Your Email Address</h3>
                                                    <a href="mailto:eolexi@envato.com" class="contact-info-two__list__text">info@qualimaxconsultants.com</a>
                                                </div>
                                            </li>
                                        </ul><!-- /.contact-info-two__list -->
                                    </div><!-- /.contact-info-two__info -->
                                </div><!-- /.contact-info-two__content -->
                            </div><!-- /.col-lg-8 col-lg-7 -->
                            <div class="col-lg-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                <div class="contact-info-two__button">
                                    <a href="contact.html" class="eolexi-btn">
                                        <span class="eolexi-btn__text"><span>Contact Now</span></span>
                                        <span class="eolexi-btn__icon"><i class="icon-arrow-right"></i></span>
                                    </a><!-- /.eolexi-btn -->
                                </div><!-- /.contact-info-two__button -->
                            </div><!-- /.col-lg-4 -->
                        </div><!-- /.row gutter-y-40 -->
                    </div><!-- /.contact-info-two__inner -->
                </div><!-- /.container -->
            </section><!-- /.contact-info-two -->
        </section><!-- /.service-details section-space -->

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