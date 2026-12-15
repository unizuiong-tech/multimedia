<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['chapter_id', 'page_no', 'image_path', 'mime_type', 'width', 'height', 'file_size_bytes'])]
class ComicChapterPage extends Model
{
    use SoftDeletes;
}
