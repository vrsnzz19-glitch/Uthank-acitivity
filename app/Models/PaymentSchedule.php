<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentSchedule extends Model
{
    protected $table = 'payment_scheds';

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function paidPaymentSchedules(): HasMany
    {
        return $this->hasMany(PaidPaymentSchedule::class, 'payment_sched_id');
    }
}
