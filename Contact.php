<?php
require_once __DIR__.'/includes/forms.php';
require __DIR__.'/header.php';
?>
<main>
<?php hero($page); ?>
<section class="contact-info-section py-5" data-aos="fade-up">

    <div class="container">
        <?php introduction($page); ?>
        <div class="row g-4">

            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-form">
                    <h3>Get in Touch</h3>

                    <form action="contactform.php" method="post" role="form" class="php-email-form"
                        data-aos-delay="100">
                        <?php formFields('contact'); ?>
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" autocomplete="name" maxlength="100" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-number">Phone number</label>
                            <input type="tel" class="form-control" id="contact-number" name="number" autocomplete="tel" inputmode="tel" maxlength="20" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" autocomplete="email" maxlength="100" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Your query/problem</label>
                            <textarea class="form-control" id="message" name="message" maxlength="2000" rows="5" placeholder="Your query" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send</button>
                    </form>
                </div>
            </div>

            <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
                <div class="contact-info">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-map-marker-alt icon"></i> <?= esc(CLINIC_STREET.', '.CLINIC_CITY) ?></p>
                    <p><i class="fas fa-phone icon"></i> <?= phoneLink('contact') ?></p>
                    <p><i class="fas fa-envelope icon"></i> info@appledentalvzm.in</p>
                    <p><i class="fas fa-clock icon"></i> <?= esc(CLINIC_HOURS) ?></p>
                    <a class="btn btn-success" href="https://maps.app.goo.gl/qMVVdefxxP6HKXB16" target="_blank" rel="noopener noreferrer">360 degree view</a>
                </div>
            </div>
        </div>
    </div>

</section>

<section style="padding: 50px 0; background-color: #f1f1f1;" data-aos="fade-up">
    <div class="container">

        <div class="text-center mb-5" data-aos="zoom-in">
            <h2 style="font-weight: bold; font-size: 2rem; color: #333;">Find Us Here</h2>
            <p style="font-size: 1rem; color: #666;">Explore our location and take a 360-degree view of our facility.</p>
        </div>

        <div class="contact-container">

            <div class="google-map" data-aos="fade-right" data-aos-delay="100">
                <iframe title="Clinic location" src="https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d30334.605525010476!2d83.38071781801781!3d18.12583900511469!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m3!3m2!1d18.136257!2d83.3896213!4m5!1s0x3a3be551bb580c3f%3A0xa15d74cd17e1d939!2sD.%20NO.%2022-1-10%2C%20Ist%20Floor%2C%20Apple%20Dental%20Specialities%2C%20A.G%20Complex%2C%20Ananda%20Gajapathi%20Rd%2C%20Ambati%20Satram%20Area%2C%20Vizianagaram%2C%20Andhra%20Pradesh%20535002!3m2!1d18.115064399999998!2d83.4140839!5e0!3m2!1sen!2sin!4v1735639081429!5m2!1sen!2sin"
                    width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <div class="logo-section" data-aos="fade-left" data-aos-delay="200">
                <iframe title="360 degree clinic view" src="https://www.google.com/maps/embed?pb=!4v1737188141527!6m8!1m7!1sCAoSLEFGMVFpcFBfeE9wY251a3hwUFFhYnNSVlh5a2lHZ05Sb0k3MExqT29RUWJp!2m2!1d18.11568935919561!2d83.41469168614333!3f97.03479452054793!4f0.1282191780821904!5f0.7820865974627469" width="100%"
                    height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

<?php questions($page); relatedReading($page); ?>
</main>
<script src="js/forms.js"></script>

<?php include 'footer.php'; ?>
