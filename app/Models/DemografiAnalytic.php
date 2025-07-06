<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemografiAnalytic extends Model
{
    use HasFactory;
    protected $connection = 'pgsql'; 
    protected $table = 'data_induk_tk.mv_demografi_analytics';
}