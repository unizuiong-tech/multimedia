<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['chapter_id', 'reading_mode', 'page_count'])]
class ComicChapterExt extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'chapter_id';
    public $incrementing = false;
}
