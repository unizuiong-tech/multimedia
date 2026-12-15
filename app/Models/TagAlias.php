<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['group_code', 'alias_name', 'canonical_tag_id'])]
class TagAlias extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::saving(function (TagAlias $tagAlias): void {
            if ($tagAlias->canonical_tag_id) {
                $tagAlias->group_code = Tags::find($tagAlias->canonical_tag_id)?->group_code;
            }
        });
    }

    public function canonicalTag(): BelongsTo
    {
        return $this->belongsTo(Tags::class, 'canonical_tag_id');
    }
}
