<?php

namespace App\Http\Resources;

use App\Models\ApplicationRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
 * @mixin ApplicationRequest
 */
class ApplicationRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'document_type_id' => $this->document_type_id,
            'request_number' => $this->request_number,
            'identity_method' => $this->identity_method,
            'locale' => $this->locale,
            'status' => $this->status,
            'applicant_data' => $this->applicant_data ?? [],
            'fee_amount' => (string) $this->fee_amount,
            'submitted_at' => $this->formatTimestamp($this->submitted_at),
            'physical_visit_required' => (bool) $this->physical_visit_required,
            'document_type' => $this->whenLoaded('documentType', fn () => [
                'id' => $this->documentType->id,
                'name' => $this->documentType->name,
                'slug' => $this->documentType->slug,
                'fee' => (string) $this->documentType->fee,
            ]),
            'appointment' => $this->whenLoaded('appointment', fn () => $this->appointment ? [
                'id' => $this->appointment->id,
                'police_station_id' => $this->appointment->police_station_id,
                'police_station' => $this->appointment->relationLoaded('policeStation') && $this->appointment->policeStation ? [
                    'id' => $this->appointment->policeStation->id,
                    'name' => $this->appointment->policeStation->name,
                    'city' => $this->appointment->policeStation->city,
                ] : null,
                'appointment_at' => optional($this->appointment->appointment_at)->toISOString(),
                'status' => $this->appointment->status,
            ] : null),
            'payment' => $this->whenLoaded('payment', fn () => $this->payment ? [
                'id' => $this->payment->id,
                'reference_number' => $this->payment->reference_number,
                'amount' => (string) $this->payment->amount,
                'method' => $this->payment->method,
                'status' => $this->payment->status,
                'paid_at' => $this->formatTimestamp($this->payment->paid_at),
            ] : null),
            'uploaded_documents' => $this->whenLoaded('uploadedDocuments', fn () => $this->uploadedDocuments->map(fn ($doc) => [
                'id' => $doc->id,
                'required_document_id' => $doc->required_document_id,
                'original_name' => $doc->original_name,
                'mime_type' => $doc->mime_type,
                'status' => $doc->status,
            ])->values()),
            'created_at' => optional($this->created_at)->toISOString(),
            'updated_at' => optional($this->updated_at)->toISOString(),
        ];
    }

    private function formatTimestamp(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_numeric($value)) {
            return Carbon::createFromTimestamp((int) $value)->toISOString();
        }

        return Carbon::parse($value)->toISOString();
    }
}
