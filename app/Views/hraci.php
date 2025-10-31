<?= $this->extend("layout/template"); ?>
<?= $this->section("content") ?>

<ul class="nav nav-tabs justify-content-center border-0" role="tablist">
    <li class="nav-item barca-accent rounded m-2">
      <a class="nav-link active" data-bs-toggle="tab" href="#brankari">Brankáři</a>
    </li>
    <li class="nav-item barca-accent rounded m-2">
      <a class="nav-link" data-bs-toggle="tab" href="#obranci">Obránci</a>
    </li>
    <li class="nav-item barca-accent rounded m-2">
      <a class="nav-link" data-bs-toggle="tab" href="#zaloznici">Záložníci</a>
    </li>
    <li class="nav-item barca-accent rounded m-2">
      <a class="nav-link" data-bs-toggle="tab" href="#utocnici">Útočníci</a>
    </li>
  </ul>
  <div class="tab-content">

    
    <div id="brankari" class="tab-pane active"><br>
      <h3 class="text-center" style="text-decoration: underline;">Brankáři</h3>
      <div class="mt-3">
        <div class="row g-4">

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/milan.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Milan Heča</h5>
                    <p class="card-text">Brankář 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 29</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/borek.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Jiří Borek</h5>
                    <p class="card-text">Brankář 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 31</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/frystak.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Tomáš Fryšták</h5>
                    <p class="card-text">Brankář 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 30</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>


    <div id="obranci" class="tab-pane fade"><br>
      <h3 class="text-center" style="text-decoration: underline;">Obránci</h3>
      <div class="mt-3">
        <div class="row g-4">

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/reinberk.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Petr Reinberk</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 23</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/danicek.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Vlastimil Daníček</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 28</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/vasko.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Filip Vaško</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 5</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

        

        

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/ndefe.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Gigli Ndefe</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 2</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/stoj.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Andrej Stojčevski</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 4</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/koscel.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Martin Koscelník</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 7</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/hamza.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Jiří Hamza</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 25</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/mulder.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Jonathan Mulder</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 18</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/rundic.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Milan Rundić</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 3</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        
      </div>
    </div>
  </div>

    <div id="zaloznici" class="tab-pane fade"><br>
      <h3 class="text-center" style="text-decoration: underline;">Záložníci</h3>
      <div class="mt-3">
        <div class="row g-4">

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/petrz.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Milan Petržela</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 11</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/havlik.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Marek Havlík</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 20</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/travnik.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Michal Trávník</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 10</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

        

        

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/kim.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Seung-Bin Kim</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 77</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/juroska.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Pavel Juroška</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 24</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/blahut.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Patrik Blahút</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 15</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        

        

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/tetour.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Daniel Tetour</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 8</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/barat.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Daniel Barát</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 14</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-12 col-md-6 col-lg-4">
            <div class="card">
              <div class="row g-0">
                <div class="col-6 position-relative">
                  <img src=<?= base_url("img/marinelli.webp") ?> class="img-fluid h-100 w-100" alt="">
                  <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
                </div>
                <div class="col-6 d-flex">
                  <div class="card-body d-flex flex-column navbar-slovacko text-white">
                    <h5 class="card-title">Alan Marinelli</h5>
                    <p class="card-text">Obránce 1.FC Slovácko</p>
                    <p class="card-text">Číslo dresu: 9</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        
      </div>
    </div>
  </div>

  <div id="utocnici" class="tab-pane fade"><br>
    <h3 class="text-center" style="text-decoration: underline;">Útočníci</h3>
    <div class="mt-3">
      <div class="row g-4">

        <div class="col-12 col-md-6 col-lg-4">
          <div class="card">
            <div class="row g-0">
              <div class="col-6 position-relative">
                <img src=<?= base_url("img/kvasina.webp") ?> class="img-fluid h-100 w-100" alt="">
                <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
              </div>
              <div class="col-6 d-flex">
                <div class="card-body d-flex flex-column navbar-slovacko text-white">
                  <h5 class="card-title">Marko Kvasina</h5>
                  <p class="card-text">Obránce 1.FC Slovácko</p>
                  <p class="card-text">Číslo dresu: 27</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
          <div class="card">
            <div class="row g-0">
              <div class="col-6 position-relative">
                <img src=<?= base_url("img/krmelec.webp") ?> class="img-fluid h-100 w-100" alt="">
                <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
              </div>
              <div class="col-6 d-flex">
                <div class="card-body d-flex flex-column navbar-slovacko text-white">
                  <h5 class="card-title">Michael Krmenčík</h5>
                  <p class="card-text">Obránce 1.FC Slovácko</p>
                  <p class="card-text">Číslo dresu: 21</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
          <div class="card">
            <div class="row g-0">
              <div class="col-6 position-relative">
                <img src=<?= base_url("img/medveed.webp") ?> class="img-fluid h-100 w-100" alt="">
                <span class="fi fi-cz position-absolute top-0 start-0 m-2"></span>
              </div>
              <div class="col-6 d-flex">
                <div class="card-body d-flex flex-column navbar-slovacko text-white">
                  <h5 class="card-title">Žan Medved</h5>
                  <p class="card-text">Obránce 1.FC Slovácko</p>
                  <p class="card-text">Číslo dresu: 55</p>
                </div>
              </div>
            </div>
          </div>
        </div>
<?= $this->endSection(); ?>