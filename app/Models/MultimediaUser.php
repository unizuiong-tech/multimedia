<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nickname', 'coin_balance', 'vip_expire_at', 'account_status'])]
class MultimediaUser extends Model
{
    use SoftDeletes;

    protected $table = 'users';
}
