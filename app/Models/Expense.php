<?php

namespace App\Models;

use App\Traits\SoftDeletesCascade;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use SoftDeletes, SoftDeletesCascade;

    protected array $cascadeDeletes = ['installments'];

    protected $fillable = [
        'group_id',
        'user_id',
        'category_id',
        'account_id',
        'description',
        'total_amount',
        'divided',
        'total_installments',
        'split_rule',
        'date',
    ];

    protected $casts = [
        'split_rule' => 'array',
    ];

    public function group(): BelongsTo {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function user(): BelongsTo {
            return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function account(): BelongsTo {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function installments(): HasMany {
        return $this->hasMany(ExpensesInstallments::class, "expense_id");
    }


}
