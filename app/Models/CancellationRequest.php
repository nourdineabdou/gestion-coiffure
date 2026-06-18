<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CancellationRequest extends Model
{
    protected $fillable = [
        'cancellable_type',
        'cancellable_id',
        'note',
        'requested_by',
        'status',
        'reviewed_by',
        'review_note',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function sale()
    {
        return $this->cancellable_type === 'sale'
            ? Sale::find($this->cancellable_id)
            : null;
    }

    public function subscription()
    {
        return $this->cancellable_type === 'subscription'
            ? Subscription::find($this->cancellable_id)
            : null;
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
