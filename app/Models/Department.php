<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'monthly_budget',
        'contact_person',
        'email',
    ];

    protected $casts = [
        'monthly_budget' => 'decimal:2',
    ];

    public function clientMachines(): HasMany
    {
        return $this->hasMany(ClientMachine::class);
    }
}
