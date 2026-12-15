<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'work_id', 'chapter_id', 'chapter_title', 'content_type', 'progress_value', 'progress_unit'])]
class UserReadHistory extends Model
{
    use SoftDeletes;
}
