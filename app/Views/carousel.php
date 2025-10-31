<?= $this->extend("layout/template"); ?> 

<?= $this->section("content") ?>
<div class="text-center">
    <h1>Carousel</h1>
    <div id="demo" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
    </div>

    <div id="carouselExample" class="carousel slide m-4" data-bs-ride="carousel">
      <div class="carousel-inner">

        <div class="carousel-item active">
          <div class="d-flex">
            <div class="col-md-6">
              <img src="<?= base_url('img/stadion.jpg') ?>" class="d-block w-100" alt="">
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-center navbar-slovacko text-white"
              style="margin-left: 5px;">
              <div>
                <h5 class="display-5">Stadion</h5>
              </div>
            </div>
          </div>
        </div>


        <div class="carousel-item">
          <div class="d-flex">
            <div class="col-md-6">
              <img src="<?= base_url('img/vitez-poharu.jpg') ?>" class="d-block w-100" alt="">
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-center navbar-slovacko text-white "
              style="margin-left: 5px;">
              <div>
                <h5 class="display-5">Vítěz Mol Cupu 21/22</h5>
              </div>
            </div>
          </div>
        </div>


        <div class="carousel-item">
          <div class="d-flex">
            <div class="col-md-6">
              <img src="<?= base_url('img/carousel.webp') ?>" class="d-block w-100" alt="">
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-center navbar-slovacko text-white"
              style="margin-left: 5px;">
              <div>
                <h5 class="display-5">Věrná fanynka Růženka</h5>
              </div>
            </div>
          </div>
        </div>
      </div>


      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
<?= $this->endSection(); ?>