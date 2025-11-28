 <?php include 'header.php'; ?> 
 
 
 
 <style>
     .eolexi-btn-two{
         background-color:#de6123!important;
     }
     .eolexi-btn-two::before{
         background-color:#1391ac!important;
     }
     .eolexi-btn-two::after {
         background-color:#1391ac!important;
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
.blog-details-page h3{
   
    font-size:1.25rem;

}
.read-more-btn {
  display: inline-block;
  padding: 10px 25px;
  background-color: #1391ac!important; /* blue tone */
  color: #fff;
  text-decoration: none;
  font-size: 16px;
  font-weight: 500;
  border-radius: 25px;
  transition: 0.3s ease;
  max-width:45%;
}

.read-more-btn:hover {
  background-color: #1391ac!important; /* darker blue on hover */
  transform: translateY(-2px);
  color:#fff;
}
 </style>
 
 
 
 
  <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/customer-needing-medication-informations_482257-80583.jpg);"></div>
        <div class="container">
            <div class="page-header__content">
                <h2 class="page-header__title">Blog </h2>
               
            </div><!-- /.page-header__content -->
        </div><!-- /.container -->
    </section><!-- /.page-header -->

    <section class="blog-details-page section-space">
        <div class="container">
            <div class="row gutter-y-60">
             <div class="col-md-4">
                 <div class="card">
          <img src="assets/images/blog/cultureblog.jpg" alt="QMS Support">
          <h3>Building a sustainable quality culture in the Pharmaceutical industry.</h3>
          <p>The pharmaceutical industry is a high-stakes environment where quality is a matter of life and death.</p><br>
          <a href="building-a-sustainable-quality.php" class="read-more-btn">Read More</a>
        </div> 
             </div> 
             
             
             <div class="col-md-4">
                <div class="card">
          <img src="assets/images/blog/virtual-audit.avif" alt="Internal Audit">
          <h3>Virtual Audits- Let’s Conduct Successfully!</h3>
          <p>As the COVID 19 outbreak has compelled entire world to perform possible activities virtually, pharmaceutical industry is also not an exception to this.</p><br>
      <a href="virtual-audit.php" class="read-more-btn">Read More</a>
        </div> 
             </div> 
             
             <div class="col-md-4">
                 <div class="card">
          <img src="assets/images/blog/sop-writing.avif" alt="Validation Services">
          <h3>Facing difficulties during SOP writing?</h3>
          <p> The expectation of SOP is to fulfill both; a combination of technical and fundamental requirements through its instructions.</p><br><br>
        <a href="SOP-writing.php" class="read-more-btn">Read More</a>
        </div> 
             </div> </div>
             <br>
              <div class="row">
            <div class="col-md-4">
                  <div class="card">
          <img src="assets/images/blog/data-intigrity.avif" alt="Training Programs">
          <h3>Data Integrity- Tough Task! Really?</h3><br>
          <p>Since Pharma industry has grown and practices are enhanced. Expectations of the regulatory agencies are very high from the pharmaceutical industry.</p>
        <a href="data-integrity.php" class="read-more-btn">Read More</a>
        </div>
             </div> 
             <div class="col-md-4">
                  <div class="card">
          <img src="assets/images/blog/quality-system.avif" alt="Regulatory Compliance">
          <h3>Quality Management System in Pharmaceutical Company -Kiran Patil</h3>
          <p>We all know as a basic principle that any product has its identity in the market by its Quality.</p>
       <a href="quality-management-system.php" class="read-more-btn">Read More</a>
        </div>
             </div> 
             
             </div>
             
             
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.blog-details-page -->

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