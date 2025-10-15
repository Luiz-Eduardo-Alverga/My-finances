<?php

namespace App\Models;

use App\Traits\SoftDeletesCascade;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use Softdeletes, SoftDeletesCascade;

    protected array $cascadeDeletes = ['expenses'];

    public $fillable = [
        'name',
        'color',
        'account_limit',
        'user_id',
        'group_id'
    ];

    public function group(): BelongsTo {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function expenses(): HasMany {
        return $this->hasMany(Expense::class, 'account_id');
    }
}
