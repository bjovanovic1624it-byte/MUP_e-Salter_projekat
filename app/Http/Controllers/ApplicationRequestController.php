<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequestStoreRequest;
use App\Http\Requests\ApplicationRequestUpdateRequest;
use App\Models\ApplicationRequest;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = ApplicationRequest::with(['documentType', 'appointment.policeStation', 'payment', 'uploadedDocuments'])
            ->latest('id');

        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        }

        $applicationRequests = $query->get();

        return view('application-requests.index', [
            'applicationRequests' => $applicationRequests,
        ]);
    }

    public function create(Request $request): View
    {
        DocumentType::ensureDefaultsExist();

        $documentTypes = DocumentType::with('requiredDocuments')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $selectedDocumentType = $request->filled('document_type_id')
            ? $documentTypes->firstWhere('id', (int) $request->query('document_type_id'))
            : ($documentTypes->firstWhere('name', 'Pasoš') ?? $documentTypes->first());

        return view('application-requests.create', [
            'documentTypes' => $documentTypes,
            'selectedDocumentType' => $selectedDocumentType,
        ]);
    }

    public function store(ApplicationRequestStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $documentType = DocumentType::with('requiredDocuments')->findOrFail($validated['document_type_id']);

        $userId = auth()->id() ?? User::query()->value('id');
        if (! $userId) {
            $userId = User::factory()->create()->id;
        }

        $applicantData = [];
        if (! empty($validated['applicant_data'])) {
            $decoded = json_decode($validated['applicant_data'], true);
            if (is_array($decoded)) {
                $applicantData = $decoded;
            }
        }

        if ($request->boolean('simulate_mup_error')) {
            return back()
                ->withInput()
                ->with('mup_error', 'Provera podataka u MUP evidenciji nije uspela. Proverite unete podatke i pokušajte ponovo (izmena u formularu ne menja zvaničnu MUP evidenciju).');
        }

        $isDraft = ($validated['status'] ?? 'submitted') === 'draft';
        $isDriverLicense = $documentType->slug === 'vozacka-dozvola'
            || str_contains(mb_strtolower($documentType->name), 'vozačk');

        $identityMethod = $validated['identity_method']
            ?? $request->session()->get('identity_method', 'password_otp');
        $locale = $validated['locale'] ?? app()->getLocale();

        $applicationRequest = ApplicationRequest::create([
            'user_id' => $userId,
            'document_type_id' => $documentType->id,
            'request_number' => ApplicationRequest::generateRequestNumber(),
            'identity_method' => $identityMethod,
            'locale' => $locale,
            'status' => $isDraft ? 'draft' : 'submitted',
            'applicant_data' => $applicantData,
            'fee_amount' => $documentType->fee,
            'submitted_at' => $isDraft ? null : now(),
            'physical_visit_required' => $request->boolean('physical_visit_required', $isDriverLicense),
        ]);

        if ($isDraft) {
            return redirect()
                ->route('application-requests.show', $applicationRequest)
                ->with('status', 'Zahtev je sačuvan kao nacrt. Možete izmeniti podatke ili nastaviti podnošenje kasnije.');
        }

        if ($isDriverLicense) {
            return redirect()
                ->route('application-requests.show', $applicationRequest)
                ->with('success', 'Podaci za vozačku dozvolu su provereni. Priložite 3 obavezna dokumenta, zakažite termin i izvršite uplatu takse.');
        }

        $isIdCard = $documentType->slug === 'licna-karta'
            || str_contains(mb_strtolower($documentType->name), 'lična karta');

        if ($isIdCard) {
            return redirect()
                ->route('application-requests.show', $applicationRequest)
                ->with('success', 'Podaci za ličnu kartu su uspešno provereni u bazi MUP-a. Možete preći na plaćanje takse i zakazivanje termina.');
        }

        return redirect()
            ->route('appointments.create', ['application_request_id' => $applicationRequest->id])
            ->with('success', 'Podaci su uspešno provereni u bazi MUP-a. Izaberite policijsku stanicu i slobodan termin.');
    }

    public function show(Request $request, ApplicationRequest $applicationRequest): View
    {
        $this->authorizeOwnership($applicationRequest);

        $applicationRequest->load([
            'user',
            'documentType.requiredDocuments',
            'appointment.policeStation',
            'payment',
            'uploadedDocuments.requiredDocument',
        ]);

        return view('application-requests.show', [
            'applicationRequest' => $applicationRequest,
        ]);
    }

    public function edit(Request $request, ApplicationRequest $applicationRequest): View
    {
        $this->authorizeOwnership($applicationRequest);

        $applicationRequest->load('documentType', 'user');

        return view('application-requests.edit', [
            'applicationRequest' => $applicationRequest,
        ]);
    }

    public function update(ApplicationRequestUpdateRequest $request, ApplicationRequest $applicationRequest): RedirectResponse
    {
        $this->authorizeOwnership($applicationRequest);

        $validated = $request->validated();

        $applicantData = $applicationRequest->applicant_data ?? [];
        if (! empty($validated['applicant_data'])) {
            $decoded = json_decode($validated['applicant_data'], true);
            if (is_array($decoded)) {
                $applicantData = $decoded;
            }
        }

        $newStatus = $validated['status'] ?? $applicationRequest->status;

        $applicationRequest->update([
            'applicant_data' => $applicantData,
            'status' => $newStatus,
            'locale' => $validated['locale'] ?? $applicationRequest->locale,
            'submitted_at' => $newStatus !== 'draft' && $applicationRequest->submitted_at === null
                ? now()
                : $applicationRequest->submitted_at,
        ]);

        return redirect()
            ->route('application-requests.show', $applicationRequest)
            ->with('success', 'Podaci zahteva su uspešno ažurirani.');
    }

    public function destroy(Request $request, ApplicationRequest $applicationRequest): RedirectResponse
    {
        $this->authorizeOwnership($applicationRequest);

        $applicationRequest->delete();

        return redirect()
            ->route('application-requests.index')
            ->with('status', 'Zahtev je obrisan.');
    }

    private function authorizeOwnership(ApplicationRequest $applicationRequest): void
    {
        if (auth()->check() && (int) $applicationRequest->user_id !== (int) auth()->id()) {
            abort(403, 'Nemate dozvolu za pristup ovom zahtevu.');
        }
    }
}
