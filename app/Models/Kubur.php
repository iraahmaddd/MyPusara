<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kubur extends Model
{
    use HasFactory;

    protected $fillable= ['plot_no','is_reserved'];

    public function tempahan(){
        return $this->hasOne(Tempahan::class);
    }
}
