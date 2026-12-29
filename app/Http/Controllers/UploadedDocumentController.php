<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadedDocumentStoreRequest;
use App\Http\Requests\UploadedDocumentUpdateRequest;
use App\Models\ApplicationRequest;
use App\Models\RequiredDocument;
use App\Models\UploadedDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UploadedDocumentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = UploadedDocument::with(['applicationRequest.documentType', 'requiredDocument'])
            ->latest('id');

        if (! $user->isAdmin()) {
            $query->whereHas('applicationRequest', fn ($q) => $q->where('user_id', $user->id));
        }

        return view('uploaded-documents.index', [
            'uploadedDocuments' => $query->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        if ($request->filled('application_request_id')) {
            $targetRequest = ApplicationRequest::findOrFail((int) $request->query('application_request_id'));
            $this->authorize('create', [UploadedDocument::class, $targetRequest]);
        }

        $applicationRequests = ApplicationRequest::with(['documentType.requiredDocuments', 'uploadedDocuments'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest('id')
            ->get();

        $selectedRequest = $request->filled('application_request_id')
            ? $applicationRequests->firstWhere('id', (int) $request->query('application_request_id'))
            : $applicationRequests->first();

        $requiredDocuments = $selectedRequest && $selectedRequest->documentType
            ? $selectedRequest->documentType->requiredDocuments
            : RequiredDocument::with('documentType')->orderBy('document_type_id')->get();

        return view('uploaded-documents.create', [
            'applicationRequests' => $applicationRequests,
            'selectedRequest' => $selectedRequest,
            'requiredDocuments' => $requiredDocuments,
        ]);
    }

    public function store(UploadedDocumentStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $appRequest = ApplicationRequest::findOrFail($validated['application_request_id']);
        $this->authorize('create', [UploadedDocument::class, $appRequest]);

        $filePath = $validated['file_path'] ?? null;
        $originalName = $validated['original_name'] ?? null;
        $mimeType = $validated['mime_type'] ?? null;

        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getClientMimeType() ?: 'application/pdf';
            $filePath = $file->store('uploaded_documents', 'public');
        }

        if (! $filePath) {
            return back()
                ->withInput()
                ->withErrors(['document_file' => 'Izaberite fajl za otpremanje (PDF, JPG ili PNG, do 5 MB).']);
        }

        $uploadedDocument = UploadedDocument::create([
            'application_request_id' => $appRequest->id,
            'required_document_id' => $validated['required_document_id'] ?? null,
            'file_path' => $filePath,
            'original_name' => $originalName ?: basename($filePath),
            'mime_type' => $mimeType ?: 'application/pdf',
            'status' => $validated['status'] ?? 'uploaded',
        ]);

        if ($request->input('redirect_to') === 'request') {
            return redirect()
                ->route('application-requests.show', $uploadedDocument->application_request_id)
                ->with('success', 'Dokument "'.$uploadedDocument->original_name.'" je uspešno priložen uz zahtev.');
        }

        return redirect()
            ->route('uploaded-documents.index')
            ->with('success', 'Dokument "'.$uploadedDocument->original_name.'" je uspešno otpremljen.');
    }

    public function show(Request $request, UploadedDocument $uploadedDocument): View
    {
        $uploadedDocument->load(['applicationRequest.documentType', 'requiredDocument']);
        $this->authorize('view', $uploadedDocument);

        return view('uploaded-documents.show', [
            'uploadedDocument' => $uploadedDocument,
        ]);
    }

    public function edit(Request $request, UploadedDocument $uploadedDocument): View
    {
        $uploadedDocument->load(['applicationRequest.documentType', 'requiredDocument']);
        $this->authorize('update', $uploadedDocument);

        return view('uploaded-documents.edit', [
            'uploadedDocument' => $uploadedDocument,
        ]);
    }

    public function update(UploadedDocumentUpdateRequest $request, UploadedDocument $uploadedDocument): RedirectResponse
    {
        $uploadedDocument->load('applicationRequest');
        $this->authorize('update', $uploadedDocument);

        $uploadedDocument->update($request->validated());

        return redirect()
            ->route('uploaded-documents.index')
            ->with('success', 'Status otpremljenog dokumenta je ažuriran.');
    }

    public function destroy(Request $request, UploadedDocument $uploadedDocument): RedirectResponse
    {
        $uploadedDocument->load('applicationRequest');
        $this->authorize('delete', $uploadedDocument);

        $appReqId = $uploadedDocument->application_request_id;
        $uploadedDocument->delete();

        if (request()->boolean('back_to_request')) {
            return redirect()
                ->route('application-requests.show', $appReqId)
                ->with('status', 'Priloženi dokument je uklonjen.');
        }

        return redirect()
            ->route('uploaded-documents.index')
            ->with('status', 'Priloženi dokument je obrisan.');
    }
}
