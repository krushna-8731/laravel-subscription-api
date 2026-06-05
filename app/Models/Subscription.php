<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $table = 'subscriptions';

    protected $fillable = [
        'plan_name',
        'plan_price',
        'duration_days',
        'description',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
