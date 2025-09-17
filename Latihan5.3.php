<?php

// Kelas induk 'BangunDatar' yang akan diwarisi
class BangunDatar {
    public float $luas;
    public float $keliling;

    // Metode kosong yang akan diimplementasikan di kelas turunan
    public function hitungLuas(): float {
        return 0.0;
    }

    public function hitungKeliling(): float {
        return 0.0;
    }
}

// Kelas turunan 'Persegi'
class Persegi extends BangunDatar {
    public float $sisi;

    public function __construct(float $sisi) {
        $this->sisi = $sisi;
    }

    public function hitungLuas(): float {
        $this->luas = $this->sisi * $this->sisi;
        return $this->luas;
    }

    public function hitungKeliling(): float {
        $this->keliling = 4 * $this->sisi;
        return $this->keliling;
    }
}

// Kelas turunan 'Lingkaran'
class Lingkaran extends BangunDatar {
    public float $r;

    public function __construct(float $r) {
        $this->r = $r;
    }

    public function hitungLuas(): float {
        $this->luas = M_PI * $this->r * $this->r;
        return $this->luas;
    }

    public function hitungKeliling(): float {
        $this->keliling = 2 * M_PI * $this->r;
        return $this->keliling;
    }
}

// Kelas turunan 'PersegiPanjang'
class PersegiPanjang extends BangunDatar {
    public float $panjang;
    public float $lebar;

    public function __construct(float $panjang, float $lebar) {
        $this->panjang = $panjang;
        $this->lebar = $lebar;
    }

    public function hitungLuas(): float {
        $this->luas = $this->panjang * $this->lebar;
        return $this->luas;
    }

    public function hitungKeliling(): float {
        $this->keliling = 2 * ($this->panjang + $this->lebar);
        return $this->keliling;
    }
}

// Kelas turunan 'Segitiga'
class Segitiga extends BangunDatar {
    public float $alas;
    public float $tinggi;

    public function __construct(float $alas, float $tinggi) {
        $this->alas = $alas;
        $this->tinggi = $tinggi;
    }

    public function hitungLuas(): float {
        $this->luas = 0.5 * $this->alas * $this->tinggi;
        return $this->luas;
    }

    // Perhitungan keliling segitiga tidak dapat dihitung hanya dengan alas dan tinggi
    // sehingga metode ini akan mengembalikan 0 atau menampilkan pesan error
    public function hitungKeliling(): float {
        return 0.0;
    }
}

// Kelas 'Main' untuk menjalankan program
class Main {
    public function main(): void {
        echo "<b>Persegi:</b><br>";
        $persegi = new Persegi(5.0);
        echo "Sisi: " . $persegi->sisi . "<br>";
        echo "Luas: " . $persegi->hitungLuas() . "<br>";
        echo "Keliling: " . $persegi->hitungKeliling() . "<br><br>";

        echo "<b>Lingkaran:</b><br>";
        $lingkaran = new Lingkaran(7.0);
        echo "Jari-jari: " . $lingkaran->r . "<br>";
        echo "Luas: " . number_format($lingkaran->hitungLuas(), 2) . "<br>";
        echo "Keliling: " . number_format($lingkaran->hitungKeliling(), 2) . "<br><br>";

        echo "<b>Persegi Panjang:</b><br>";
        $persegiPanjang = new PersegiPanjang(8.0, 4.0);
        echo "Panjang: " . $persegiPanjang->panjang . ", Lebar: " . $persegiPanjang->lebar . "<br>";
        echo "Luas: " . $persegiPanjang->hitungLuas() . "<br>";
        echo "Keliling: " . $persegiPanjang->hitungKeliling() . "<br><br>";

        echo "<b>Segitiga:</b><br>";
        $segitiga = new Segitiga(6.0, 8.0);
        echo "Alas: " . $segitiga->alas . ", Tinggi: " . $segitiga->tinggi . "<br>";
        echo "Luas: " . $segitiga->hitungLuas() . "<br>";
        echo "Keliling: " . $segitiga->hitungKeliling() . " (Keliling tidak dapat dihitung dengan data yang ada)<br>";
    }
}

// Eksekusi program utama
$program = new Main();
$program->main();

?>