<?php

namespace App\Http\Requests;

use App\Rules\SafeDirectoryPath;
use App\Rules\ValidDatabaseConnection;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBackupConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'directory_path' => ['sometimes', 'required', 'string', 'max:500', new SafeDirectoryPath],
            'database_connection' => ['nullable', new ValidDatabaseConnection],
            'exclude_patterns' => ['nullable'],
            'is_active' => ['boolean'],
        ];
    }
}
