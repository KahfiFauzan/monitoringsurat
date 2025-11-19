<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratStatusLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'surat_request_id',
        'status',
        'note',
        'changed_by',
    ];

    public function suratRequest()
    {
        return $this->belongsTo(SuratRequest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
