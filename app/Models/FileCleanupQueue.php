<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['file_path', 'file_kind', 'cleanup_reason', 'admin_id', 'cleanup_status', 'delete_after_at', 'cleaned_at'])]
class FileCleanupQueue extends Model
{
    protected $table = 'file_cleanup_queue';
}
