<?php
include "config.php";

$currentPage = basename($_SERVER['PHP_SELF']);
$success = false;

// ambil id dari url, kalau di url ad id, simpan di var $id, kalau ga ada, isi null
$id = $_GET['id'] ?? null;

// ambil data id
if($id){
    $query = mysqli_query($koneksi, "SELECT * FROM tbl_zakat WHERE id_zakat = $id");
    // mysqli_fetch_assoc = ngambil satu baris dari query, terus di simpan di var siswa
    $zakat = mysqli_fetch_assoc($query);
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nama_penzakatVar = $_POST['nama_penzakat'] ?? 0;
    $jenis_zakatVar = $_POST['jenis_zakat'] ?? 0;
    $jumlah_uangVar = $_POST['jumlah_uang'] ?? 0;
    $jumlah_berasVar = $_POST['jumlah_beras'] ?? 0;
    $keteranganVar = $_POST['keterangan'] ?? 0;
    $tanggalVar = $_POST['tanggal'] ?? 0;

    mysqli_query($koneksi, "UPDATE tbl_zakat SET nama_penzakat='$nama_penzakatVar', jenis_zakat='$jenis_zakatVar', jumlah_uang='$jumlah_uangVar', jumlah_beras='$jumlah_berasVar', keterangan='$keteranganVar', tanggal='$tanggalVar' WHERE id_zakat=$id");
    
    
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
    <title>Edit Data Zakat</title>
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
                                    <h3 class="text-center font-weight-light my-4">Edit data</h3>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="">
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputNama" type="text" placeholder="Nama Penzakat" name="nama_penzakat" required value="<?php echo $zakat['nama_penzakat']; ?>" />
                                            <label for="inputNama">Nama Penzakat</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select name="jenis_zakat" class="form-control" required value="<?php echo $zakat['jenis_zakat']; ?>" > 
                                                <option value="">Pilih Jenis Zakat</option>
                                                <option <?php echo ($zakat['jenis_zakat'] == 'Zakat Mal') ? 'selected' : ''; ?>>Zakat Mal</option>
                                                <option <?php echo ($zakat['jenis_zakat'] == 'Zakat Fitrah') ? 'selected' : ''; ?>>Zakat Fitrah</option>
                                            </select>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputJumlahUang" type="text" placeholder="jumlah uang" name="jumlah_uang" value="<?php echo $zakat['jumlah_uang']; ?>" />
                                            <label for="inputJumlahUang">Jumlah Uang</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputJumlahBeras" type="text" placeholder="jumlah beras" name="jumlah_beras" value="<?php echo $zakat['jumlah_beras']; ?>" />
                                            <label for="inputJumlahBeras">Jumlah Beras</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <select name="metode" class="form-control" required value="<?php echo $zakat['metode']; ?>" >
                                                <option value="">Pilih Metode</option>
                                                <option <?php echo ($zakat['metode'] == 'Cash') ? 'selected' : ''; ?>>Cash</option>
                                                <option <?php echo ($zakat['metode'] == 'Transfer') ? 'selected' : ''; ?>>Transfer</option>
                                            </select>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputKeterangan" type="text" placeholder="Keterangan" name="keterangan" value="<?php echo $zakat['keterangan']; ?>" />
                                            <label for="inputKeterangan">Keterangan</label>
                                        </div>
                                        <div class="form-floating mb-3">
                                            <input class="form-control" id="inputTanggal" type="date" name="tanggal" value="<?php echo $zakat['tanggal']; ?>" />
                                            <label for="inputTanggal">Tanggal</label>
                                        </div>
                                        

                                        <button type="submit" class="btn btn-primary" >Edit</button>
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
<?php if ($success) { ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'Data berhasil ditambahkan',
            icon: 'success',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = 'admin.php';
        });
    </script>
<?php } ?>

</html>
