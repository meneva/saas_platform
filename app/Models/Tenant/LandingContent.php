<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class LandingContent extends Model
{
    protected $table = 'landing_content';

    protected $fillable = [
        'title',
        'subtitle',
        'body',
    ];
}
