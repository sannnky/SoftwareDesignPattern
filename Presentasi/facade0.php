<?php
class Inventory { 
    public function checkStock($paket) { 
        echo "[Inventory] Cek stok '$paket'...\n"; 
        return true; 
    } 
}

class Payment { 
    public function process($jumlah) { 
        echo "[Payment] Potong saldo Rp $jumlah...\n"; 
        return true;  
    } 
}
class Shipping { 
    public function arrange($paket) { 
        echo "[Shipping] Atur kurir untuk '$paket'...\n"; 
    } 
}

class KateringFacade {
    private $inventory, $payment, $shipping;
    public function __construct() {
        $this->inventory = new Inventory();
        $this->payment = new Payment();
        $this->shipping = new Shipping();
    }
    public function prosesPesanan($paket, $harga) {
        if ($this->inventory->checkStock($paket)) {
            if ($this->payment->process($harga)) {
                $this->shipping->arrange($paket);
                echo "Order Katering Berhasil!\n";
                return true;
            }
        }
        return false;
    }
}

// CLIENT
echo "--- ORDER 1: ICHSAN ---\n";
$sistem = new KateringFacade();
$sistem->prosesPesanan("Katering Bulanan", 600000);