<?php

namespace App\Http\Requests\Concerns;

use Carbon\Carbon;

trait ParsesDmyDates
{
    protected function normalizeDmyDateField(string $field): void
    {
        $raw = trim((string) $this->input($field, ''));
        if ($raw === '') {
            return;
        }

        foreach (['d/m/Y H:i:s', 'd/m/Y H:i', 'd/m/Y', 'd.m.Y. H:i', 'd.m.Y H:i'] as $fmt) {
            try {
                $parsed = Carbon::createFromFormat($fmt, $raw);
                if ($parsed !== false) {
                    $this->merge([$field => $parsed->format('Y-m-d H:i:s')]);

                    return;
                }
            } catch (\Throwable) {
            }
        }
    }
}
