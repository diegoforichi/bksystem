<?php

namespace App\Http\Requests;

use App\Rules\SafeDirectoryPath;
use Illuminate\Foundation\Http\FormRequest;

class StoreBackupConfigRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'directory_path' => ['required', 'string', 'max:500', new SafeDirectoryPath],
            // ocultamos estos campos en UI, pero si llegan los ignoramos:
            'database_connection' => ['nullable'],
            'exclude_patterns' => ['nullable'],
            'is_active' => ['boolean'],
        ];
    }
}
