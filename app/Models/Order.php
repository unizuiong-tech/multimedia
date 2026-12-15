<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['order_no', 'user_id', 'order_type', 'target_id', 'amount', 'pay_status', 'paid_at'])]
class Order extends Model
{
    use SoftDeletes;
}
