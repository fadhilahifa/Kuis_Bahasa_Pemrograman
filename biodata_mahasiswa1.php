<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <title>Kuis Pemrograman Web</title>
</head>

<body>

    <!-- form data mahasiswa start -->

    <section class="form-biodata">
        <h2>Form Input Data Mahasiswa</h2>
        <div class="row">
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" class="group-pertanyaan">
                <div class="pertanyaan">
                    <p>Nama Lengkap : </p>
                    <input type="text" placeholder="Nama Lengkap" name="nama" class="input-nama" />
                </div>
                <div class="pertanyaan">
                    <p>NIM : </p>
                    <input type="text" placeholder="NIM" name="nim" class="input-nim" />
                </div>
                <div class="pertanyaan">
                    <p>Program Studi : </p>
                    <select name="prodi" class="input-prodi">
                        <option value="Informatika" class="input-prodi">Informatika</option>
                        <option value="Sistem-Informasi" class="input-prodi">Sistem Informasi</option>
                        <option value="Teknik-Elektro" class="input-prodi">Teknik Elektro</option>
                    </select><br>
                </div>
                <div class="pertanyaan">
                    <p>Jenis Kelamin : </p>
                    <input type="radio" name="jeniskel" value="Laki-laki" class="input-jeniskel">
                    <label for="laki-laki"> Laki-laki</label><br>
                    <input type="radio" name="jeniskel" value="Perempuan" class="input-jeniskel">
                    <label for="perempuan"> Perempuan</label><br>
                </div>
                <div class="pertanyaan">
                    <p>Hobi : </p>
                    <input type="checkbox" name="hobi[]" value="Olahraga" class="input-hobi">
                    <label for="olahraga">Olahraga</label><br>
                    <input type="checkbox" name="hobi[]" value="Membaca" class="input-hobi">
                    <label for="Membaca">Membaca</label><br>
                    <input type="checkbox" name="hobi[]" value="Menulis" class="input-hobi">
                    <label for="Menulis">Menulis</label><br>
                </div>
                <div class="pertanyaan">
                    <p>Alamat</p>
                    <textarea name="alamat" rows="4" cols="40" class="input-alamat"></textarea><br>
                </div>
                <input type="submit" value="Simpan Data" class="btn-submit-biodata">
            </form>
        </div>
    </section>

    <!-- form data mahasiswa end -->


    <!-- table data mahasiswa start -->
     
    <?php
    if (!empty($_POST['nama'])) {
        echo "<section class='datamahasiswa'>";
        echo "<div class='row'>";
        echo "<h2>Data Mahasiswa</h2>";
        echo "<div class='tblmahasiswa'>";
        echo "<table>";
        echo "<tr>";
        echo "<th>Nama</th>";
        echo "<th>NIM</th>";
        echo "<th>Program Studi</th>";
        echo "<th>Jenis Kelamin</th>";
        echo "<th>Hobi</th>";
        echo "<th>Alamat</th>";
        echo "</tr>";
        echo "<tr>";
        echo "<td>" . $_POST['nama'] . "</td>";
        echo "<td>" . $_POST['nim'] . "</td>";
        echo "<td>" . $_POST['prodi'] . "</td>";
        echo "<td>" . $_POST['jeniskel'] . "</td>";
        echo "<td>" . implode(", ", $_POST['hobi']) . "</td>";
        echo "<td>" . $_POST['alamat'] . "</td>";
        echo "</tr>";
        echo "</table>";
        echo "</div>";
        echo "</div>";
        echo "</section>";
    }
    ?>
    <!-- table data mahasiswa end -->

    <!-- search start -->
    <section class="search">
        <div class="row">
            <h2>Pencarian Data</h2>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" class="group-pencarian">
                <div class="pencarian">
                    <p>Masukan kata kunci : </p>
                    <input type="text" placeholder="Masukan data yang akan dicari" name="keyword" class="input-cari">
                </div>
                <input type="submit" value="Cari Data" class="btn-submit-cari">
            </form>
            <?php
            if (!empty($_GET['keyword'])) {

                echo "<h2>Anda mencari data dengan kata kunci: " . $_GET['keyword'] . "</h2>";
            }
            ?>
        </div>
    </section>
    <!-- search end -->

</body>

</html>