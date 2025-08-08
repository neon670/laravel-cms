<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Role extends Model
{
    use HasFactory;

     /**
         * Get the users associated with the role.
         *
         * @return \Illuminate\Database\Eloquent\Relations\HasMany
         */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
