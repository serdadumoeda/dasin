<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisabilitasAnalytic extends Model
{
    use HasFactory;
   
    protected $connection = 'pgsql'; 
    protected $table = 'data_induk_tk.mv_disabilitas_analytics';
}