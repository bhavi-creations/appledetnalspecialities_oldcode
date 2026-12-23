<footer class="dsdl4-footer-section">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-contact">
        <img src="images1/apple-dental-vzm-logo.png" alt="Apple Dental Specialities Logo">
        <h2>Contact Us</h2>
        <p><strong>Phone:</strong> <?= phoneLink() ?><br>
          <strong>Email:</strong> info@appledentalspecialities.com</p>
        <div class="social-links">
          <a aria-label="Instagram" href="https://www.instagram.com/apple_dental_specialities?igsh=MTd0bGIyZno4ejcxdw==" target="_blank"><i class="icon-instagram"></i></a>
          <a aria-label="YouTube" href="https://youtube.com/@kalyan_chakravarty?si=NK2PRJvjt_mPeBEn" target="_blank"><i class="icon-youtube"></i></a>
        </div>
      </div>
      <nav class="d-none d-md-block" aria-label="Quick links">
        <h2>Quick Links</h2>
        <ul>
          <?php foreach (['/' => 'Home', '/About' => 'About Us', '/doctor' => 'Our Team',
                         '/gallery' => 'Gallery', '/blogs' => 'Blogs', '/Contact' => 'Contact'] as $path => $label): ?>
            <li><a href="<?= esc(sitePath($path)) ?>"><?= esc($label) ?></a></li>
          <?php endforeach ?>
          <li><a href="https://g.co/kgs/vfcSHM8">Directions</a></li>
        </ul>
      </nav>
      <nav class="footer-services d-none d-md-block" aria-label="Our services">
        <h2>Our Services</h2>
        <ul>
          <?php foreach (treatments() as $item): ?>
            <li><a href="<?= esc(sitePath($item['path'])) ?>"><?= esc(treatmentName($item)) ?></a></li>
          <?php endforeach ?>
        </ul>
      </nav>
    </div>
    <div class="footer-bottom">
      <a href="<?= esc(sitePath('/terms')) ?>">Terms &amp; Conditions</a>
      <a href="<?= esc(sitePath('/privacy')) ?>">Privacy &amp; Policy</a>
      <a aria-label="Bhavi Creations" href="https://bhavicreations.com/" target="_blank" class="brand">
        Branding By @
        <img src="images1/icons/Bhavi_Branding_Stamp.png" width="40" height="40" alt="">
      </a>
    </div>
  </div>
</footer>

<a href="<?= esc(whatsappUrl()) ?>" aria-label="Message reception on WhatsApp" style="color: #fff;" class="whatsapp-link"
  target="_blank">
  <i class="icon-whatsapp" aria-hidden="true"></i>
</a>
<script src="js/site.js"></script>
</body>
</html>
