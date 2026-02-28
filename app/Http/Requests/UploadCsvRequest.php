<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadCsvRequest extends FormRequest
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
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'], // 10MB max
        ];

        
    }

    public function messages(): array
    {
        return [
            'csv_file.required' => 'Please select a CSV file.',
            'csv_file.mimes' => 'The file must be a CSV or TXT.',
            'csv_file.max' => 'The file may not be greater than 10MB.',
        ];
    }
    
}
