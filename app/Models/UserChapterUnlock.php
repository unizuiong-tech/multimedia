<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'work_id', 'chapter_id', 'content_type', 'unlock_source', 'paid_amount', 'order_no'])]
class UserChapterUnlock extends Model
{
    use SoftDeletes;
}
