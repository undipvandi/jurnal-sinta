<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Jurnal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 mb-5">
        <h2 class="mb-4">Tambah Data Jurnal Baru</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="process.php?action=add" method="POST">
                    <div class="mb-3">
                        <label for="nama_jurnal" class="form-label">Nama Jurnal</label>
                        <input type="text" class="form-control" id="nama_jurnal" name="nama_jurnal" required>
                    </div>

                    <div class="mb-3">
                        <label for="kampus" class="form-label">Kampus</label>
                        <input type="text" class="form-control" id="kampus" name="kampus" required>
                    </div>

                    <div class="mb-3">
                        <label for="subject_area" class="form-label">Subject Area</label>
                        <input type="text" class="form-control" id="subject_area" name="subject_area" required>
                    </div>

                    <div class="mb-3">
                        <label for="akreditasi_sinta" class="form-label">Akreditasi Sinta</label>
                        <input type="text" class="form-control" id="akreditasi_sinta" name="akreditasi_sinta" placeholder="Contoh: Sinta 2" required>
                    </div>

                    <div class="mb-3">
                        <label for="masa_berlaku" class="form-label">Masa Berlaku Sertifikat</label>
                        <input type="text" class="form-control" id="masa_berlaku" name="masa_berlaku" required>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_publikasi" class="form-label">Tanggal Publikasi</label>
                        <input type="text" class="form-control" id="tanggal_publikasi" name="tanggal_publikasi" required>
                    </div>

                    <div class="mb-3">
                        <label for="situs_web" class="form-label">Situs Web</label>
                        <input type="url" class="form-control" id="situs_web" name="situs_web" required>
                    </div>

                    <div class="mb-3">
                        <label for="biaya" class="form-label">Biaya</label>
                        <input type="text" class="form-control" id="biaya" name="biaya" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Ada FastTrack?</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="fast_track" id="fast_track_ya" value="Ya" required>
                            <label class="form-check-label" for="fast_track_ya">Ya</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="fast_track" id="fast_track_tidak" value="Tidak" required>
                            <label class="form-check-label" for="fast_track_tidak">Tidak</label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>