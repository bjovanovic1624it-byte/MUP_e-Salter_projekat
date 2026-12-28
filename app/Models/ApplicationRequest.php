<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ApplicationRequest extends Model
{
    use HasFactory;

    /**
     * Allowed status transitions for an application request lifecycle.
     *
     * @var array<string, list<string>>
     */
    public const ALLOWED_TRANSITIONS = [
        'draft' => ['submitted', 'rejected'],
        'submitted' => ['scheduled', 'paid', 'rejected'],
        'scheduled' => ['paid', 'completed', 'rejected'],
        'paid' => ['scheduled', 'completed', 'rejected'],
        'completed' => [],
        'rejected' => [],
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'document_type_id',
        'request_number',
        'identity_method',
        'locale',
        'status',
        'applicant_data',
        'fee_amount',
        'submitted_at',
        'physical_visit_required',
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
            'user_id' => 'integer',
            'document_type_id' => 'integer',
            'applicant_data' => 'array',
            'fee_amount' => 'decimal:2',
            'submitted_at' => 'timestamp',
            'physical_visit_required' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function appointment(): HasOne
    {
        return $this->hasOne(Appointment::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(UploadedDocument::class);
    }

    protected static function booted(): void
    {
        static::creating(function (self $applicationRequest): void {
            if (empty($applicationRequest->request_number)) {
                $applicationRequest->request_number = self::generateRequestNumber();
            }
        });
    }

    public static function generateRequestNumber(): string
    {
        do {
            $number = 'MUP-' . now()->format('Y') . '-' . strtoupper(Str::random(6));
        } while (self::query()->where('request_number', $number)->exists());

        return $number;
    }

    public function canTransitionTo(string $targetStatus): bool
    {
        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? [];

        return in_array($targetStatus, $allowed, true);
    }

    public function transitionTo(string $targetStatus): bool
    {
        if (! $this->canTransitionTo($targetStatus)) {
            throw new InvalidArgumentException(
                "Prelaz statusa iz '{$this->status}' u '{$targetStatus}' nije dozvoljen."
            );
        }

        $attributes = ['status' => $targetStatus];
        if ($targetStatus !== 'draft' && $this->submitted_at === null) {
            $attributes['submitted_at'] = now();
        }

        return $this->update($attributes);
    }
}
