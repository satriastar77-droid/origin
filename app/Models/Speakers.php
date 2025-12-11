<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Speakers extends Model
{
    protected $fillable = [
        'nama_speaker',
        'asal_instansi',
        'topic',
        'summary',
        'foto'
    ];
}
