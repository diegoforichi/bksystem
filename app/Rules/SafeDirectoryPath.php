<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\File;

class SafeDirectoryPath implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail(__('El :attribute no es válido.'));

            return;
        }

        $normalizedPath = realpath($value);

        if ($normalizedPath === false) {
            $fail(__('El :attribute no existe en el servidor.'));

            return;
        }

        if (! File::isDirectory($normalizedPath)) {
            $fail(__('El :attribute debe ser un directorio válido.'));

            return;
        }

        $allowedBases = config('backup.allowed_base_paths', []);

        if (empty($allowedBases)) {
            $fail(__('No hay rutas base permitidas configuradas.'));

            return;
        }

        $isAllowed = collect($allowedBases)
            ->map(fn (string $path): string => rtrim(realpath($path) ?: '', DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)
            ->filter()
            ->contains(fn (string $base): bool => str_starts_with($normalizedPath.DIRECTORY_SEPARATOR, $base));

        if (! $isAllowed) {
            $fail(__('El :attribute no está dentro de las rutas permitidas.'));
        }
    }
}
