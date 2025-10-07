<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/helper/home.php';
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/header.php';

$carFiles = getCarFiles();
?>

<style>
    .modal {
        z-index: 2000 !important;
        transition: transform 0.5s ease, opacity 0.5s ease;
    }

    .modal.fade .modal-dialog {
        transform: translateY(-50px);
        opacity: 0;
    }

    .modal.show .modal-dialog {
        transform: translateY(0);
        opacity: 1;
    }

    .modal-backdrop {
        z-index: 1990 !important;
        background: rgba(0, 0, 0, 0.45);
    }

    .modal-dialog {
        margin-top: 50px;
    }

    .btn-sm {
        font-size: 0.75rem;
        transition: all 0.3s ease;
    }

    .btn-sm:hover {
        transform: scale(1.05);
    }

    .d-flex-btns {
        display: flex;
        justify-content: space-between;
        gap: 4px;
    }

    .d-flex-btns .btn {
        flex: 1;
        transition: all 0.3s ease;
    }

    .card {
        transform: translateY(30px);
        opacity: 0;
        transition: transform 0.6s ease, opacity 0.6s ease, box-shadow 0.3s ease, background 0.5s ease;
        border-radius: 12px;
        cursor: pointer;
        background: linear-gradient(145deg, #f0f3f7, #d9e2ec);
        position: relative;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .card.show {
        transform: translateY(0);
        opacity: 1;
    }

    .card:hover {
        transform: translateY(-10px) scale(1.05);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
    }

    .card img {
        transition: transform 0.5s ease;
    }

    .card:hover img {
        transform: scale(1.1) rotate(1deg);
    }

    .card-title {
        font-weight: bold;
        font-size: 0.85rem;
        color: #444;
        margin-bottom: 6px;
        text-transform: uppercase;
    }

    .card::after {
        content: "";
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: -100%;
        background: linear-gradient(120deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.2));
        transform: skewX(-25deg);
        transition: left 0.5s ease;
    }

    .card:hover::after {
        left: 200%;
    }

    .counter {
        display: inline-block;
        font-size: 2rem;
        font-weight: bold;
        background: linear-gradient(90deg, #ff7e5f, #feb47b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        color: transparent;
        animation: pop 0.6s ease forwards;
        margin-top: 5px;
    }


    @keyframes pop {
        0% {
            transform: scale(0.5);
            opacity: 0;
        }

        60% {
            transform: scale(1.2);
            opacity: 1;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, #1e3c72, #2a5298);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .btn-warning:hover {
        background: linear-gradient(45deg, #f7971e, #ffd200);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .btn-secondary:hover {
        background: #6c757d;
        color: #fff;
    }

    .row.g-4 {
        transition: all 0.5s ease;
    }
</style>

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

            <?php foreach ($carFiles as $file):
                $carName = pathinfo($file, PATHINFO_FILENAME);
                $fileName = basename($file);
                if (stripos($fileName, 'LOGO') !== false) continue;
                $relativePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $file);
                $modalId = "carModal" . md5($file);
                $editModalId = "editModal" . md5($fileName);
            ?>
                <div class="modal fade" id="<?= $modalId ?>" tabindex="-1">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content p-4">
                            <div class="modal-header">
                                <h5 class="modal-title"><?= $carName ?> - Detajet e Makinës</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body row">
                                <div class="col-md-6">
                                    <img src="<?= $relativePath ?>" class="img-fluid mb-2 rounded shadow-sm">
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

                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                    <div class="modal fade" id="<?= $editModalId ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content p-4">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edito Makinen: <?= $carName ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="/new_project/helper/edit_car.php">
                                    <div class="modal-body">
                                        <input type="hidden" name="old_name" value="<?= $fileName ?>">
                                        <div class="mb-3">
                                            <label>Emri i ri i makinës</label>
                                            <input type="text" name="new_name" class="form-control" value="<?= $carName ?>" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success">Ruaj Ndryshimet</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Mbyll</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <div class="row">
                <?php foreach ($carFiles as $file):
                    $relativePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $file);
                    $carName = pathinfo($file, PATHINFO_FILENAME);
                    $fileName = basename($file);
                    if (stripos($fileName, 'LOGO') !== false) continue;
                    $modalId = "carModal" . md5($file);
                    $editModalId = "editModal" . md5($fileName);
                ?>
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?= $relativePath ?>" class="card-img-top" style="height:180px; object-fit:cover;">
                            <div class="card-body text-center">
                                <h6 class="fw-semibold"><?= $carName ?></h6>
                                <div class="d-flex justify-content-between mt-2">
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#<?= $modalId ?>">Shiko</button>
                                    <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                                        <button class="btn btn-warning btn-sm edit-btn" data-old="<?= $fileName ?>">Edit</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="row g-4 mb-4 text-center">
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="card-title">Totali Makina</div>
                            <h2 class="counter" data-target="<?= count($carFiles) ?>">0</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="card-title">Shitjet Mujore</div>
                            <h2 class="counter" data-target="75">0</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="card-title">Makina të Reja</div>
                            <h2 class="counter" data-target="20">0</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="card-title">Makina të Përdorura</div>
                            <h2 class="counter" data-target="<?= count($carFiles) - 20 ?>">0</h2>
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

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                borderRadius: 8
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

    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');
        let count = 0;
        const step = target / 200;
        const updateCounter = () => {
            if (count < target) {
                count += step;
                counter.innerText = Math.ceil(count);
                requestAnimationFrame(updateCounter);
            } else counter.innerText = target;
        }
        updateCounter();
    });

    const cards = document.querySelectorAll('.card');
    window.addEventListener('load', () => {
        cards.forEach((card, index) => {
            setTimeout(() => card.classList.add('show'), index * 150);
        });
    });

    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".edit-btn").forEach(btn => {
            btn.addEventListener("click", () => {
                const oldName = btn.getAttribute("data-old");
                Swal.fire({
                    title: "Ndrysho emrin e makinës",
                    input: "text",
                    inputLabel: "Emri i ri",
                    inputValue: oldName.replace(/\.[^/.]+$/, ""),
                    showCancelButton: true,
                    confirmButtonText: "Ruaj",
                    cancelButtonText: "Anulo",
                    preConfirm: (newName) => {
                        if (!newName) Swal.showValidationMessage("Emri nuk mund të jetë bosh");
                        return fetch("/new_project/helper/renameCar.php", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/x-www-form-urlencoded"
                                },
                                body: "old_name=" + encodeURIComponent(oldName) + "&new_name=" + encodeURIComponent(newName)
                            }).then(res => res.json())
                            .catch(() => Swal.showValidationMessage("Gabim gjatë komunikimit me serverin"));
                    }
                }).then(result => {
                    if (result.isConfirmed) {
                        if (result.value.success) Swal.fire("Sukses!", "Emri u ndryshua.", "success").then(() => location.reload());
                        else Swal.fire("Gabim!", result.value.message, "error");
                    }
                });
            });
        });
    });
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/footer.php'; ?>