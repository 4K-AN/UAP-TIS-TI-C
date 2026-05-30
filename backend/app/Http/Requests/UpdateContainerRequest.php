<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateContainerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $containerId = $this->route('id');

        $rules = [
            'container_code' => "sometimes|string|unique:containers,container_code,{$containerId}|max:50",
            'type' => 'sometimes|in:limbah_cair,limbah_padat,limbah_gas',
            'capacity' => 'sometimes|numeric|min:1',
            'current_fill_level' => 'sometimes|numeric|min:0',
            'location' => 'sometimes|string|max:255',
            'status' => 'sometimes|in:Active,Maintenance,Archived,Full',
            'last_maintenance_date' => 'nullable|date',
        ];

        if ($this->input('status') === 'Full') {
            $rules['current_fill_level'] = 'required|numeric|min:0';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'container_code.unique' => 'Kode kontainer sudah digunakan.',
            'type.in' => 'Tipe limbah harus salah satu dari: limbah_cair, limbah_padat, limbah_gas.',
            'capacity.min' => 'Kapasitas minimal adalah 1.',
            'status.in' => 'Status harus salah satu dari: Active, Maintenance, Archived, Full.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors(),
        ], 422));
    }
}
