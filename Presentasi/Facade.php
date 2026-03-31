<?php

class Inventory {
    public function checkStock($paket) {
        echo "[Inventory] Mengecek ketersediaan bahan untuk '$paket'...\n";
        return true; 
    }
}

class Discount {
    public function apply($harga, $kode) {
        if ($kode) {
            echo "[Discount] Menggunakan voucher '$kode', dapat potongan!\n";
            return $harga - 50000; 
        }
        return $harga;
    }
}

class Payment {
    public function process($jumlah) {
        echo "[Payment] Memproses pembayaran sebesar Rp " . number_format($jumlah, 0, ',', '.') . "...\n";
        return true; 
    }
}

class Shipping {
    public function arrange($paket) {
        echo "[Shipping] Mengatur jadwal pengiriman katering untuk '$paket'...\n";
    }
}

class Notification {
    public function sendEmail($email) {
        echo "[Notification] Mengirim email resi dan jadwal ke $email...\n";
    }
}


class KateringFacade {
    private $inventory;
    private $discount;
    private $payment;
    private $shipping;
    private $notification;

    public function __construct() {
        $this->inventory = new Inventory();
        $this->discount = new Discount();
        $this->payment = new Payment();
        $this->shipping = new Shipping();
        $this->notification = new Notification();
    }

    public function prosesPesanan($paket, $harga, $email, $voucher = null) {
        if ($this->inventory->checkStock($paket)) {
            $hargaAkhir = $this->discount->apply($harga, $voucher);
            
            if ($this->payment->process($hargaAkhir)) {
                $this->shipping->arrange($paket);
                $this->notification->sendEmail($email);
                echo "Order Berhasil diproses!\n";
                return true;
            }
        }
        echo "Order Gagal.\n";
        return false;
    }
}

// CLIENT

$sistemKatering = new KateringFacade();

echo "--- Memproses Order Pelanggan A ---\n";
$sistemKatering->prosesPesanan("Paket Katering Bulanan", 600000, "pelanggan.a@email.com", "PROMO-MHS");

echo "\n--- Memproses Order Pelanggan B ---\n";
$sistemKatering->prosesPesanan("Paket Katering Mingguan", 150000, "pelanggan.b@email.com");

echo "\n--- Memproses Order Pelanggan C ---\n";
$sistemKatering->prosesPesanan("Paket Katering Harian", 35000, "pelanggan.c@email.com");