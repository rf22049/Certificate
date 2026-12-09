<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateNumberFormat extends Model
{
    protected $fillable = [
        'name',
        'fields',
        'separator',
        'session_owner_id',
    ];

    protected function casts(): array
    {
        return ['fields' => 'array'];
    }
}
