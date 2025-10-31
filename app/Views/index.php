<?= $this->extend("layout/template"); ?>
<?= $this->section("content") ?>

<?php
$articles = [
    [
        'image' => 'img/carousel1.webp',
        'title' => 'SLO | Informace pro fanoušky, kteří se chystají podpořit Slovácko v Karviné',
        'date'  => '27.10.2025',
    ],
    [
        'image' => 'img/carousel2.webp',
        'title' => 'FOTOGALERIE | Sobotní utkání Slovácka na Dukle ve fotografiích',
        'date'  => '27.10.2025',
    ],
    [
        'image' => 'img/carousel3.webp',
        'title' => 'Béčko Slovácka nestačilo na Uničov',
        'date'  => '27.10.2025',
    ],
    [
        'image' => 'img/carousel4.webp',
        'title' => 'Slovácko na Dukle neuspělo a prohrálo',
        'date'  => '25.10.2025',
    ],
    [
        'image' => 'img/carousel5.webp',
        'title' => 'TISKOVKA | Vlastimil Daníček po zápase s Duklou Praha',
        'date'  => '25.10.2025',
    ],
];
?>

<div class="text-center">
    <h1>Hlavní nadpis</h1>
    <div class="container mt-3">
        <div class="row">

            
            <div class="col-12 col-md-6 mb-3">
                <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
                    <div class="position-absolute top-0 start-0 w-100 h-100"
                         style="background-size: cover; background-position:center; background-image: url('<?= base_url($articles[0]['image']) ?>')">
                    </div>
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 
                                d-flex flex-column justify-content-end text-white text-left p-3">
                        <h5 class="display-3 fs-2"><?= $articles[0]['title'] ?></h5>
                        <div class="mt-2 fs-5 text-white"><?= $articles[0]['date'] ?></div>
                    </div>
                </div>
            </div>

            
            <div class="col-12 col-md-6">
                <div class="row">

                    <div class="col-6 mb-3">
                        <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
                            <div class="position-absolute top-0 start-0 w-100 h-100"
                                 style="background-size: cover; background-position:center; background-image: url('<?= base_url($articles[1]['image']) ?>')">
                            </div>
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 
                                        d-flex flex-column justify-content-end text-white text-left p-2">
                                <h5 class="fs-6"><?= $articles[1]['title'] ?></h5>
                                <div class="mt-1 text-white"><?= $articles[1]['date'] ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 mb-3">
                        <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
                            <div class="position-absolute top-0 start-0 w-100 h-100"
                                 style="background-size: cover; background-position:center; background-image: url('<?= base_url($articles[2]['image']) ?>')">
                            </div>
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 
                                        d-flex flex-column justify-content-end text-white text-left p-2">
                                <h5 class="fs-6"><?= $articles[2]['title'] ?></h5>
                                <div class="mt-1 text-white"><?= $articles[2]['date'] ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 mb-3">
                        <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
                            <div class="position-absolute top-0 start-0 w-100 h-100"
                                 style="background-size: cover; background-position:center; background-image: url('<?= base_url($articles[3]['image']) ?>')">
                            </div>
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 
                                        d-flex flex-column justify-content-end text-white text-left p-2">
                                <h5 class="fs-6"><?= $articles[3]['title'] ?></h5>
                                <div class="mt-1 text-white"><?= $articles[3]['date'] ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 mb-3">
                        <div class="ratio ratio-1x1 position-relative overflow-hidden rounded">
                            <div class="position-absolute top-0 start-0 w-100 h-100"
                                 style="background-size: cover; background-position:center; background-image: url('<?= base_url($articles[4]['image']) ?>')">
                            </div>
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 
                                        d-flex flex-column justify-content-end text-white text-left p-2">
                                <h5 class="fs-6"><?= $articles[4]['title'] ?></h5>
                                <div class="mt-1 text-white"><?= $articles[4]['date'] ?></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection(); ?>