<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpensesInstallments extends Model
{
    use SoftDeletes;

    protected $table = 'expense_installments';

    protected $fillable = [
        'expense_id',
        'installment_amount',
        'installment_number',
        'due_date',
    ];

    public function expense(): BelongsTo {
        return $this->belongsTo(Expense::class, 'expense_id');
    }
}
