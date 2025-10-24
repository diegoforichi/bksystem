<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Config;

class ValidDatabaseConnection implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (! is_string($value)) {
            $fail(__('El :attribute debe ser un nombre de conexión válido.'));

            return;
        }

        $connections = array_keys(Config::get('database.connections', []));

        if (! in_array($value, $connections, true)) {
            $fail(__('La conexión :value no está configurada.', ['value' => $value]));
        }
    }
}
