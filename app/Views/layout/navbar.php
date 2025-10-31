<nav class="navbar navbar-expand-lg navbar-slovacko" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= base_url('/') ?>"><img src="<?= base_url('img/logo.png') ?>" alt="Logo" class="img-fluid" style="max-height: 80px;"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01"
      aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarColor01">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <?= anchor("/", "Home", ['class' => 'nav-link fs-5 text-white']) ?>
        </li>
        <li class="nav-item">
          <?= anchor("carousel", "Carousel", ['class' => 'nav-link fs-5 text-white']) ?>
        </li>
        <li class="nav-item fs-4">
          <?= anchor("tabulka", "Tabulka", ['class' => 'nav-link fs-5 text-white']) ?>
        </li>
        <li class="nav-item fs-4">
          <?= anchor("hraci", "Hráči", ['class' => 'nav-link fs-5 text-white']) ?>
        </li>
      </ul>
    </div>
  </div>
</nav>
