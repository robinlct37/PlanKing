<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['first_name', 'last_name', 'email'];

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . strtoupper($this->last_name);
    }
}
