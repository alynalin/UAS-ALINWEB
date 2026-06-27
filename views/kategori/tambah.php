<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header">
            <h3>Tambah Kategori</h3>
        </div>

        <div class="card-body">

            <form action="../../controllers/kategoricontroller.php" method="POST">

                <div class="mb-3">

                    <label>Nama Kategori</label>

                    <input
                        type="text"
                        name="nama_kategori"
                        class="form-control"
                        required>

                </div>

                <button
                    type="submit"
                    name="tambah"
                    class="btn btn-success">

                    Simpan

                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>