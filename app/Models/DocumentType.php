<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class DocumentType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'translations',
        'fee',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'translations' => 'array',
            'fee' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function requiredDocuments(): HasMany
    {
        return $this->hasMany(RequiredDocument::class);
    }

    public function applicationRequests(): HasMany
    {
        return $this->hasMany(ApplicationRequest::class);
    }

    public function localizedName(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $translations = is_array($this->translations) ? $this->translations : [];

        if (isset($translations[$locale]['name'])) {
            return $translations[$locale]['name'];
        }

        $translated = __($this->name, [], $locale);

        return $translated !== $this->name ? $translated : $this->name;
    }

    public function localizedDescription(?string $locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        $translations = is_array($this->translations) ? $this->translations : [];

        if (isset($translations[$locale]['description'])) {
            return $translations[$locale]['description'];
        }

        return $this->description;
    }

    /**
     * Podrazumevane vrste dokumenata dostupne u MUP aplikaciji (svih 6 dokumenata).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultDefinitions(): array
    {
        return [
            [
                'name' => 'Lična karta',
                'slug' => 'licna-karta',
                'description' => 'Biometrijska lična karta sa čipom za državljane Republike Srbije.',
                'translations' => [
                    'sr' => [
                        'name' => 'Lična karta',
                        'description' => 'Biometrijska lična karta sa čipom za državljane Republike Srbije.',
                    ],
                    'sr_Cyrl' => [
                        'name' => 'Лична карта',
                        'description' => 'Биометријска лична карта са чипом за држављане Републике Србије.',
                    ],
                    'hu' => [
                        'name' => 'Személyi igazolvány',
                        'description' => 'Chippel ellátott biometrikus személyi igazolvány a Szerb Köztársaság állampolgárai számára.',
                    ],
                    'en' => [
                        'name' => 'Identity Card',
                        'description' => 'Biometric identity card with chip for citizens of the Republic of Serbia.',
                    ],
                ],
                'fee' => 1154.00,
                'is_active' => true,
            ],
            [
                'name' => 'Pasoš',
                'slug' => 'pasos',
                'description' => 'Biometrijski pasoš Republike Srbije. Uključuje proveru podataka, zakazivanje termina i plaćanje republičke administrativne takse.',
                'translations' => [
                    'sr' => [
                        'name' => 'Pasoš',
                        'description' => 'Biometrijski pasoš Republike Srbije. Uključuje proveru podataka, zakazivanje termina i plaćanje republičke administrativne takse.',
                    ],
                    'sr_Cyrl' => [
                        'name' => 'Пасош',
                        'description' => 'Биометријски пасош Републике Србије. Укључује проверу података, заказивање термина и плаћање републичке административне таксе.',
                    ],
                    'hu' => [
                        'name' => 'Útlevél',
                        'description' => 'A Szerb Köztársaság biometrikus útlevele. Tartalmazza az adatellenőrzést, időpontfoglalást és az illeték befizetését.',
                    ],
                    'en' => [
                        'name' => 'Passport',
                        'description' => 'Biometric passport of the Republic of Serbia. Includes data verification, appointment booking and fee payment.',
                    ],
                ],
                'fee' => 3600.00,
                'is_active' => true,
            ],
            [
                'name' => 'Vozačka dozvola',
                'slug' => 'vozacka-dozvola',
                'description' => 'Izdavanje nove ili produženje važenja postojeće vozačke dozvole.',
                'translations' => [
                    'sr' => [
                        'name' => 'Vozačka dozvola',
                        'description' => 'Izdavanje prve vozačke dozvole ili produženje važenja postojeće vozačke dozvole.',
                    ],
                    'sr_Cyrl' => [
                        'name' => 'Возачка дозвола',
                        'description' => 'Издавање прве возачке дозволе или продужење важења постојеће возачке дозволе.',
                    ],
                    'hu' => [
                        'name' => 'Vezetői engedély',
                        'description' => 'Első vezetői engedély kiadása vagy meglévő engedély meghosszabbítása.',
                    ],
                    'en' => [
                        'name' => 'Driving License',
                        'description' => 'Issuance of a new driving license or renewal of an existing one.',
                    ],
                ],
                'fee' => 1546.00,
                'is_active' => true,
            ],
            [
                'name' => 'Privremena vozačka dozvola',
                'slug' => 'privremena-vozacka-dozvola',
                'description' => 'Izdavanje probne / privremene vozačke dozvole za nove vozače.',
                'translations' => [
                    'sr' => [
                        'name' => 'Privremena vozačka dozvola',
                        'description' => 'Izdavanje probne / privremene vozačke dozvole za nove vozače.',
                    ],
                    'sr_Cyrl' => [
                        'name' => 'Привремена возачка дозвола',
                        'description' => 'Издавање пробне / привремене возачке дозволе за нове возаче.',
                    ],
                    'hu' => [
                        'name' => 'Ideiglenes vezetői engedély',
                        'description' => 'Ideiglenes / próbaidős vezetői engedély kiadása kezdő vezetők számára.',
                    ],
                    'en' => [
                        'name' => 'Temporary Driving License',
                        'description' => 'Issuance of a probationary / temporary driving license for new drivers.',
                    ],
                ],
                'fee' => 1546.00,
                'is_active' => true,
            ],
            [
                'name' => 'Potvrda o mestu prebivališta',
                'slug' => 'potvrda-o-mestu-prebivalista',
                'description' => 'Uverenje o prijavljenom prebivalištu građanina iz evidencije MUP-a.',
                'translations' => [
                    'sr' => [
                        'name' => 'Potvrda o mestu prebivališta',
                        'description' => 'Uverenje o prijavljenom prebivalištu građanina iz evidencije MUP-a.',
                    ],
                    'sr_Cyrl' => [
                        'name' => 'Потврда о месту пребивалишта',
                        'description' => 'Уверење о пријављеном пребивалишту грађанина из евиденције МУП-а.',
                    ],
                    'hu' => [
                        'name' => 'Lakcímigazolás',
                        'description' => 'Igazolás a bejelentett lakóhelyről a Belügyminisztérium nyilvántartásából.',
                    ],
                    'en' => [
                        'name' => 'Residence Certificate',
                        'description' => 'Certificate of registered residence from MUP records.',
                    ],
                ],
                'fee' => 400.00,
                'is_active' => true,
            ],
            [
                'name' => 'Državljanstvo Republike Srbije',
                'slug' => 'drzavljanstvo-republike-srbije',
                'description' => 'Uverenje o državljanstvu Republike Srbije. Uključuje proveru podataka, predaju dokumenata izdatih putem eUprave, zakazivanje termina i plaćanje republičke administrativne takse.',
                'translations' => [
                    'sr' => [
                        'name' => 'Državljanstvo Republike Srbije',
                        'description' => 'Uverenje o državljanstvu Republike Srbije. Uključuje proveru podataka, predaju dokumenata izdatih putem eUprave, zakazivanje termina i plaćanje republičke administrativne takse.',
                    ],
                    'sr_Cyrl' => [
                        'name' => 'Држављанство Републике Србије',
                        'description' => 'Уверење о држављанству Републике Србије. Укључује проверу података, предају докумената издатих путем еУправе, заказивање термина и плаћање републичке административне таксе.',
                    ],
                    'hu' => [
                        'name' => 'Szerb Köztársaság állampolgársági igazolás',
                        'description' => 'Állampolgársági bizonyítvány. Tartalmazza az adatellenőrzést, az eUprava által kiállított dokumentumok benyújtását, időpontfoglalást és az illeték befizetését.',
                    ],
                    'en' => [
                        'name' => 'Citizenship of the Republic of Serbia',
                        'description' => 'Certificate of citizenship of the Republic of Serbia. Includes data verification, submission of documents issued via eUprava, appointment booking and fee payment.',
                    ],
                ],
                'fee' => 930.00,
                'is_active' => true,
            ],
        ];
    }

    /**
     * Popunjava podrazumevane vrste dokumenata ako tabela još uvek nema zapise
     * ili ako nedostaje neka od podrazumevanih vrsta dokumenata.
     */
    public static function ensureDefaultsExist(): void
    {
        if (! Schema::hasTable('document_types')) {
            return;
        }

        $existingNames = static::query()->pluck('name');

        if ($existingNames->isNotEmpty() && ! $existingNames->contains('Lična karta')) {
            return;
        }

        $hasSlug = Schema::hasColumn('document_types', 'slug');
        $hasTranslations = Schema::hasColumn('document_types', 'translations');

        foreach (static::defaultDefinitions() as $definition) {
            $attributes = [
                'description' => $definition['description'],
                'fee' => $definition['fee'],
                'is_active' => $definition['is_active'],
            ];

            if ($hasSlug) {
                $attributes['slug'] = $definition['slug'];
            }
            if ($hasTranslations) {
                $attributes['translations'] = $definition['translations'];
            }

            $docType = static::query()->where('name', $definition['name'])->first();
            if (! $docType) {
                $docType = static::create(array_merge(['name' => $definition['name']], $attributes));
            } elseif (
                ($hasSlug && empty($docType->slug))
                || ($hasTranslations && (empty($docType->translations) || ! isset($docType->translations['sr_Cyrl'])))
                || ($docType->name === 'Državljanstvo Republike Srbije' && ! str_contains((string) $docType->description, 'eUprav'))
            ) {
                $docType->update($attributes);
            }

            if (Schema::hasTable('required_documents')) {
                static::seedRequiredDocumentsFor($docType);
            }
        }
    }

    public static function seedRequiredDocumentsFor(self $docType): void
    {
        if ($docType->name === 'Pasoš') {
            static::seedPassportRequiredDocuments($docType);
        } elseif ($docType->name === 'Vozačka dozvola') {
            static::seedDriverLicenseRequiredDocuments($docType);
        } elseif ($docType->name === 'Lična karta') {
            static::seedIdCardRequiredDocuments($docType);
        } elseif ($docType->name === 'Državljanstvo Republike Srbije') {
            static::seedCitizenshipRequiredDocuments($docType);
        }
    }

    public static function seedPassportRequiredDocuments(self $passport): void
    {
        $passportDocs = [
            [
                'name' => 'Važeća lična karta Republike Srbije',
                'description' => 'Original na uvid prilikom dolaska u policijsku stanicu.',
                'is_required' => true,
            ],
            [
                'name' => 'Prethodni pasoš',
                'description' => 'Na uvid i poništavanje ukoliko ste ranije posedovali putnu ispravu.',
                'is_required' => false,
            ],
            [
                'name' => 'Dokaz o uplati republičke administrativne takse',
                'description' => 'Automatski evidentirano ako je uplata izvršena online putem portala.',
                'is_required' => true,
            ],
        ];

        foreach ($passportDocs as $doc) {
            RequiredDocument::updateOrCreate(
                [
                    'document_type_id' => $passport->id,
                    'name' => $doc['name'],
                ],
                [
                    'description' => $doc['description'],
                    'is_required' => $doc['is_required'],
                ]
            );
        }
    }

    public static function seedCitizenshipRequiredDocuments(self $citizenship): void
    {
        $docs = [
            [
                'name' => 'Dokumenti izdati putem portala eUprava',
                'description' => 'Izvod iz matične knjige rođenih i prateća dokumentacija izdata iz eUprave (elektronski potpisani PDF ili na uvid u policijskoj stanici).',
                'is_required' => true,
            ],
            [
                'name' => 'Važeća lična karta Republike Srbije',
                'description' => 'Original na uvid prilikom dolaska u policijsku stanicu.',
                'is_required' => true,
            ],
            [
                'name' => 'Dokaz o uplati republičke administrativne takse',
                'description' => 'Automatski evidentirano ako je uplata izvršena online putem portala.',
                'is_required' => true,
            ],
        ];

        foreach ($docs as $doc) {
            RequiredDocument::updateOrCreate(
                [
                    'document_type_id' => $citizenship->id,
                    'name' => $doc['name'],
                ],
                [
                    'description' => $doc['description'],
                    'is_required' => $doc['is_required'],
                ]
            );
        }
    }

    public static function seedDriverLicenseRequiredDocuments(self $driverLicense): void
    {
        $docs = [
            [
                'name' => 'Potvrda o položenom vozačkom ispitu',
                'description' => 'Elektronska kopija u PDF/JPG formatu i original na uvid prilikom fizičkog dolaska u MUP.',
                'is_required' => true,
            ],
            [
                'name' => 'Potvrda o položenoj prvoj pomoći',
                'description' => 'Sertifikat Crvenog krsta ili ovlašćene ustanove o završenoj obuci prve pomoći.',
                'is_required' => true,
            ],
            [
                'name' => 'Važeće lekarsko uverenje',
                'description' => 'Lekarsko uverenje o zdravstvenoj sposobnosti za upravljanje motornim vozilom (ne starije od 6 meseci).',
                'is_required' => true,
            ],
        ];

        foreach ($docs as $doc) {
            RequiredDocument::updateOrCreate(
                [
                    'document_type_id' => $driverLicense->id,
                    'name' => $doc['name'],
                ],
                [
                    'description' => $doc['description'],
                    'is_required' => $doc['is_required'],
                ]
            );
        }
    }

    public static function seedIdCardRequiredDocuments(self $idCard): void
    {
        $docs = [
            [
                'name' => 'Izvod iz matične knjige rođenih / Prethodna lična karta',
                'description' => 'Original na uvid na šalteru policijske stanice.',
                'is_required' => true,
            ],
            [
                'name' => 'Dokaz o uplati takse za ličnu kartu',
                'description' => 'Automatski evidentirano ako je uplata izvršena online karticom.',
                'is_required' => true,
            ],
        ];

        foreach ($docs as $doc) {
            RequiredDocument::updateOrCreate(
                [
                    'document_type_id' => $idCard->id,
                    'name' => $doc['name'],
                ],
                [
                    'description' => $doc['description'],
                    'is_required' => $doc['is_required'],
                ]
            );
        }
    }
}
