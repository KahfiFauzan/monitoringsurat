<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'created_by',
        'surat_type_id',
        'source_type',
        'external_reference',
        'subject',
        'status',
        'applicant_name',
        'applicant_nik',
        'applicant_address',
        'submitted_at',
        'verified_at',
        'approved_at',
        'completed_at',
        'deadline_at',
        'document_path',
        'notes',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'deadline_at' => 'datetime',
    ];

    public function pemohon()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function suratType()
    {
        return $this->belongsTo(SuratType::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(SuratStatusLog::class);
    }
}
