<?php
require_once __DIR__.'/includes/articles.php';
$items = articles();
require __DIR__.'/header.php';
$slides = [
    1 => 'Dentist examining a patient in a dental chair',
    2 => 'Dental examination using a mouth mirror',
    3 => 'Patient wearing protective glasses during a dental procedure',
];
?>
<main>
<section class="home-slider owl-carousel" aria-label="At the clinic">
    <?php foreach ($slides as $i => $alt): ?>
        <div class="slider-item">
            <picture>
                <source type="image/webp" sizes="100vw"
                    srcset="images1/home/home_slider<?= $i ?>-768.webp 768w, images1/home/home_slider<?= $i ?>-1513.webp 1513w">
                <img class="img-fluid" src="images1/home/home_slider<?= $i ?>.png" width="1513" height="500"
                     <?= $i === 1 ? 'fetchpriority="high" loading="eager"' : 'loading="lazy"' ?> alt="<?= esc($alt) ?>">
            </picture>
        </div>
    <?php endforeach ?>
</section>
<script>
    $('.home-slider').owlCarousel({
        items: 1, loop: false, nav: true, dots: false, autoplay: false,
        smartSpeed: matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300,
        navText: ['<span aria-hidden="true">‹</span>', '<span aria-hidden="true">›</span>']
    });
    $('.home-slider .owl-prev').attr({'aria-label':'Previous photo', role:'button'});
    $('.home-slider .owl-next').attr({'aria-label':'Next photo', role:'button'});
</script>
<section class="dsdl1-about-section">
    <div class="container">
        <h1 class="home-title"><?= esc($page['h1']) ?></h1>
        <?php introduction($page); ?>

        <div class="dsdl1-row">

            <div class="dsdl1-content" data-aos="fade-left" data-aos-duration="1000">
                <div class="dsdl1-tabs">
                    <ul class="nav nav-pills" id="dsdl1-about-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="dsdl1-tab-whatwedo" data-bs-toggle="pill" href="#dsdl1-content-whatwedo" role="tab" aria-controls="dsdl1-content-whatwedo" aria-selected="true">
                                <i class="fas fa-tools"></i> What We Do
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="dsdl1-tab-mission" data-bs-toggle="pill" href="#dsdl1-content-mission" role="tab" aria-controls="dsdl1-content-mission" aria-selected="false">
                                <i class="fas fa-bullseye"></i> Our Mission
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="dsdl1-tab-goal" data-bs-toggle="pill" href="#dsdl1-content-goal" role="tab" aria-controls="dsdl1-content-goal" aria-selected="false">
                                <i class="fas fa-star"></i> Our Vision
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="tab-content" id="dsdl1-about-tabContent">

                    <div class="tab-pane fade show active" id="dsdl1-content-whatwedo" role="tabpanel" aria-labelledby="dsdl1-tab-whatwedo">

                        <div class="row">

                            <div class="col-12 col-lg-6">
                                <h3>Planning your visit</h3>
                                <p>We examine your teeth and gums, discuss what you would like to change and explain the available options.</p>

                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="dsdl1-about-image" style="background-image: url('images1/home/what.png');">

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="tab-pane fade" id="dsdl1-content-mission" role="tabpanel" aria-labelledby="dsdl1-tab-mission">

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <h3>Helping you make decisions</h3>
                                <p>We aim to give you time to ask questions about treatment, comfort and follow-up care.</p>

                            </div>
                            <div class="col-12 col-lg-6">

                                <div class="dsdl1-about-image" style="background-image: url('images1/home/mission.png');">

                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="tab-pane fade" id="dsdl1-content-goal" role="tabpanel" aria-labelledby="dsdl1-tab-goal">

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <h3>Long-term oral health</h3>
                                <p>Our goal is to help patients and families understand everyday dental care and recognise when to seek advice.</p>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="dsdl1-about-image" style="background-image: url('images1/home/vision.png');">

                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<section class="service_section layout_padding">
    <div class="container">

        <div class="row justify-content-center mb-4 text-center" data-aos="fade-up">
            <div class="col-md-8">
                <h4 class="text-primary section-subtitle">COMPREHENSIVE DENTAL SERVICES</h4>
                <h2 class="font-weight-bold section-title">Dental Treatments<strong> We Offer</strong></h2>
                <p class="text-muted section-description">Explore a wide range of treatments, all tailored to give you a radiant and healthy smile.</p>
            </div>

        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="box">
                    <div class="img-box">
                        <img src="./images1/icons/dental-implant.png" alt="">
                    </div>
                    <div class="detail-box">
                        <h4>Dental Implants</h4>
                        <p>Restore your smile with durable and natural-looking implants.</p>
                        <a href="<?= esc(sitePath('/Dental-Implants-Treatment-In-Vizianagaram')) ?>" class="learn-more-link" aria-label="Learn more about Dental Implants in Vizianagaram">Learn More <i class="fa-solid fa-arrow-right"></i> </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="box">
                    <div class="img-box">
                        <img src="./images1/icons/root-canal.png" alt="">
                    </div>
                    <div class="detail-box">
                        <h4>Root Canal</h4>
                        <p>Save infected teeth and maintain oral health with expert Specialities.</p>
                        <a href="<?= esc(sitePath('/Rootcanal-Treatment-In-Vizianagaram')) ?>" class="learn-more-link" aria-label="Learn more about Root Canal Treatment in Vizianagaram">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="box">
                    <div class="img-box">
                        <img src="./images1/icons/invisible.png" alt="">
                    </div>
                    <div class="detail-box">
                        <h4>Clear aligners</h4>
                        <p>Achieve the perfect smile with comfortable and discreet clear aligners.</p>
                        <a href="<?= esc(sitePath('/Clear-Aligners-In-Vizianagaram')) ?>" class="learn-more-link" aria-label="Learn more about Clear Aligners in Vizianagaram">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="box">
                    <div class="img-box">
                        <img src="./images1/icons/smile.png" alt="">
                    </div>
                    <div class="detail-box">
                        <h4>Smile Makeover</h4>
                        <p>Transform your smile with personalized digital design solutions.</p>
                        <a href="<?= esc(sitePath('/Smile-Makeover-Treatment-In-Vizianagaram')) ?>" class="learn-more-link" aria-label="Learn more about Smile Makeover in Vizianagaram">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt-2" data-aos="fade-up" data-aos-delay="500">
            <div class="col-12 text-center">
                <a href="<?= esc(sitePath('/service')) ?>" class="btn-custom">View All Services</a>
            </div>
        </div>
    </div>
