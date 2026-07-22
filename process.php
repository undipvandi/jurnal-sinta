<?php
$file = 'data.json';

// Fungsi untuk membaca data
function readData($file) {
    if (!file_exists($file)) {
        return [];
    }
    $json = file_get_contents($file);
    return json_decode($json, true) ?: [];
}

// Fungsi untuk menyimpan data
function saveData($file, $data) {
    $json = json_encode($data, JSON_PRETTY_PRINT);
    file_put_contents($file, $json);
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $data = readData($file);

    if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $new_id = uniqid(); // Generate ID unik

        $new_data = [
            'id' => $new_id,
            'nama_jurnal' => $_POST['nama_jurnal'] ?? '',
            'kampus' => $_POST['kampus'] ?? '',
            'subject_area' => $_POST['subject_area'] ?? '',
            'akreditasi_sinta' => $_POST['akreditasi_sinta'] ?? '',
            'masa_berlaku' => $_POST['masa_berlaku'] ?? '',
            'tanggal_publikasi' => $_POST['tanggal_publikasi'] ?? '',
            'situs_web' => $_POST['situs_web'] ?? '',
            'biaya' => $_POST['biaya'] ?? '',
            'fast_track' => $_POST['fast_track'] ?? ''
        ];

        $data[] = $new_data;
        saveData($file, $data);

        header("Location: index.php?pesan=tambah");
        exit;

    } elseif ($action == 'edit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['id'])) {
            $id = $_POST['id'];

            foreach ($data as $key => $row) {
                if (isset($row['id']) && $row['id'] == $id) {
                    $data[$key] = [
                        'id' => $id,
                        'nama_jurnal' => $_POST['nama_jurnal'] ?? '',
                        'kampus' => $_POST['kampus'] ?? '',
                        'subject_area' => $_POST['subject_area'] ?? '',
                        'akreditasi_sinta' => $_POST['akreditasi_sinta'] ?? '',
                        'masa_berlaku' => $_POST['masa_berlaku'] ?? '',
                        'tanggal_publikasi' => $_POST['tanggal_publikasi'] ?? '',
                        'situs_web' => $_POST['situs_web'] ?? '',
                        'biaya' => $_POST['biaya'] ?? '',
                        'fast_track' => $_POST['fast_track'] ?? ''
                    ];
                    break;
                }
            }

            saveData($file, $data);
            header("Location: index.php?pesan=edit");
            exit;
        }

    } elseif ($action == 'delete' && isset($_GET['id'])) {
        $id = $_GET['id'];

        foreach ($data as $key => $row) {
            if (isset($row['id']) && $row['id'] == $id) {
                unset($data[$key]);
                break;
            }
        }

        // Re-index array
        $data = array_values($data);
        saveData($file, $data);

        header("Location: index.php?pesan=hapus");
        exit;
    }
}

header("Location: index.php?pesan=error");
exit;
?>