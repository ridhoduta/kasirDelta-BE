<?php

namespace Database\Seeders;

use App\Models\Pesanan;
use App\Models\Pemasukan;
use Faker\Factory as Faker;
use App\Models\DetailPesanan;
use Illuminate\Database\Seeder;
use App\Models\Barang;
use Illuminate\Support\Facades\DB;

class PesananSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        // Pastikan ada data Barang
        if (Barang::count() == 0) {
            $this->call(BarangSeeder::class);
        }

        $barangs = Barang::all();
        $sizes = ['S', 'M', 'L', 'XL', 'XXL'];

        for ($i = 0; $i < 20; $i++) {
            $tanggal = $faker->dateTimeBetween('-1 month', 'now');

            DB::beginTransaction();
            try {
                $jumlahDetail = rand(1, 4);
                $totalHarga = 0;
                $details = [];

                for ($j = 0; $j < $jumlahDetail; $j++) {
                    $barang = $barangs->random();
                    $jumlah = rand(1, 5);
                    $hargaSatuan = rand(50000, 200000);
                    $hargaTotalItem = $jumlah * $hargaSatuan;

                    $details[] = [
                        'barangid' => $barang->barangid,
                        'ukuran' => $sizes[array_rand($sizes)],
                        'namapesanan' => $faker->name,
                        'jumlah' => $jumlah,
                        'hargatotal' => $hargaTotalItem,
                        'alamat' => $faker->address,
                    ];

                    $totalHarga += $hargaTotalItem;
                }

                // Simpan pesanan
                $pesanan = new Pesanan();
                $pesanan->totalharga = $totalHarga;
                $pesanan->tanggal = $tanggal;
                $pesanan->created_at = $tanggal;
                $pesanan->save();

                // Simpan pemasukan (tabel: pemasukkan)
                $pemasukan = new Pemasukan();
                $pemasukan->namapemesan = $details[0]['namapesanan'];
                $pemasukan->harga = $totalHarga;
                $pemasukan->created_at = $tanggal;
                $pemasukan->save();

                // Simpan detail pesanan
                foreach ($details as $item) {
                    $detail = new DetailPesanan();
                    $detail->pesananid = $pesanan->pesananid;
                    $detail->barangid = $item['barangid'];
                    $detail->ukuran = $item['ukuran'];
                    $detail->namapesanan = $item['namapesanan'];
                    $detail->alamat = $item['alamat'];
                    $detail->jumlah = $item['jumlah'];
                    $detail->hargatotal = $item['hargatotal'];
                    $detail->created_at = $tanggal;
                    $detail->save();
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                $this->command->error("Gagal membuat pesanan dummy: " . $e->getMessage());
            }
        }
    }
}