</section>
<section id="whychooseSection">
    <div class="container">

        <div class="section-heading" data-aos="fade-up">
            <h4 class="text-primary section-subtitle" style="color: #ea232c !important;">WHAT SETS US APART</h4>
            <h2 class="font-weight-bold section-title">Why<strong style="color: #f8f6f6;"> Choose Us</strong> </h2>
            <p class="text-muted section-description" style="color: #ebdcdcde !important;">A look inside the clinic.</p>

        </div>

        <div class="row align-items-center">

            <div class="col-lg-5 col-md-6 mb-4 mb-md-0" data-aos="fade-right" data-aos-delay="100">

                <div class="swiper my-custom-swiper" data-aos="fade-up" data-aos-delay="100">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide custom-slide">
                            <img src="images1/1.png" alt="Dental chair and overhead light in a treatment room" decoding="async" loading="lazy">
                        </div>

                        <div class="swiper-slide custom-slide">
                            <img src="images1/2.png" alt="Dental chair with an instrument unit and monitor" decoding="async" loading="lazy">
                        </div>

                        <div class="swiper-slide custom-slide">
                            <img src="images1/3.png" alt="Clinic treatment area with several dental chairs" decoding="async" loading="lazy">
                        </div>

                        <div class="swiper-slide custom-slide">
                            <img src="images1/4.png" alt="Dental team assisting with an examination" decoding="async" loading="lazy">
                        </div>

                        <div class="swiper-slide custom-slide">
                            <img src="images1/5.png" alt="Dentist and assistant working beside a dental chair" decoding="async" loading="lazy">
                        </div>

                        <div class="swiper-slide custom-slide">
                            <img src="images1/7.png" alt="Dental team preparing instruments during a visit" decoding="async" loading="lazy">
                        </div>

                        <div class="swiper-slide custom-slide">
                            <img src="images1/8.png" alt="Dentist examining a patient under a treatment light" decoding="async" loading="lazy">
                        </div>

                        <div class="swiper-slide custom-slide">
                            <img src="images1/9.png" alt="Dentist using an overhead light during an examination" decoding="async" loading="lazy">
                        </div>
                    </div>

                    <div class="swiper-pagination my-custom-pagination" data-aos="fade-up" data-aos-delay="800"></div>

                    <div class="swiper-button-next my-custom-next"></div>
                    <div class="swiper-button-prev my-custom-prev"></div>
                </div>

                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        new Swiper('.my-custom-swiper', {
                            slidesPerView: 1, // Show one image at a time
                            spaceBetween: 20,
                            loop: true,
                            autoplay: false,
                            pagination: {
                                el: '.my-custom-pagination',
                                clickable: true,
                            },
                            navigation: {
                                nextEl: '.my-custom-next',
                                prevEl: '.my-custom-prev',
                            },
                            observer: true,
                            observeParents: true,
                        });
                    });
                </script>

            </div>

            <div class="col-lg-7 col-md-6" data-aos="fade-left" data-aos-delay="200">
                <div class="whyChoose-right">

                    <div class="blurb" data-aos="fade-up" data-aos-delay="300">
                        <div class="blurb-content">
                            <div class="blurb-image">
                                <i class="fa-solid fa-tooth"></i>
                            </div>
                            <div class="blurb-text">
                                <h4>Dental care for adults and children</h4>
                            </div>
                        </div>
                    </div>
                    <div class="blurb" data-aos="fade-up" data-aos-delay="400">
                        <div class="blurb-content">
                            <div class="blurb-image">
                                <i class="fa-solid fa-tooth"></i>
                            </div>
                            <div class="blurb-text">
                                <h4>Highly Trained and Skilled Team of Dentists</h4>
                            </div>
                        </div>
                    </div>
                    <div class="blurb" data-aos="fade-up" data-aos-delay="500">
                        <div class="blurb-content">
                            <div class="blurb-image">
                                <i class="fa-solid fa-tooth"></i>
                            </div>
                            <div class="blurb-text">
                                <h4>An examination before treatment planning</h4>
                            </div>
                        </div>
                    </div>
                    <div class="blurb" data-aos="fade-up" data-aos-delay="600">
                        <div class="blurb-content">
                            <div class="blurb-image">
                                <i class="fa-solid fa-tooth"></i>
                            </div>
                            <div class="blurb-text">
                                <h4>Personalized Treatment Plans Tailored to Your Needs</h4>
                            </div>
                        </div>
                    </div>
                    <div class="blurb" data-aos="fade-up" data-aos-delay="700">
                        <div class="blurb-content">
                            <div class="blurb-image">
                                <i class="fa-solid fa-tooth"></i>
                            </div>
                            <div class="blurb-text">
                                <h4>Guidance on follow-up visits</h4>
                            </div>
                        </div>
                    </div>
                    <div class="blurb" data-aos="fade-up" data-aos-delay="800">
                        <div class="blurb-content">
                            <div class="blurb-image">
                                <i class="fa-solid fa-tooth"></i>
                            </div>
                            <div class="blurb-text">
                                <h4>Discuss costs before treatment</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="dsdl-container">
    <section class="dsdl-our-doctors">
        <div class="container">
            <div class="dsdl-section-header" data-aos="fade-up">
                <h4 class="text-primary section-subtitle">THE EXPERTS YOU TRUST</h4>
                <h2 class="font-weight-bold section-title">Meet Our<strong> Dental Team</strong></h2>
                <p class="text-muted section-description">Get to know our highly skilled and dedicated professionals.</p>
            </div>
            <div class="swiper dsdl-swiper-container" data-aos="fade-up" data-aos-delay="100">
                <div class="swiper-wrapper">
                    <div class="swiper-slide dsdl-doctor-card" data-aos="zoom-in" data-aos-delay="200">
                        <div class="hover-popup-image">
                            <img src="images1/kalyan.png" alt="" class="img-fluid">
                        </div>
                        <h4>Dr. Kalyan Chakravarty</h4>
                    </div>
                    <div class="swiper-slide dsdl-doctor-card" data-aos="zoom-in" data-aos-delay="300">
                        <div class="hover-popup-image">
                            <img src="images1/madhuri.png" alt="" class="img-fluid">
                        </div>
                        <h4>Dr. T. Madhuri</h4>
                    </div>
                    <div class="swiper-slide dsdl-doctor-card" data-aos="zoom-in" data-aos-delay="400">
                        <div class="hover-popup-image">
                            <img src="images1/sarath.png" alt="" class="img-fluid">
                        </div>
                        <h4>Dr. Sarath Chandra</h4>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>
</div>

<script>
    var swiper = new Swiper('.dsdl-swiper-container', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: false,
        pagination: { el: '.dsdl-swiper-container .swiper-pagination', clickable: true },
        observer: true,
        observeParents: true,
        breakpoints: {
            768: {
                slidesPerView: 2,
                spaceBetween: 20
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30
            },
        },
    });
</script>

<section class="container my-5">
    <h2 class="text-center section-title mb-4">Latest articles</h2>
    <div class="row g-4">
        <?php foreach (array_slice($items, 0, 3) as $item): ?>
            <div class="col-lg-4"><?php articleCard($item, true); ?></div>
        <?php endforeach ?>
    </div>
    <div class="text-center mt-4"><a class="btn btn-primary" href="<?= esc(sitePath('/blogs')) ?>">View all articles</a></div>
</section>
<?php questions($page); relatedReading($page); ?>
</main>
<?php require __DIR__.'/footer.php'; ?>
