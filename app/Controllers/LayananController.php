<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ServiceModel;

class LayananController extends BaseController
{
    public function detail_layanan($category = null)
    {
        // Mapping kategori ke nama yang lebih rapi
        $categoryNames = [
            'sosmed'      => 'Sosmed Activation',
            'photography' => 'Photography',
            'animesyen'   => 'Animesyen',
            'illustresyen'=> 'Illustresyen',
            'branding'    => 'Branding/Graphic'
        ];

        $nama = $categoryNames[$category] ?? ucfirst($category);

        // Ambil data dari model
    $model = new ServiceModel();
        $layanan = $model->getByCategory($category);

        // Tentukan gambar default berdasarkan kategori
        $gambar = "$category.jpg"; // Misal: "sosmed.jpg", "photography.jpg"

        return view('detail_layanan', [
            'category' => $category,
            'nama'     => $nama,
            'gambar'   => $gambar,
            'layanan'  => $layanan
        ]);
    }
}