<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Return_ extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'loan_id',
        'return_date',
        'condition_notes',
        'quantity_returned',
        'quantity_damaged',
        'condition_percentage',
        'notes',
        'received_by',
        'received_at',
    ];

    protected $casts = [
        'return_date' => 'date',
        'received_at' => 'datetime',
    ];

    // Relationships
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // Get equipment through loan
    public function getEquipment()
    {
        return $this->loan->equipment;
    }
}
