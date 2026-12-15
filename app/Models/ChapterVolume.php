<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['work_id', 'sort_order', 'title', 'cover_path'])]
class ChapterVolume extends Model
{
    use SoftDeletes;
}
