<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['chapter_id', 'word_count', 'content_path', 'content_text'])]
class NovelChapterExt extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'chapter_id';
    public $incrementing = false;
}
