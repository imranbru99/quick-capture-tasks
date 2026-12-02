<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaptureNote extends Model
{
    protected $table = 'capture_notes';

    protected $fillable = ['raw', 'source', 'processed', 'sort_note'];

    protected $casts = ['processed' => 'boolean'];
}
