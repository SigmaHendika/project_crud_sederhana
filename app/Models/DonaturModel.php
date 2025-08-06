<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonaturModel extends Model
{
    protected $table = 'donatur';
    protected $fillable = ['name'];
    use HasFactory;
}
