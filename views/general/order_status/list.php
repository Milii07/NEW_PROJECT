<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/helper/order_status.php';
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/header.php';
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title & Breadcrumb -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Gjendja e Makina</h4>-
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="#">Makina</a></li>
                                <li class="breadcrumb-item active">Gjendja</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Lista e Makina -->
            <div class="row g-3">
                <?php foreach ($cars as $car) :
                    $status_info = getCarStatus($car['id'], $reservations_by_car);
                    $images = getCarImages($car['images']);
                    $main_image = !empty($images) ? $images[0] : 'default-car.png';
                ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm">
                            <img src="/new_project/uploads/cars/<?= htmlspecialchars($main_image) ?>" class="card-img-top" style="height:180px; object-fit:cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($car['model']) ?></h5>
                                <p class="mb-1"><strong>Brand:</strong> <?= htmlspecialchars($car['brand_name']) ?></p>
                                <p class="mb-1"><strong>Kategori:</strong> <?= htmlspecialchars($car['category_name']) ?></p>
                                <p class="mb-1"><strong>Çmim / ditë:</strong> $<?= number_format($car['price_per_day'], 2) ?></p>
                                <p class="mb-3"><strong>Gjendja:</strong>
                                    <?php if ($status_info['status'] == 'E zënë') : ?>
                                        <span class="badge bg-danger">E zënë</span>
                                    <?php else : ?>
                                        <span class="badge bg-success">E lirë</span>
                                    <?php endif; ?>
                                </p>
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewCarModal<?= $car['id'] ?>">Shiko Detajet</button>
                                    <?php if ($status_info['status'] == 'E lirë') : ?>
                                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#reserveCarModal<?= $car['id'] ?>">Rezervo</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- View Car Modal -->
                    <div class="modal fade" id="viewCarModal<?= $car['id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-xl modal-dialog-top">
                            <div class="modal-content p-4">
                                <div class="modal-header">
                                    <h5 class="modal-title"><?= htmlspecialchars($car['model']) ?> - Detajet e Makinës</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body row">
                                    <div class="col-md-6">
                                        <?php foreach ($images as $img) : ?>
                                            <img src="/new_project/uploads/cars/<?= htmlspecialchars($img) ?>" class="img-fluid mb-2 rounded">
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Brand:</strong> <?= htmlspecialchars($car['brand_name']) ?></p>
                                        <p><strong>Kategori:</strong> <?= htmlspecialchars($car['category_name']) ?></p>
                                        <p><strong>VIN:</strong> <?= htmlspecialchars($car['vin']) ?></p>
                                        <p><strong>Çmim / ditë:</strong> $<?= number_format($car['price_per_day'], 2) ?></p>
                                        <p><strong>Gjendja:</strong> <?= $status_info['status'] ?></p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Mbyll</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reserve Car Modal -->
                    <?php if ($status_info['status'] == 'E lirë') : ?>
                        <div class="modal fade" id="reserveCarModal<?= $car['id'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-top"> <!-- Modal më lart -->
                                <div class="modal-content p-4">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Rezervo <?= htmlspecialchars($car['model']) ?></h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="/new_project/helper/reservations.php">
                                        <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Emri i Klientit</label>
                                                <input type="text" name="client_name" class="form-control" required>
                                            </div>
                                            <div class="row">
                                                <div class="col mb-3">
                                                    <label>Data e fillimit</label>
                                                    <input type="date" name="start_date" class="form-control" required>
                                                </div>
                                                <div class="col mb-3">
                                                    <label>Ora e fillimit</label>
                                                    <input type="time" name="start_time" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col mb-3">
                                                    <label>Data e mbarimit</label>
                                                    <input type="date" name="end_date" class="form-control" required>
                                                </div>
                                                <div class="col mb-3">
                                                    <label>Ora e mbarimit</label>
                                                    <input type="time" name="end_time" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="reserve" class="btn btn-success">Rezervo Makinen</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>


                <?php endforeach; ?>
            </div>

        </div>
    </div>
</div>

<style>
    .modal-dialog {
        position: fixed;
        top: 50px;
        left: 50%;
        transform: translateX(-50%, -50%);
        margin: 0;
        width: 100%;
        max-width: 600px;
        z-index: 1055;
        transition: all 0.3s ease-in-out;
    }

    .modal-content {
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        background-color: #fff;
        color: #000;
        border: none;
        overflow: hidden;
    }

    .modal-header,
    .modal-footer {
        border: none;
        background-color: #fff;
        color: #000;
    }

    .modal-footer .btn {
        border-radius: 6px;
        transition: 0.2s ease-in-out;
    }

    .modal-footer .btn:hover {
        transform: translateY(-2px);
    }

    .modal-body {
        max-height: 60vh;
        overflow-y: auto;
        padding: 1rem 1.5rem;
    }

    @media (max-width: 768px) {
        .modal-dialog {
            max-width: 90%;
            top: 30px;
        }
    }

    body.dark-mode .modal-content {
        background-color: #fff !important;
        color: #000 !important;
    }

    .modal-header .btn-close {
        filter: invert(0);
        opacity: 1;
    }

    .modal-header .btn-close:hover {
        background-color: rgba(0, 0, 0, 0.05);
        border-radius: 50%;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/footer.php'; ?>