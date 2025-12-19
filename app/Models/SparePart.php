<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    protected $fillable = ['kode_barang', 'nama_barang', 'merk', 'stok', 'letak_barang', 'kategori', 'info_tambahan_1', 'info_tambahan_2'];

    public function getStatusStok()
    {
        $min = match($this->kategori) {
            'ELEKTRONIK' => 200,
            'UMUM'       => 50,
            'OTOMOTIF'   => 25,
            'MESIN'      => 10,
            'HIDROLIK'   => 3,
            default      => 0
        };

        return $this->stok < $min 
            ? ['status' => 'Restock!', 'class' => 'danger'] 
            : ['status' => 'Aman', 'class' => 'success'];
    }
}