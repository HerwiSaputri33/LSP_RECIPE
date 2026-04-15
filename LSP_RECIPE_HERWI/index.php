<?php
    // Membaca data JSON
    function readData() {
        // Menentukan nama file JSON
        $file = "recipe.json";

        // Mengecek apakah file recipe.json sudah ada atau belum
        if (!file_exists($file)) {
            // Jika file belum ada Maka aka di buat file baru
            // Diisi dengan array kosong ([]) dalam format JSON
            file_put_contents($file, json_encode([]));
        }
        
        // Membaca isi file recipe.json 
        $data = file_get_contents($file);

        // Mengubah (decode) JSON menjadi array PHP
        // decode adalah JSON ke ARRAY 
        // true = hasilnya array (bukan object)
        return json_decode($data, true);
    }

    // Menyimpan data
    function saveData($data) {
        // Menyimpan data array ke dalam file recipe.json
        file_put_contents(
            "recipe.json", // Nama file tujuan

            // Mengubah array PHP menjadi format JSON
            // JSON_PRETTY_PRINT supaya rapi
            // encode adalah ARRAY ke JSON
            // JSON_UNESCAPED_SLASHES = agar tanda "/" tidak jadi "\"
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    // Memanggil fungsi readData untuk mengambil semua data
    $data = readData();

    // Menyimpan pesan error dalam array
    $errors = [];

    // Tambah data
    if (isset($_POST['tambah'])) {

        // Mengambil data dari form
        $nama       = $_POST["nama"];
        $foto       = $_POST["foto"];
        $kategori   = $_POST["kategori"];
        $deskripsi  = $_POST["deskripsi"];

        // Validasi: nama tidak boleh kosong
        if ($nama == "") {
            $errors[] = "Nama perangkat wajib diisi.";
        }

        // Validasi: foto tidak boleh kosong
        if ($foto == "") {
            $errors[] = "Link gambar wajib diisi.";
        }

        // Jika tidak ada error
        if (empty($errors)) {

            // Menambahkan data baru ke array
            $data[] = [
                "id"        => time(), // ID unik berdasarkan waktu saat ini
                "nama"      => $nama,
                "foto"      => $foto,
                "kategori"  => $kategori,
                "deskripsi" => $deskripsi
            ];

            // Simpan data ke file JSON
            saveData($data);

            // Redirect ke halaman utama setelah simpan
            header("Location: index.php");

            // Menghentikan eksekusi script
            exit();
        }
    }

    // Hapus data
    if (isset($_GET["hapus"])) {

        // Menyaring data (menghapus item dengan id tertentu)
        $data = array_filter($data, function ($item) {
            // Mengambil data yang ID-nya tidak sama dengan ID yang ingin dihapus
            return $item["id"] != $_GET["hapus"];
        });

        // Menyusun ulang index array dan simpan kembali
        saveData(array_values($data));

        // Redirect ke index.php habis menghapus
        header("Location: index.php");

        exit;
    }

    // Membaca ulang data terbaru
    $data = readData();
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Recipe Gallery</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body>
        <div class="container py-5">

            <!-- Judul utama -->
            <h1 class="mb-4 text-center">Mini Recipe Gallery</h1>

            <div class="card mb-4">
                <div class="card-body">

                    <!-- Menampilkan error jika ada -->
                    <?php if (!empty($errors)) : ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error) : ?>
                                    <li><?= $error ?></li> <!-- Tampilkan error -->
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Form input -->
                    <form method="post">

                        <!-- Input nama resep -->
                        <div class="mb-3">
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                placeholder="Nama Resep"
                                value="<?= $editData['nama'] ?? '' ?>" 
                            >
                        </div>

                        <!-- Input link gambar -->
                        <div class="mb-3">
                            <input
                                type="text"
                                name="foto"
                                class="form-control"
                                placeholder="Link gambar .jpg"
                                value="<?= $editData['foto'] ?? '' ?>"
                            >
                        </div>

                        <!-- Dropdown kategori -->
                        <div class="mb-3">
                            <select name="kategori" class="form-select">
                                <option value="">--Pilih Kategori--</option>
                                <option value="makanan_berat">Makanan Berat</option>
                                <option value="snack">Snack</option>
                                <option value="minuman">Minuman</option>
                            </select>
                        </div>

                        <!-- Input deskripsi -->
                        <div class="mb-3">
                            <textarea
                                name="deskripsi"
                                class="form-control"
                                placeholder="Isi Deskripsi Singkat Resep"
                            ></textarea>
                        </div>

                        <!-- Tombol submit -->
                        <div class="mb-3">
                            <button type="submit" name="tambah" class="btn btn-md btn-success mt-3 w-100">
                                Simpan
                            </button>
                        </div>

                        <!-- Tombol filter -->
                        <div class="mb-4">
                            <button type="button" class="btn btn-primary filter-btn" data-filter="semua">Semua</button>
                            <button type="button" class="btn btn-primary filter-btn" data-filter="makanan_berat">Makanan Berat</button>
                            <button type="button" class="btn btn-primary filter-btn" data-filter="snack">Snack</button>
                            <button type="button" class="btn btn-primary filter-btn" data-filter="minuman">Minuman</button>
                        </div>

                    </form>

                </div>
            </div>

            <!-- Menampilkan data -->
            <div class="row">
                <?php foreach ($data as $item) : ?>
                    <!-- Card item -->
                    <div class="col-md-4 card-item" data-kategori="<?= $item['kategori'] ?>">
                        <div class="card h-100 shadow-md">
                            
                            <!-- Menampilkan gambar -->
                            <img
                                src="<?= $item["foto"] ?>"
                                style="height: 200px; object-fit: cover;"
                            />

                            <!-- Isi card -->
                            <div class="card-body text-center">
                                <h5 class="card-title"><?= $item["nama"] ?></h5>
                                <p class="mb-1"><?= $item["kategori"] ?></p>
                                <p class="mb-1"><?= $item["deskripsi"] ?? '' ?></p>

                                <!-- Tombol hapus -->
                                <a
                                    href="?hapus=<?= $item['id'] ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus')"
                                >
                                    Hapus
                                </a>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>

    <script>
        // Ambil semua tombol filter
        const buttons = document.querySelectorAll('.filter-btn');

        // Ambil semua card item
        const items = document.querySelectorAll('.card-item');

        // Loop setiap tombol
        buttons.forEach(btn => {
            btn.addEventListener('click', () => {

                // Ambil kategori filter dari tombol
                const filter = btn.getAttribute('data-filter');

                // Loop setiap item
                items.forEach(item => {

                    // Ambil kategori item
                    const kategori = item.getAttribute('data-kategori');
                
                    // Jika filter = semua atau cocok
                    if (filter === 'semua' || kategori === filter) {
                        item.style.display = 'block'; // tampilkan
                    } else {
                        item.style.display = 'none'; // sembunyikan
                    }
                });
            });
        });
    </script>
    </body>
</html>