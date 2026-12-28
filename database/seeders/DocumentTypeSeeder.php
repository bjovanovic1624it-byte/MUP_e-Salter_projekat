<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (DocumentType::defaultDefinitions() as $definition) {
            $docType = DocumentType::updateOrCreate(
                ['name' => $definition['name']],
                [
                    'slug' => $definition['slug'],
                    'description' => $definition['description'],
                    'translations' => $definition['translations'],
                    'fee' => $definition['fee'],
                    'is_active' => $definition['is_active'],
                ]
            );

            DocumentType::seedRequiredDocumentsFor($docType);
        }
    }
}
