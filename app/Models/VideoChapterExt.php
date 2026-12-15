<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['chapter_id', 'm3u8_path', 'poster_path', 'duration_sec', 'transcode_status'])]
class VideoChapterExt extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'chapter_id';
    public $incrementing = false;
}
