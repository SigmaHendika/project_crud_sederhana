<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DibagikanModel extends Model
{
    protected $table = 'dibagikan';
    protected $fillable = ['makanan_id','jumlah_makanan','minuman_id','jumlah'];
    use HasFactory;

    public function makanan()
    {
        return $this->belongsTo(MakananModel::class, 'makanan_id');
    }
    public function minuman()
    {
        return $this->belongsTo(MinumanModel::class, 'minuman_id');
    }
}
