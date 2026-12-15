<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['admin_id', 'content_type', 'title', 'cover_path', 'summary', 'publish_status', 'published_at'])]
class Collection extends Model
{
    use SoftDeletes;
}
