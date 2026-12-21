<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'code', 'transaction_date', 'type', 'amount', 'description',
        'fund_source', 'budget_field', 'activity', 'recipient', 'attachment',
        'status', 'submitted_by', 'verified_by', 'verified_at', 'verification_note',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'verified_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
