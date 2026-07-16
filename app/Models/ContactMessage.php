<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $connection = 'central';

    protected $fillable = [
        'name',
        'email',
        'company',
        'message',
    ];
}
