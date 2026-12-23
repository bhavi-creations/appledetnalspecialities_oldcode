<nav class="navbar navbar-expand-lg navbar-dark header_background footer_content" aria-label="Main">
  <div class="container">
    <a class="navbar-brand d-lg-none" href="<?= esc(sitePath('/')) ?>">
      <img src="images1/apple-dental-vzm-logo.png" alt="Apple Dental Specialities home" class="img-fluid nav_mini_img">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav align-items-lg-center">
        <?php foreach (['/'=>'Home', '/About'=>'About Us','/service'=>'Treatments','/doctor'=>'Our Team',
                        '/gallery'=>'Gallery','/blogs'=>'Blogs','/Contact'=>'Contact Us'] as $route => $label): ?>
          <?php if ($route === '/service'): ?>
            <li class="nav-item dropdown">
              <a class="nav-link d-inline-block" href="<?= esc(sitePath($route)) ?>"><b>Treatments</b></a>
              <button class="btn dropdown-toggle dropdown-toggle-split text-white" id="treatmentsDropdown"
                      data-bs-toggle="dropdown" type="button" aria-label="Show treatments" aria-expanded="false"></button>
              <ul class="dropdown-menu treatment-links" aria-labelledby="treatmentsDropdown">
                <?php foreach (treatments() as $item): ?>
                  <li><a href="<?= esc(sitePath($item['path'])) ?>" class="dropdown-item">
                    <img src="images1/icons_nav/<?= esc($item['icon']) ?>" alt="" width="24" height="24">
                    <?= esc(treatmentName($item)) ?>
                  </a></li>
                <?php endforeach ?>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?= esc(sitePath($route)) ?>"
                <?= ($page['path'] ?? '') === $route ? 'aria-current="page"' : '' ?>><b><?= esc($label) ?></b></a></li>
          <?php endif ?>
        <?php endforeach ?>
        <li class="nav-item">
          <a href="<?= esc(sitePath('/appointment')) ?>" class="navbar-book-btn btn btn-primary text-white px-3 py-1">
            <b>Request appointment</b>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
