<?php 

// Materi Inheritance, Overloading, Overriding
// Studi Kasus Employee

// Class induk
class Employee {
    public $nama;
    public $gaji;
    public $lamaKerja;

    public function __construct($nama, $gaji, $lamaKerja) {
        $this->nama = $nama;
        $this->gaji = $gaji;
        $this->lamaKerja = $lamaKerja;
    }

    public function informasi() {
        echo "Nama: $this->nama, Gaji: Rp $this->gaji, Lama kerja: $this->lamaKerja tahun<br>";
    }
}

// 1. Programmer (inherit Employee)
class Programmer extends Employee {
    // overriding
    public function informasi() {
        $bonus = 0;
        if ($this->lamaKerja >= 1 && $this->lamaKerja <= 10) {
            $bonus = 0.01 * $this->lamaKerja * $this->gaji;
        } elseif ($this->lamaKerja > 10) {
            $bonus = 0.02 * $this->lamaKerja * $this->gaji;
        }
        $total = $this->gaji + $bonus;
        echo "Programmer: $this->nama, Gaji total: Rp $total<br>";
    }
}

// 2. Direktur (inherit Employee)
class Direktur extends Employee {
    // overriding
    public function informasi() {
        $bonus = 0.5 * $this->lamaKerja * $this->gaji;
        $tunjangan = 0.1 * $this->lamaKerja * $this->gaji;
        $total = $this->gaji + $bonus + $tunjangan;
        echo "Direktur: $this->nama, Gaji total: Rp $total<br>";
    }
}

// 3. Pegawai Mingguan (inherit Employee)
class PegawaiMingguan extends Employee {
    public $hargaBarang;
    public $stok;
    public $terjual;

    public function __construct($nama, $gaji, $lamaKerja, $hargaBarang, $stok, $terjual) {
        parent::__construct($nama, $gaji, $lamaKerja);
        $this->hargaBarang = $hargaBarang;
        $this->stok = $stok;
        $this->terjual = $terjual;
    }

    // overriding
    public function informasi() {
        $persen = $this->terjual / $this->stok * 100;
        if ($persen > 70) {
            $bonus = 0.1 * $this->hargaBarang * $this->terjual;
        } else {
            $bonus = 0.03 * $this->hargaBarang * $this->terjual;
        }
        $total = $this->gaji + $bonus;
        echo "Pegawai Mingguan: $this->nama, Gaji total: Rp $total<br>";
    }
}

// 4. Overloading pakai __call
class HitungBonus {
    public function __call($method, $x) {
        if ($method == "bonus") {
            if (count($x) == 1) {
                return $x[0]; // 1 parameter
            } elseif (count($x) == 2) {
                return $x[0] * $x[1]; // 2 parameter
            } else {
                return 0;
            }
        }
    }
}

// Contoh Pemakaian

$prog = new Programmer("Programmer", 5000000, 12);
$prog->informasi();

$dir = new Direktur("Direktur", 10000000, 5);
$dir->informasi();

$pgw = new PegawaiMingguan("Pegawai Mingguan", 2000000, 2, 4000, 100, 80);
$pgw->informasi();

?>