<?php include 'header.php'; ?>

<main>
<?php hero($page); ?>
<section class="doctors-section-wrapper">
    <?php introduction($page); ?>
    <div class="container mb-5 doctors-section">
        <div class="row g-4 justify-content-center">

            <div class="col-sm-6 col-lg-4">
                <div class="doctor-card">
                    <img src="images1/kalyan.png" alt="" class="img-fluid" loading="lazy">
                    <div class="doctor-card-body">
                        <h3 class="h4">Dr. Kalyan Chakravarty</h3>

                        <a href="<?= esc(sitePath('/appointment')) ?>" class="btn btn-primary mt-3">Request an appointment</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="doctor-card">
                    <img src="images1/madhuri.png" alt="" class="img-fluid rounded" loading="lazy">
                    <div class="doctor-card-body text-center">
                        <h3 class="h4">Dr. T. Madhuri</h3>

                        <a href="<?= esc(sitePath('/appointment')) ?>" class="btn btn-primary mt-3">Request an appointment</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                <div class="doctor-card">
                    <img src="images1/sarath.png" alt="" class="img-fluid rounded" loading="lazy">
                    <div class="doctor-card-body text-center">
                        <h3 class="h4">Dr. Sarath Chandra</h3>

                        <a href="<?= esc(sitePath('/appointment')) ?>" class="btn btn-primary mt-3">Request an appointment</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <h4 class="text-primary section-subtitle">Dedicated Professionals</h4>
            <h2 class="font-weight-bold section-title">Our <strong>Managers</strong></h2>
            <p class="text-muted section-description">
                Meet the key individuals ensuring smooth operations and exceptional patient care.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="doctor-card">
                    <img src="images1/k.kiran.jpg" alt="Mr. K. Kiran Kumar" class="img-fluid rounded">
                    <div class="doctor-card-body text-center">
                        <h4>Mr. K. Kiran Kumar</h4>
                        <p>Supervisor</p>

                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="doctor-card">
                    <img src="images1/k.radha.jpg" alt="Mrs. K. Radha" class="img-fluid rounded">
                    <div class="doctor-card-body text-center">
                        <h4>Mrs. K. Radha</h4>
                        <p>Manager | Patient Counsellor</p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5" data-aos="fade-in">
    <div class="row">
        <div class="col-12 text-center mb-4" data-aos="fade-up" data-aos-delay="100">
            <h2 class="font-weight-bold section-title">Our <strong>Auxiliary Team</strong></h2>
            <p class="text-muted section-description">
                Meet our dedicated auxiliary team who work tirelessly to ensure a smooth and comfortable dental experience for all our patients.
            </p>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-8" data-aos="fade-up" data-aos-delay="200">
            <img src="images1/banner6.jpg" alt="Our Auxiliary Team" class="img-fluid rounded shadow">
        </div>
    </div>
</section>
<?php questions($page); relatedReading($page); ?>
</main>
<?php include 'footer.php'; ?>
