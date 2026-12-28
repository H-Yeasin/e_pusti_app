<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Subscriber extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['phone', 'subscriber_id', 'subscription_status'];

    protected $hidden = ['subscriber_id'];
}
