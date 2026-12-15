<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['collection_id', 'item_type', 'work_id', 'chapter_id', 'sort_order'])]
class CollectionItem extends Model
{
    use SoftDeletes;
}
