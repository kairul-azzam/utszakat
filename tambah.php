<?php
include 'config.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_penzakatVar = $_POST['nama_penzakat'] ?? 0;
    $jenis_zakatVar = $_POST['jenis_zakat'] ?? 0;
    $jumlah_uangVar = $_POST['jumlah_uang'] ?? 0;
    $jumlah_berasVar = $_POST['jumlah_beras'] ?? 0;
    $keteranganVar = $_POST['keterangan'] ?? 0;
    $tanggalVar = $_POST['tanggal'] ?? 0;

    $query = mysqli_query($koneksi, "INSERT INTO tbl_zakat (nama_penzakat, jenis_zakat, jumlah_uang, jumlah_beras, keterangan, tanggal) VALUES('$nama_penzakatVar','$jenis_zakatVar','$jumlah_uangVar','$jumlah_berasVar','$keteranganVar','$tanggalVar')");

if ($query) {
        $success = true;
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Login - SB Admin</title>
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center pb-4">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Tambah data</h3>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputNama" type="text" placeholder="Nama Penzakat" name="nama_penzakat" />
                                            <label for="inputNama">Nama Penzakat</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select name="jenis_zakat" class="form-control">
                                                <option value="">Pilih Jenis Zakat</option>
                                                <option>Zakat Mal</option>
                                                <option>Zakat Fitrah</option>
                                            </select>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputJumlahUang" type="text" placeholder="jumlah uang" name="jumlah_uang" value="0" />
                                            <label for="inputJumlahUang">Jumlah Uang</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputJumlahBeras" type="text" placeholder="jumlah beras" name="jumlah_beras" value="0" />
                                            <label for="inputJumlahBeras">Jumlah Beras</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select name="metode" class="form-control">
                                                <option value="">Pilih Metode</option>
                                                <option>Cash</option>
                                                <option>Transfer</option>
                                            </select>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputKeterangan" type="text" placeholder="Keterangan" name="keterangan" />
                                            <label for="inputKeterangan">Keterangan</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputTanggal" type="date" name="tanggal" />
                                            <label for="inputTanggal">Tanggal</label>
                                        </div>


                                        <button type="submit" class="btn btn-primary">Tambah</button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    
</body>
<?php if($success){ ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'Data berhasil ditambahkan',
            icon: 'success',
            showConfirmButton: false,
            timer: 500
        }).then(() => {
            window.location.href = 'admin.php';
        });
    </script>
<?php } ?>
</html>