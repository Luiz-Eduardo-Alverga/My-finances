<?php

namespace App\Models;

use App\Traits\SoftDeletesCascade;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends Model
{
    use SoftDeletes, SoftDeletesCascade;

    protected array $cascadeDeletes = ['categories', 'accounts', 'expenses', 'groupUsers'];

    protected $fillable = [
        'name',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'group_user', 'group_id', 'user_id');
    }

    public function categories(): HasMany {
        return $this->hasMany(Category::class, 'group_id');
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class, 'user_id');
    }
    public function expenses(): HasMany {
        return $this->hasMany(Expense::class, 'group_id');
    }

    public function groupUsers(): HasMany {
        return $this->hasMany(GroupUser::class, 'group_id');
    }

//    protected static function booted(): void
//    {
//        static::deleting(function ($group) {
//            // Se for soft delete
//            if (!$group->isForceDeleting()) {
//                $group->users()->detach();
//            }
//        });
//    }
}
