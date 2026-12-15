<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['admin_id', 'content_type', 'title', 'sub_title', 'cover_path', 'author', 'summary', 'publish_status', 'chapter_count', 'latest_chapter_id', 'latest_chapter_title', 'latest_chapter_at', 'view_count', 'fav_count'])]
class Work extends Model
{
    use SoftDeletes;
}
