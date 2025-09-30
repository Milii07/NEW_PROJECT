<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/helper/reservations.php';
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/header.php';
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title & Breadcrumb -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Menaxhimi i Rezervimeve</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="#">Rezervimet</a></li>
                                <li class="breadcrumb-item active">Lista e Rezervimeve</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card me tabelën -->
            <div class="card p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>Lista e Rezervimeve</h5>
                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addReservationModal">
                        <i class="ri-add-fill"></i> Shto Rezervim
                    </button>
                </div>

                <?php if (isset($_SESSION['message'])) : ?>
                    <div class="alert alert-info"><?= $_SESSION['message'];
                                                    unset($_SESSION['message']); ?></div>
                <?php endif; ?>

                <div class="table-responsive shadow rounded">
                    <table class="table table-sm table-bordered table-hover align-middle text-center fs-6">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Klienti</th>
                                <th>Makina</th>
                                <th>Brand</th>
                                <th>Kategoria</th>
                                <th>Data Fillimit</th>
                                <th>Ora</th>
                                <th>Data Mbarimit</th>
                                <th>Totali</th>
                                <th>Status</th>
                                <th>Veprime</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $r) : ?>
                                <tr>
                                    <td><?= $r['id'] ?></td>
                                    <td><?= htmlspecialchars($r['client_name']) ?></td>
                                    <td><?= htmlspecialchars($r['model'] . ' (' . $r['vin'] . ')') ?></td>
                                    <td><?= htmlspecialchars($r['brand_name']) ?></td>
                                    <td><?= htmlspecialchars($r['category_name']) ?></td>
                                    <td><?= $r['start_date'] ?></td>
                                    <td><?= $r['time'] ?></td>
                                    <td><?= $r['end_date'] ?></td>
                                    <td>$<?= number_format($r['total_price'], 2) ?></td>
                                    <td><?= ucfirst($r['status']) ?></td>
                                    <td>
                                        <a href="/new_project/helper/reservations.php?delete=<?= $r['id'] ?>" class="btn btn-sm btn-danger delete-btn">
                                            <i class="ri-delete-bin-6-line"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- Modal: Add Reservation -->
            <div class="modal fade" id="addReservationModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content p-4">
                        <div class="modal-header">
                            <h5 class="modal-title">Shto Rezervim</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="/new_project/helper/reservations.php" id="reservationForm">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Klienti</label>
                                    <select name="client_id" class="form-select" required>
                                        <option value="">Zgjidh klientin</option>
                                        <?php foreach ($clients as $cl) : ?>
                                            <option value="<?= $cl['id'] ?>"><?= htmlspecialchars($cl['full_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Makina</label>
                                    <select name="car_id" class="form-select" required>
                                        <option value="">Zgjidh makinen</option>
                                        <?php foreach ($cars as $car) : ?>
                                            <option value="<?= $car['id'] ?>"><?= htmlspecialchars($car['model'] . ' - ' . $car['vin'] . ' | $' . $car['price_per_day'] . '/day') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Data Fillimit</label>
                                    <input type="date" name="start_date" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Ora Fillimit</label>
                                    <input type="time" name="time" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Data Mbarimit</label>
                                    <input type="date" name="end_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmModal">
                                    Krijo Rezervim
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal: Confirm Reservation -->
            <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmo Rezervimin</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Jeni të sigurt që doni të krijoni këtë rezervim?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Jo</button>
                            <button type="submit" form="reservationForm" name="create" class="btn btn-success">Po, krijoje</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- SweetAlert for Delete -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            let deleteUrl = this.href;
            Swal.fire({
                title: 'Jeni i sigurt?',
                text: "Kjo nuk mund të anulohet!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Po, fshi!',
                cancelButtonText: 'Anulo'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/footer.php'; ?>