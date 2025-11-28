
 <?php include 'header.php'; ?>
<style>
    .contact-one__image__inner img{
        max-width:100%!important;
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

</style>
   <div class="page-wrapper">
       
        <section class="page-header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/page-header-bg.jpg);"></div>
            <div class="container">
                <div class="page-header__content">
                    <h2 class="page-header__title">Contact Us</h2>
                    
                </div><!-- /.page-header__content -->
            </div><!-- /.container -->
        </section><!-- /.page-header -->
        
        <section class="contact-one section-space-top">
            <div class="contact-one__shape"></div><!-- /.contact-one__shape -->
            <div class="contact-one__bg" style="background-image: url(assets/images/shapes/contact-bg-1-1.png);"></div>
            <div class="container">
                <div class="row gutter-y-50">
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="00ms">
                        <div class="contact-one__image">
                            <div class="contact-one__image__inner">
                                <img src="assets/images/young-businesswoman-her-colleague-wearing-face-masks-while-working-computer-office-virus-epidemic (1).webp" alt="contact">
                            </div><!-- /.contact-one__image__inner -->
                            <div class="contact-one__call">
                                <span class="contact-one__call__icon"><i class="icon-phone"></i></span>
                                <div class="contact-one__call__content">
                                    <h4 class="contact-one__call__title">Get Contact Now</h4>
                                    <a href="tel:+11234751328" class="contact-one__call__number">+91 9561084851</a>
                                </div>
                            </div><!-- /.contact-one__call -->
                        </div><!-- /.contact-one__image -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="100ms">
                        <div class="contact-one__form">
                            <div class="sec-title sec-title--center">
                                <div class="sec-title__top">
                                   
                                </div><!-- /.sec-title__top -->
                                 <div id="successMessage" style="display:none; margin-top:15px;">
    <p style="color: #28a745; font-weight:600;">Thank you! Your enquiry has been sent successfully.We Will Contact You Soon</p>
</div>
                                <h3 class="sec-title__title bw-split-in-up">Contact Now</h3><!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                           <form class="contact-one__form__form contact-form-validated form-one wow fadeInUp" data-wow-duration="1500ms" action="send-mail.php" method="POST">

                                <div class="form-one__group">
                                    <div class="form-one__control form-one__control--full">
                                        <input id="name" type="text" name="name" placeholder="Your Name *">
                                    </div><!-- /.form-one__control -->
                                    <div class="form-one__control">
                                        <input id="phone" type="tel" name="phone" placeholder="Your Phone *">
                                    </div><!-- /.form-one__control -->
                                    <div class="form-one__control">
                                        <input id="email" type="email" name="email" placeholder="Your Email *">
                                    </div><!-- /.form-one__control -->
                                    <div class="form-one__control">
                                        <input id="subject" type="text" name="subject" placeholder="Your Subjects *">
                                    </div><!-- /.form-one__control -->
                                   <div class="form-one__control">
    <select name="service" aria-label="Select Service">
        <option selected disabled>Select Service</option>
        <option value="Service 01">Audit-service</option>
        <option value="Service 02">QMS-Support</option>
        <option value="Service 03">Training-services</option>
        <option value="Service 04">Qualification-Validation Service</option>
          <option value="Service 04">Supplier-Qualification-Audits Service</option>
    </select>
</div><!-- /.form-one__control -->
                                    <div class="form-one__control form-one__control--full">
                                        <textarea id="message" name="message" placeholder="Your Comments *"></textarea><!-- /# -->
                                    </div><!-- /.form-one__control -->
                                    <div class="form-one__control form-one__control--full">
                                        <div class="contact-one__form__button">
                                            <button type="submit"  class="eolexi-btn eolexi-btn--black">
                                                <span class="eolexi-btn__text"><span>SEND ENQUIRY</span></span>
                                                <span class="eolexi-btn__icon"><i class="icon-arrow-right"></i></span>
                                            </button><!-- /.eolexi-btn -->
                                        </div><!-- /.contact-one__form__button -->
                                       

                                    </div><!-- /.form-one__control -->
                                </div><!-- /.form-one__group -->
                            </form>
                            
                        </div><!-- /.contact-one__form -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row gutter-y-50 -->
            </div><!-- /.container -->
        </section><!-- /.contact-one section-space-top -->
        <section class="contact-map">
            <div class="container-fluid">
                <div class="google-map google-map__contact">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d9705.809707335296!2d73.80881406374786!3d20.041069312967068!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bddebd3a2000e33%3A0x27ffb31dc2dee694!2sQualimax%20Consultants!5e0!3m2!1sen!2sin!4v1760337776500!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                             </div><!-- /.google-map -->
            </div><!-- /.container-fluid -->
        </section><!-- /.contact-map -->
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
    <!-- /.search-popup -->  
    
    <?php include 'footer.php'; ?>
    <script>
$(document).ready(function () {

    $(".contact-one__form__form").on("submit", function (e) {
        e.preventDefault(); // Stop normal form submit

        $.ajax({
            url: "send-mail.php",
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

