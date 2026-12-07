<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

/** Customer account model scoped away from administrator accounts. */
class CustomerUser extends User
{
    protected $table = 'users';

    protected static function booted(): void
    {
        static::addGlobalScope('customer_account', fn (Builder $query) => $query->where('is_admin', false));
    }
}
