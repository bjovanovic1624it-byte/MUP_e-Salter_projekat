<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class PoliceStation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'city',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Podrazumevane policijske stanice dostupne za zakazivanje termina.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaultDefinitions(): array
    {
        return [
            ['name' => 'PS Savski venac', 'address' => 'Savska 35', 'city' => 'Beograd', 'is_active' => true],
            ['name' => 'PS Novi Beograd', 'address' => 'Bulevar Mihajla Pupina 165', 'city' => 'Beograd', 'is_active' => true],
            ['name' => 'PS Stari grad', 'address' => 'Majke Jevrosime 33', 'city' => 'Beograd', 'is_active' => true],
            ['name' => 'PU Novi Sad', 'address' => 'Kralja Petra I 11', 'city' => 'Novi Sad', 'is_active' => true],
            ['name' => 'PU Subotica', 'address' => 'Segedinski put 45', 'city' => 'Subotica', 'is_active' => true],
            ['name' => 'PU Niš', 'address' => 'Nade Tomić 14', 'city' => 'Niš', 'is_active' => true],
        ];
    }

    /**
     * Popunjava podrazumevane policijske stanice ako tabela još uvek nema nijedan zapis.
     */
    public static function ensureDefaultsExist(): void
    {
        if (! Schema::hasTable('police_stations') || static::query()->count() > 0) {
            return;
        }

        foreach (static::defaultDefinitions() as $station) {
            static::firstOrCreate(
                ['name' => $station['name']],
                [
                    'address' => $station['address'],
                    'city' => $station['city'],
                    'is_active' => $station['is_active'],
                ]
            );
        }
    }
}
