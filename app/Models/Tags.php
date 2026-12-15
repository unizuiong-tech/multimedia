<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['group_code', 'name', 'sort_order'])]
class Tags extends Model {
    use SoftDeletes;

    public function aliases(): HasMany
    {
        return $this->hasMany(TagAlias::class, 'canonical_tag_id');
    }
}
