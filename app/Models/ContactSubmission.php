<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'organisation',
        'job_title',
        'email',
        'phone_number',
        'country',
        'organisation_type',
        'enquiry_topic',
        'facility_size',
        'estimated_units',
        'preferred_contact',
        'estimated_budget',
        'procurement_timeline',
        'project_details',
        'status',
        'handled_at',
        'privacy_consent',
        'marketing_consent',
        'ip_address',
    ];

    protected $casts = [
        'privacy_consent' => 'boolean',
        'marketing_consent' => 'boolean',
        'handled_at' => 'datetime',
    ];

    /**
     * Enquiries that still need a response.
     */
    public function scopeOpen($query)
    {
        return $query->where('status', '!=', 'closed');
    }

    public function isOpen(): bool
    {
        return $this->status !== 'closed';
    }
}
