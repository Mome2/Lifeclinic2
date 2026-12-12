<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'phone_2',
        'gender',
        'date_of_birth',
        'national_id',
        'address',
        'city',
        'emergency_contact_name',
        'emergency_contact_phone',
        'medical_history',
        'notes',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    protected $guarded = ['id'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function visits(): HasMany
    {
        return $this->hasMany(PatientVisit::class);
    }

    public function lastVisit()
    {
        return $this->hasOne(PatientVisit::class)->latestOfMany();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('national_id', 'like', "%{$search}%");
        });
    }

    public function scopeGender($query, $gender)
    {
        if ($gender) {
            return $query->where('gender', $gender);
        }
        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    public function getFullPhoneAttribute(): string
    {
        return $this->phone_2
            ? "{$this->phone} / {$this->phone_2}"
            : $this->phone;
    }

    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'male'
            ? __('patients.male')
            : __('patients.female');
    }

    public function getTotalVisitsAttribute(): int
    {
        return $this->visits()->count();
    }

    public function getIsNewPatientAttribute(): bool
    {
        return $this->visits()->count() === 0;
    }

    public function getIsReturningPatientAttribute(): bool
    {
        return $this->visits()->count() > 0;
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    public function addVisit(array $data): PatientVisit
    {
        return $this->visits()->create($data);
    }

    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }
}
