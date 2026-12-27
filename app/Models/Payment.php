<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'application_request_id',
        'reference_number',
        'amount',
        'method',
        'status',
        'provider_reference',
        'paid_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'application_request_id' => 'integer',
            'amount' => 'decimal:2',
            'paid_at' => 'timestamp',
        ];
    }

    public function applicationRequest(): BelongsTo
    {
        return $this->belongsTo(ApplicationRequest::class);
    }
}
