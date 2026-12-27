<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentTypeStoreRequest;
use App\Http\Requests\DocumentTypeUpdateRequest;
use App\Models\DocumentType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DocumentTypeController extends Controller
{
    public function index(Request $request): View
    {
        DocumentType::ensureDefaultsExist();

        $documentTypes = DocumentType::with('requiredDocuments')
            ->orderBy('id')
            ->get();

        return view('document-types.index', [
            'documentTypes' => $documentTypes,
        ]);
    }

    public function create(Request $request): View
    {
        return view('document-types.create');
    }

    public function store(DocumentTypeStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $translations = $validated['translations'] ?? null;
        if (is_string($translations) && trim($translations) !== '') {
            $decoded = json_decode($translations, true);
            $translations = is_array($decoded) ? $decoded : null;
        }

        DocumentType::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'translations' => $translations,
            'fee' => $validated['fee'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('document-types.index')
            ->with('success', 'Vrsta dokumenta je uspešno dodata.');
    }

    public function show(Request $request, DocumentType $documentType): View
    {
        $documentType->load('requiredDocuments');

        return view('document-types.show', [
            'documentType' => $documentType,
        ]);
    }

    public function edit(Request $request, DocumentType $documentType): View
    {
        return view('document-types.edit', [
            'documentType' => $documentType,
        ]);
    }

    public function update(DocumentTypeUpdateRequest $request, DocumentType $documentType): RedirectResponse
    {
        $validated = $request->validated();

        $translations = $validated['translations'] ?? $documentType->translations;
        if (is_string($translations) && trim($translations) !== '') {
            $decoded = json_decode($translations, true);
            $translations = is_array($decoded) ? $decoded : $documentType->translations;
        }

        $documentType->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'translations' => $translations,
            'fee' => $validated['fee'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('document-types.index')
            ->with('success', 'Vrsta dokumenta je uspešno izmenjena.');
    }

    public function destroy(Request $request, DocumentType $documentType): RedirectResponse
    {
        $documentType->delete();

        return redirect()
            ->route('document-types.index')
            ->with('status', 'Vrsta dokumenta je obrisana.');
    }
}
