<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MakananModel extends Model
{
    protected $table = 'makanan';
    protected $fillable = ['donatur_id','nama_makanan','jumlah_makanan'];
    use HasFactory;

    public function donatur()
    {
        return $this->belongsTo(DonaturModel::class, 'donatur_id', 'id');
    }
}
