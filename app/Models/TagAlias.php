<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['group_code', 'alias_name', 'canonical_tag_id'])]
class TagAlias extends Model
{
    use SoftDeletes;
}
