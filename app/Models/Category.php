<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "name",
        "description",
        "group_id",
    ];

    public function group(): BelongsTo {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function expenses(): HasMany {
        return $this->hasMany(Expense::class, 'category_id');
    }
}
