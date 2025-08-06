<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MinumanModel extends Model
{
    protected $table = 'minuman';
    protected $fillable = ['donatur_id','nama_minuman','jumlah'];
    use HasFactory;

    public function donatur()
    {
        return $this->belongsTo((DonaturModel::class));
    }
}
