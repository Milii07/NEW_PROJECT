<?php
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/helper/category.php';
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/header.php';
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Categories</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Categories</a></li>
                                <li class="breadcrumb-item active">Categories</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card p-3 shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5>Menaxhimi i Kategorive</h5>
                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                                <i class="ri-add-fill"></i> Shto Kategori të Re
                            </button>
                        </div>

                        <?php if (isset($_SESSION['message'])) : ?>
                            <div class="alert alert-success"><?= $_SESSION['message'];
                                                                unset($_SESSION['message']); ?></div>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['error'])) : ?>
                            <div class="alert alert-danger"><?= $_SESSION['error'];
                                                            unset($_SESSION['error']); ?></div>
                        <?php endif; ?>

                        <div class="table-responsive shadow rounded">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Emri</th>
                                        <th>Created At</th>
                                        <th>Veprime</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()) : ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= $row['created_at'] ?></td>
                                            <td class="d-flex">
                                                <button type="button" class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">
                                                    <i class="ri-edit-2-fill"></i>
                                                </button>
                                                <a href="category.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm delete-btn">
                                                    <i class="ri-delete-bin-6-line"></i>
                                                </a>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content p-4">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Kategori</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST" action="category.php">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($row['name']) ?>" required>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" name="update" class="btn btn-primary">Ruaj</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content p-4">
            <div class="modal-header">
                <h5 class="modal-title">Shto Kategori të Re</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/new_project/helper/category.php">
                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="Emri i kategorisë" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="create" class="btn btn-success">Shto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-btn')) {
            e.preventDefault();
            let deleteUrl = e.target.closest('.delete-btn').href;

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
        }
    });
</script>
<?php
include $_SERVER['DOCUMENT_ROOT'] . '/new_project/views/layout/footer.php';
?>