<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HowItWork extends Model
{
    use HasFactory;

    protected $table = 'how_it_works';

    protected $fillable = [
        'smallTitle',
        'title',
        'titleIcon',
        'desc',
    ];
}
