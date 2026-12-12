<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'visit_date',
        'diagnosis',
        'treatment',
        'notes',
        'paid_amount',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'paid_amount' => 'decimal:2',
    ];

    protected $guarded = ['id'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeToday($query)
    {
        return $query->whereDate('visit_date', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('visit_date', now()->month)
            ->whereYear('visit_date', now()->year);
    }

    public function scopeByDoctor($query, $doctorId)
    {
        if ($doctorId) {
            return $query->where('doctor_id', $doctorId);
        }
        return $query;
    }
}
