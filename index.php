<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Jurnal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Daftar Jurnal</h2>

        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == 'tambah') {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil ditambahkan!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            } elseif ($_GET['pesan'] == 'edit') {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil diperbarui!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            } elseif ($_GET['pesan'] == 'hapus') {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil dihapus!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            } elseif ($_GET['pesan'] == 'error') {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">Terjadi kesalahan!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            }
        }
        ?>

        <div class="row mb-3 align-items-center">
            <div class="col-md-2 mb-2 mb-md-0">
                <a href="create.php" class="btn btn-primary w-100">Tambah Data</a>
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari bebas (Nama, Kampus, dsb)...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <select id="filterSinta" class="form-select">
                    <option value="">Semua Akreditasi Sinta</option>
                    <?php
                    $file = 'data.json';
                    $data = [];
                    if (file_exists($file)) {
                        $json = file_get_contents($file);
                        $data = json_decode($json, true);
                    }
                    $sinta_list = [];
                    if (!empty($data)) {
                        foreach ($data as $row) {
                            if (!empty($row['akreditasi_sinta']) && !in_array($row['akreditasi_sinta'], $sinta_list)) {
                                $sinta_list[] = $row['akreditasi_sinta'];
                            }
                        }
                        sort($sinta_list);
                        foreach ($sinta_list as $sinta) {
                            echo '<option value="' . htmlspecialchars($sinta) . '">' . htmlspecialchars($sinta) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3">
                <select id="filterFastTrack" class="form-select">
                    <option value="">FastTrack? (Semua)</option>
                    <option value="Ya">Ya</option>
                    <option value="Tidak">Tidak</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle" id="jurnalTable">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Jurnal</th>
                        <th>Kampus</th>
                        <th>Subject Area</th>
                        <th>Akreditasi Sinta</th>
                        <th>Masa Berlaku Sertifikat</th>
                        <th>Tanggal Publikasi</th>
                        <th>Situs Web</th>
                        <th>Biaya</th>
                        <th>FastTrack?</th>
                        <th style="min-width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $file = 'data.json';
                    $data = [];
                    if (file_exists($file)) {
                        $json = file_get_contents($file);
                        $data = json_decode($json, true);
                    }

                    if (!empty($data)) {
                        $no = 1;
                        foreach ($data as $row) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama_jurnal'] ?? '') . "</td>";
                            echo "<td>" . htmlspecialchars($row['kampus'] ?? '') . "</td>";
                            echo "<td>" . htmlspecialchars($row['subject_area'] ?? '') . "</td>";
                            echo "<td>" . htmlspecialchars($row['akreditasi_sinta'] ?? '') . "</td>";
                            echo "<td>" . htmlspecialchars($row['masa_berlaku'] ?? '') . "</td>";
                            echo "<td>" . htmlspecialchars($row['tanggal_publikasi'] ?? '') . "</td>";
                            echo "<td><a href='" . htmlspecialchars($row['situs_web'] ?? '#') . "' target='_blank'>" . htmlspecialchars($row['situs_web'] ?? '') . "</a></td>";
                            echo "<td>" . htmlspecialchars($row['biaya'] ?? '') . "</td>";
                            echo "<td>" . htmlspecialchars($row['fast_track'] ?? '') . "</td>";
                            echo "<td>
                                    <a href='edit.php?id=" . htmlspecialchars($row['id'] ?? '') . "' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='process.php?action=delete&id=" . htmlspecialchars($row['id'] ?? '') . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Hapus</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='11' class='text-center'>Belum ada data jurnal.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.getElementById("searchInput");
            const filterSinta = document.getElementById("filterSinta");
            const filterFastTrack = document.getElementById("filterFastTrack");
            const table = document.getElementById("jurnalTable");
            const tbody = table.querySelector("tbody");
            const rows = tbody.querySelectorAll("tr");

            function filterTable() {
                const searchTerm = searchInput.value.toLowerCase();
                const sintaTerm = filterSinta.value.toLowerCase();
                const fastTrackTerm = filterFastTrack.value.toLowerCase();

                let visibleCount = 0;

                rows.forEach(row => {
                    // Cek jika ini adalah row pesan kosong "Belum ada data..."
                    if (row.cells.length === 1) return;

                    const rowText = row.innerText.toLowerCase();
                    const sintaCellText = row.cells[4].innerText.toLowerCase();
                    const fastTrackCellText = row.cells[9].innerText.toLowerCase();

                    const matchesSearch = rowText.includes(searchTerm);
                    const matchesSinta = sintaTerm === "" || sintaCellText === sintaTerm;
                    const matchesFastTrack = fastTrackTerm === "" || fastTrackCellText === fastTrackTerm;

                    if (matchesSearch && matchesSinta && matchesFastTrack) {
                        row.style.display = "";
                        visibleCount++;
                    } else {
                        row.style.display = "none";
                    }
                });

                // Opsional: menampilkan pesan jika hasil pencarian tidak ditemukan
                let emptyRow = document.getElementById("emptyResultRow");
                if (visibleCount === 0 && rows.length > 0 && rows[0].cells.length > 1) {
                    if (!emptyRow) {
                        emptyRow = document.createElement("tr");
                        emptyRow.id = "emptyResultRow";
                        emptyRow.innerHTML = `<td colspan="11" class="text-center">Data tidak ditemukan.</td>`;
                        tbody.appendChild(emptyRow);
                    }
                } else if (emptyRow) {
                    emptyRow.remove();
                }
            }

            searchInput.addEventListener("keyup", filterTable);
            filterSinta.addEventListener("change", filterTable);
            filterFastTrack.addEventListener("change", filterTable);
        });
    </script>
</body>
</html>