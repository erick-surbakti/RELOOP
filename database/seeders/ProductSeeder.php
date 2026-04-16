<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    private function placeholder(string $label): string
    {
        return 'https://placehold.co/600x800?text=' . rawurlencode($label);
    }

    public function run(): void
    {
        $sellers = User::factory(3)->create();

        $products = [
            ['title'=>'Kemeja Flannel Vintage Oversized','description'=>'Kemeja flannel vintage motif kotak-kotak warna merah hitam. Kondisi masih sangat bagus, bahan tebal dan hangat.','price'=>95000,'category'=>'tops','condition'=>'like_new','size'=>'L','brand'=>'Unbranded','image'=>$this->placeholder('Kemeja Flannel')],
            ['title'=>'Kaos Graphic Tee Band 90s','description'=>'Kaos graphic tee vintage band era 90an. Ada sedikit fading di print tapi justru menambah kesan vintage yang autentik.','price'=>120000,'category'=>'tops','condition'=>'good','size'=>'M','brand'=>'Gildan','image'=>$this->placeholder('Kaos Graphic Tee')],
            ['title'=>'Blouse Satin Cream Vintage','description'=>'Blouse satin warna cream dengan detail renda di bagian leher. Tampilan elegan, cocok untuk acara semi-formal maupun daily.','price'=>75000,'category'=>'tops','condition'=>'good','size'=>'S','brand'=>'Unbranded','image'=>$this->placeholder('Blouse Satin')],
            ['title'=>'Kemeja Denim Washed Blue','description'=>'Kemeja denim washed look warna biru medium. Bahan nyaman, potongan slim fit.','price'=>110000,'category'=>'tops','condition'=>'like_new','size'=>'M','brand'=>"Levi's",'image'=>$this->placeholder('Kemeja Denim')],
            ['title'=>'Celana Jeans Straight Cut 501','description'=>'Celana jeans straight cut klasik, warna indigo. Kondisi sangat mulus, hanya dipakai beberapa kali.','price'=>250000,'category'=>'bottoms','condition'=>'like_new','size'=>'30','brand'=>"Levi's",'image'=>$this->placeholder('Celana Jeans 501')],
            ['title'=>'Rok Mini Plaid Tartan','description'=>'Rok mini motif tartan warna hijau hitam. Bahan woolblend, adem dan tidak mudah kusut.','price'=>85000,'category'=>'bottoms','condition'=>'good','size'=>'S','brand'=>'Unbranded','image'=>$this->placeholder('Rok Plaid')],
            ['title'=>'Celana Cargo Khaki Vintage','description'=>'Celana cargo warna khaki dengan banyak kantong samping. Cocok untuk tampilan streetwear atau outdoor.','price'=>180000,'category'=>'bottoms','condition'=>'good','size'=>'L','brand'=>'Dickies','image'=>$this->placeholder('Celana Cargo')],
            ['title'=>'Jaket Bomber Vintage Army Green','description'=>'Jaket bomber warna army green dengan detail patch di lengan. Bahan nylon waterproof, hangat dan stylish.','price'=>320000,'category'=>'outerwear','condition'=>'like_new','size'=>'L','brand'=>'Alpha Industries','image'=>$this->placeholder('Jaket Bomber')],
            ['title'=>'Blazer Oversized Herringbone','description'=>'Blazer oversized motif herringbone warna abu-abu. Cocok untuk smart casual atau office look.','price'=>275000,'category'=>'outerwear','condition'=>'like_new','size'=>'M','brand'=>'Zara','image'=>$this->placeholder('Blazer Herringbone')],
            ['title'=>'Cardigan Knit Cream Oversize','description'=>'Cardigan rajut warna cream dengan potongan oversized yang cozy. Bahan lembut dan tebal.','price'=>145000,'category'=>'outerwear','condition'=>'good','size'=>'M','brand'=>'H&M','image'=>$this->placeholder('Cardigan Knit')],
            ['title'=>'Mini Dress Floral Vintage 70s','description'=>'Dress mini motif bunga-bunga warna warni khas era 70an. Bahan cotton ringan dan adem.','price'=>165000,'category'=>'dresses','condition'=>'good','size'=>'S','brand'=>'Unbranded','image'=>$this->placeholder('Mini Dress Floral')],
            ['title'=>'Slip Dress Satin Sage Green','description'=>'Slip dress satin warna sage green yang elegan. Bisa dipakai sendiri atau layering dengan kaos.','price'=>130000,'category'=>'dresses','condition'=>'like_new','size'=>'M','brand'=>'Unbranded','image'=>$this->placeholder('Slip Dress Satin')],
            ['title'=>'Tas Shoulder Bag Kulit Coklat','description'=>'Shoulder bag bahan kulit sintetis warna coklat cognac. Ukuran medium, muat banyak barang.','price'=>195000,'category'=>'accessories','condition'=>'good','size'=>null,'brand'=>'Unbranded','image'=>$this->placeholder('Shoulder Bag')],
            ['title'=>'Topi Bucket Hat Corduroy Cream','description'=>'Bucket hat bahan corduroy warna cream. Ukuran adjustable, cocok untuk berbagai ukuran kepala.','price'=>55000,'category'=>'accessories','condition'=>'like_new','size'=>null,'brand'=>'Unbranded','image'=>$this->placeholder('Bucket Hat')],
            ['title'=>'Sepatu Sneakers Canvas Putih','description'=>'Sneakers canvas warna putih klasik. Sudah dicuci bersih, kondisi masih sangat bagus.','price'=>220000,'category'=>'accessories','condition'=>'good','size'=>'39','brand'=>'Converse','image'=>$this->placeholder('Sneakers Canvas')],
        ];

        foreach ($products as $i => $data) {
            Product::create(array_merge($data, [
                'user_id' => $sellers[$i % count($sellers)]->id,
                'is_sold' => false,
            ]));
        }
    }
}
