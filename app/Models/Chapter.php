<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['admin_id', 'work_id', 'volume_id', 'sort_order', 'title', 'access_type', 'default_price', 'chapter_status', 'published_at'])]
class Chapter extends Model
{
    use SoftDeletes;
}
