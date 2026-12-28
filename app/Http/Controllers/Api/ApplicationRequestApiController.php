<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreApplicationRequestApiRequest;
use App\Http\Requests\Api\UpdateApplicationRequestApiRequest;
use App\Http\Resources\ApplicationRequestResource;
use App\Models\ApplicationRequest;
use App\Models\DocumentType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApplicationRequestApiController extends Controller
{
    /**
     * Relations loaded for API responses.
     *
     * @var list<string>
     */
    private const RELATIONS = [
        'documentType',
        'appointment.policeStation',
        'payment',
        'uploadedDocuments',
    ];

    public function index(Request $request): JsonResponse
    {
        $applicationRequests = ApplicationRequest::with(self::RELATIONS)
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->get();

        return ApplicationRequestResource::collection($applicationRequests)
            ->response()
            ->setStatusCode(200);
    }

    public function store(StoreApplicationRequestApiRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $documentType = DocumentType::findOrFail($validated['document_type_id']);

        $status = $validated['status'] ?? 'submitted';
        $isDraft = $status === 'draft';
        $isDriverLicense = $documentType->slug === 'vozacka-dozvola'
            || str_contains(mb_strtolower($documentType->name), 'vozačk');

        $applicationRequest = ApplicationRequest::create([
            'user_id' => $request->user()->id,
            'document_type_id' => $documentType->id,
            'request_number' => ApplicationRequest::generateRequestNumber(),
            'identity_method' => $validated['identity_method']
                ?? $request->session()->get('identity_method', 'password_otp'),
            'locale' => $validated['locale'] ?? ($request->user()->locale ?: app()->getLocale()),
            'status' => $status,
            'applicant_data' => $validated['applicant_data'] ?? [],
            'fee_amount' => $documentType->fee,
            'submitted_at' => $isDraft ? null : now(),
            'physical_visit_required' => array_key_exists('physical_visit_required', $validated)
                ? (bool) $validated['physical_visit_required']
                : $isDriverLicense,
        ]);

        $applicationRequest->load(self::RELATIONS);

        return response()->json([
            'message' => 'Zahtev je uspešno kreiran.',
            'data' => new ApplicationRequestResource($applicationRequest),
        ], 201);
    }

    public function show(Request $request, ApplicationRequest $applicationRequest): JsonResponse
    {
        if ($forbidden = $this->denyIfNotOwner($request, $applicationRequest)) {
            return $forbidden;
        }

        $applicationRequest->load(self::RELATIONS);

        return response()->json([
            'data' => new ApplicationRequestResource($applicationRequest),
        ], 200);
    }

    public function update(UpdateApplicationRequestApiRequest $request, ApplicationRequest $applicationRequest): JsonResponse
    {
        $validated = $request->validated();

        $updates = [];

        if (array_key_exists('document_type_id', $validated)) {
            $documentType = DocumentType::findOrFail($validated['document_type_id']);
            $updates['document_type_id'] = $documentType->id;
            $updates['fee_amount'] = $documentType->fee;
        }

        if (array_key_exists('applicant_data', $validated)) {
            $updates['applicant_data'] = $validated['applicant_data'] ?? [];
        }

        if (array_key_exists('identity_method', $validated) && $validated['identity_method'] !== null) {
            $updates['identity_method'] = $validated['identity_method'];
        }

        if (array_key_exists('locale', $validated) && $validated['locale'] !== null) {
            $updates['locale'] = $validated['locale'];
        }

        if (array_key_exists('physical_visit_required', $validated)) {
            $updates['physical_visit_required'] = (bool) $validated['physical_visit_required'];
        }

        if (array_key_exists('status', $validated)) {
            $newStatus = $validated['status'];
            if ($newStatus !== $applicationRequest->status && ! $applicationRequest->canTransitionTo($newStatus)) {
                $message = "Prelaz statusa iz '{$applicationRequest->status}' u '{$newStatus}' nije dozvoljen.";

                return response()->json([
                    'message' => $message,
                    'errors' => [
                        'status' => [$message],
                    ],
                ], 422);
            }

            $updates['status'] = $newStatus;
            if ($newStatus !== 'draft' && $applicationRequest->submitted_at === null) {
                $updates['submitted_at'] = now();
            }
        }

        if ($updates !== []) {
            $applicationRequest->update($updates);
        }

        $applicationRequest->load(self::RELATIONS);

        return response()->json([
            'message' => 'Zahtev je uspešno ažuriran.',
            'data' => new ApplicationRequestResource($applicationRequest),
        ], 200);
    }

    public function destroy(Request $request, ApplicationRequest $applicationRequest): JsonResponse
    {
        if ($forbidden = $this->denyIfNotOwner($request, $applicationRequest)) {
            return $forbidden;
        }

        $applicationRequest->delete();

        return response()->json([
            'message' => 'Zahtev je uspešno obrisan.',
        ], 200);
    }

    private function denyIfNotOwner(Request $request, ApplicationRequest $applicationRequest): ?JsonResponse
    {
        if ((int) $applicationRequest->user_id !== (int) $request->user()->id) {
            return response()->json([
                'message' => 'Nemate dozvolu za pristup ovom zahtevu.',
            ], 403);
        }

        return null;
    }
}
