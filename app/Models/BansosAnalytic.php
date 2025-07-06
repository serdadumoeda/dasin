<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BansosAnalytic extends Model
{
    protected $connection = 'pgsql'; 
    protected $table = 'data_induk_tk.mv_bansos_analytics';
}