<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
<div class="container mt-5">
    <h2 class="text-center mb-4">Latihan Praktikum</h2>

<div class="mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#LatihanPraktikum1">
        Latihan Praktikum 1
    </button>
</div>

<div class="modal fade" id="LatihanPraktikum1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Latihan Praktikum 1</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <?php
$nilai = 70;
if ($nilai >= 60) {
    echo "Anda Lulus dengan Nilai $nilai";
}
?>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Understood</button>
            </div>
        </div>
    </div>
</div>

    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Praktikum2">
        Latihan Praktikum 2
        </button>
    </div>

    <div class="modal fade" id="Praktikum2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Latihan Praktikum 2</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$username = "Roman Picisan";
if ($username = "Roman Picisan") {
    echo "Anda Berhasil Login, Roman";
} else {
    echo "Username Anda Salah";
}
?>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Praktikum3">
        Latihan Praktikum 3
        </button>
    </div>

    <div class="modal fade" id="Praktikum3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Latihan Praktikum 3</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$nilai = 80;

if ($nilai >= 90) {
    echo "Nilai Memuaskan";
} elseif ($nilai >= 80) {
    echo "Nilai Bagus";
} elseif ($nilai >= 50) {
    echo "Nilai Kurang";
} else {
    echo "Nilai Sangat Kurang";
}
?>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Praktikum4">
        Latihan Praktikum 4
        </button>
    </div>

    <div class="modal fade" id="Praktikum4" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Latihan Praktikum 4</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$bln = date("M");

switch($bln) {
    case "Jan" : $namaBln = "Januari"; break;
    case "Feb" : $namaBln = "Februari"; break;
    case "Mar" : $namaBln = "Maret"; break;
    case "Apr" : $namaBln = "April"; break;
    case "May" : $namaBln = "Mei"; break;
    case "Jun" : $namaBln = "Juni"; break;
    case "Jul" : $namaBln = "Juli"; break;
    case "Aug" : $namaBln = "Agustus"; break;
    case "Sep" : $namaBln = "September"; break;
    case "Oct" : $namaBln = "Oktober"; break;
    case "Nov" : $namaBln = "November"; break;
    case "Dec" : $namaBln = "Desember"; break;
}

echo "Nama bulan sekarang adalah : ".$namaBln;
?>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Praktikum5">
       
        </button>
    </div>

    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Praktikum6">
       
        </button>
    </div>

    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Praktikum7">
    
        </button>
    </div>

    <h2 class="text-center mb-4">Tugas Praktikum</h2>

    <div class="mb-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#TugasPraktikum1">
            Tugas Praktikum 1
        </button>
    </div>

    <div class="modal fade" id="TugasPraktikum1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Tugas Praktikum 1</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <?php
$jumlahLembar = 158;
$hargaPerLembar = 0;
if ($jumlahLembar < 100) {
    $hargaPerLembar = 150;
} elseif ($jumlahLembar >= 100 && $jumlahLembar <= 200) {
    $hargaPerLembar = 100;
} else {
    $hargaPerLembar = 80;
}
$totalBiaya = $jumlahLembar * $hargaPerLembar;
echo "Jumlah fotocopy: " . $jumlahLembar . " lembar<br>";
echo "Harga per lembar: Rp " . $hargaPerLembar . "<br>";
echo "Total biaya fotocopy: Rp " . $totalBiaya;
?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>
    <div class="mb-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#TugasPraktikum2">
            Tugas Praktikum 2
        </button>
    </div>
<div class="modal fade" id="TugasPraktikum2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Tugas Praktikum 2</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><strong>Hasil menggunakan if-else:</strong></p>
                <?php
                    $nilai = 85;
                    if ($nilai >= 90 && $nilai <= 100) {
                        $grade = "A";
                        $keterangan = "Baik Sekali";
                    } elseif ($nilai >= 76 && $nilai <= 89) {
                        $grade = "B";
                        $keterangan = "Baik";
                    } elseif ($nilai >= 60 && $nilai <= 75) {
                        $grade = "C";
                        $keterangan = "Cukup";
                    } elseif ($nilai >= 50 && $nilai <= 59) {
                        $grade = "D";
                        $keterangan = "Hampir Cukup";
                    } else {
                        $grade = "E";
                        $keterangan = "Kurang";
                    }

                    echo "Nilai: " . $nilai . "<br>";
                    echo "Grade: " . $grade . "<br>";
                    echo "Keterangan: " . $keterangan . "<br>";
                ?>
                <br>
                <p><strong>Hasil menggunakan switch-case:</strong></p>
                <?php
                    $nilai = 85;
                    switch (true) {
                        case ($nilai >= 90 && $nilai <= 100):
                            $grade = "A";
                            $keterangan = "Baik Sekali";
                            break;
                        case ($nilai >= 76 && $nilai <= 89):
                            $grade = "B";
                            $keterangan = "Baik";
                            break;
                        case ($nilai >= 60 && $nilai <= 75):
                            $grade = "C";
                            $keterangan = "Cukup";
                            break;
                        case ($nilai >= 50 && $nilai <= 59):
                            $grade = "D";
                            $keterangan = "Hampir Cukup";
                            break;
                        default:
                            $grade = "E";
                            $keterangan = "Kurang";
                            break;
                    }
                    echo "Nilai: " . $nilai . "<br>";
                    echo "Grade: " . $grade . "<br>";
                    echo "Keterangan: " . $keterangan . "<br>";
                ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Understood</button>
            </div>
        </div>
    </div>
</div>
    <div class="mb-3">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#TugasPraktikum3">
            Tugas Praktikum 3
        </button>
    </div>
<div class="modal fade" id="TugasPraktikum3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Tugas Praktikum 3</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <?php
                    $bulan = date('n'); 
                    switch ($bulan) {
                        case 1: 
                            $hari = 31;
                            break;
                        case 2: 
                            $tahun = date('Y');
                            if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
                                $hari = 29; 
                            } else {
                                $hari = 28; 
                            }
                            break;
                        case 3: 
                            $hari = 31;
                            break;
                        case 4: 
                            $hari = 30;
                            break;
                        case 5: 
                            $hari = 31;
                            break;
                        case 6: 
                            $hari = 30;
                            break;
                        case 7: 
                            $hari = 31;
                            break;
                        case 8: 
                            $hari = 31;
                            break;
                        case 9: 
                            $hari = 30;
                            break;
                        case 10: 
                            $hari = 31;
                            break;
                        case 11: 
                            $hari = 30;
                            break;
                        case 12: 
                            $hari = 31;
                            break;
                        default:
                            $hari = 0; 
                            break;
                    }
                    echo "Bulan saat ini adalah: " . date('F') . "<br>"; 
                    echo "Jumlah hari dalam bulan ini: " . $hari;
                ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Understood</button>
            </div>
        </div>
    </div>
</div>
    <h2 class="text-center mb-4">PDF Tugas</h2>
<div class="mb-3">
    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#pdfTugas">
         Tugas 4 - Pernyataan Kondisi
    </button>
</div>

<div class="modal fade" id="pdfTugas" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Tugas 4 - Pernyataan Kondisi</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <iframe src="<?= base_url('assets/img/Tugas4_AisySyarah_011.pdf'); ?>" width="100%" height="500px" frameborder="0"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Understood</button>
            </div>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
