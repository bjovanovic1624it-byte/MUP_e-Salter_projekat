<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequiredDocumentStoreRequest;
use App\Http\Requests\RequiredDocumentUpdateRequest;
use App\Models\DocumentType;
use App\Models\RequiredDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RequiredDocumentController extends Controller
{
    public function index(Request $request): View
    {
        DocumentType::ensureDefaultsExist();

        $requiredDocuments = RequiredDocument::with('documentType')
            ->orderBy('document_type_id')
            ->orderBy('id')
            ->get();

        return view('required-documents.index', [
            'requiredDocuments' => $requiredDocuments,
        ]);
    }

    public function create(Request $request): View
    {
        DocumentType::ensureDefaultsExist();

        return view('required-documents.create', [
            'documentTypes' => DocumentType::orderBy('id')->get(),
        ]);
    }

    public function store(RequiredDocumentStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        RequiredDocument::create([
            'document_type_id' => $validated['document_type_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_required' => $request->boolean('is_required'),
        ]);

        return redirect()
            ->route('required-documents.index')
            ->with('success', 'Potreban dokument je uspešno dodat.');
    }

    public function show(Request $request, RequiredDocument $requiredDocument): View
    {
        $requiredDocument->load('documentType', 'uploadedDocuments');

        return view('required-documents.show', [
            'requiredDocument' => $requiredDocument,
        ]);
    }

    public function edit(Request $request, RequiredDocument $requiredDocument): View
    {
        return view('required-documents.edit', [
            'requiredDocument' => $requiredDocument,
            'documentTypes' => DocumentType::orderBy('id')->get(),
        ]);
    }

    public function update(RequiredDocumentUpdateRequest $request, RequiredDocument $requiredDocument): RedirectResponse
    {
        $validated = $request->validated();

        $requiredDocument->update([
            'document_type_id' => $validated['document_type_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_required' => $request->boolean('is_required'),
        ]);

        return redirect()
            ->route('required-documents.index')
            ->with('success', 'Potreban dokument je uspešno ažuriran.');
    }

    public function destroy(Request $request, RequiredDocument $requiredDocument): RedirectResponse
    {
        $requiredDocument->delete();

        return redirect()
            ->route('required-documents.index')
            ->with('status', 'Potreban dokument je obrisan.');
    }
}
