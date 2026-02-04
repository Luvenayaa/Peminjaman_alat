<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'equipment_id',
        'quantity',
        'loan_date',
        'due_date',
        'return_date',
        'status',
        'notes',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function returnRecord()
    {
        return $this->hasOne(Return_::class);
    }

    // Check if loan is pending approval
    public function isPending()
    {
        return $this->status === 'pending';
    }

    // Check if loan is overdue
    public function isOverdue()
    {
        return $this->due_date < today() && in_array($this->status, ['borrowed', 'approved']);
    }
}
