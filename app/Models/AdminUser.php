<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

/** Administrator account model scoped away from customer accounts. */
class AdminUser extends User
{
    protected $table = 'users';

    protected static function booted(): void
    {
        static::addGlobalScope('administrator_account', fn (Builder $query) => $query->where('is_admin', true));
    }
}
