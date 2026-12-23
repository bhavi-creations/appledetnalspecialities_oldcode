<?php require __DIR__.'/header.php'; ?>
<main>
    <?php hero($page); ?>
    <section class="dsdl1-about-section container">
        <?php introduction($page); ?>
        <div class="row align-items-center justify-content-center g-4">
            <div class="col-md-5">
                <img src="images1/Dr.kalyan-chakravarthy.JPG" alt="" class="img-fluid rounded shadow">
            </div>
            <div class="col-md-5">
                <h2>Our history</h2>
                <p>Apple Dental Specialities opened in Vizianagaram, Andhra Pradesh, in 2010.</p>
                <blockquote class="blockquote">
                    <p>“We aim to lead the field of dentistry, embracing advancements and serving the community with excellence.”</p>
                    <footer class="blockquote-footer mt-2">Dr. Kalyan Chakravarty</footer>
                </blockquote>
            </div>
        </div>
    </section>
    <?php questions($page); relatedReading($page); ?>
</main>
<?php require __DIR__.'/footer.php'; ?>
