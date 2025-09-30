<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/helper/home.php';
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/header.php';

$carFiles = getCarFiles();
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">


            <div class="row mb-3">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Dashboard Auto Future</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row g-4 mb-4 text-center">
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5>Totali Makina</h5>
                            <h2><?= count($carFiles) ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5>Shitjet Mujore</h5>
                            <h2>75</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5>Makina të Reja</h5>
                            <h2>30</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5>Makina të Përdorura</h5>
                            <h2><?= count($carFiles) - 30 ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Grafiku i Shitjeve Mujore</h5>
                            <canvas id="salesChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <?php
                $chunks = array_chunk($carFiles, 4);
                foreach ($chunks as $row) :
                    foreach ($row as $file) :
                        $relativePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $file);
                        $modalId = "carModal" . md5($file);
                        $carName = pathinfo($file, PATHINFO_FILENAME);
                ?>
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 shadow-sm">
                                <img src="<?= $relativePath ?>" class="card-img-top" style="height:180px; object-fit:cover;">
                                <div class="card-body text-center">
                                    <h6 class="fw-semibold"><?= $carName ?></h6>
                                    <button class="btn btn-primary btn-sm mt-2" style="width:80%;" data-bs-toggle="modal" data-bs-target="#<?= $modalId ?>">Shiko Detajet</button>
                                </div>
                            </div>
                        </div>


                        <div class="modal fade" id="<?= $modalId ?>" tabindex="-1">
                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                <div class="modal-content p-4">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><?= $carName ?> - Detajet e Makinës</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body row">
                                        <div class="col-md-6">
                                            <img src="<?= $relativePath ?>" class="img-fluid mb-2 rounded">
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Emri Makine:</strong> <?= $carName ?></p>
                                            <p><strong>Çmimi:</strong> $<?= number_format(rand(50, 200), 2) ?></p>
                                            <p><strong>Informacion:</strong> Informacion i detajuar për këtë makinë.</p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Mbyll</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                <?php
                    endforeach;
                endforeach;
                ?>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Shitjet e Makina',
                data: [12, 19, 14, 18, 22, 20, 25, 30, 28, 26, 32, 35],
                backgroundColor: '#032c69ff',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/footer.php'; ?>