<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateMahasiswaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // TODO: Implementasi authorization sesuai role
        // return $this->user()->hasRole('admin');
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $currentYear = date('Y');
        $minYear = 2000;
        $mahasiswaId = $this->route('mahasiswa');

        return [
            'nim' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('mahasiswas', 'nim')->ignore($mahasiswaId),
                'regex:/^[A-Z0-9]+$/',
            ],
            'nama' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                'min:3',
            ],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:100',
                Rule::unique('mahasiswas', 'email')->ignore($mahasiswaId),
            ],
            'prodi' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],
            'angkatan' => [
                'sometimes',
                'required',
                'integer',
                'digits:4',
                "min:{$minYear}",
                "max:{$currentYear}",
            ],
            'status' => [
                'sometimes',
                'required',
                'in:aktif,cuti,lulus,dropout',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi',
            'nim.unique' => 'NIM sudah terdaftar',
            'nim.regex' => 'NIM hanya boleh berisi huruf besar dan angka',
            'nama.required' => 'Nama wajib diisi',
            'nama.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'prodi.required' => 'Program studi wajib diisi',
            'angkatan.required' => 'Angkatan wajib diisi',
            'angkatan.digits' => 'Angkatan harus 4 digit',
            'angkatan.min' => 'Angkatan tidak valid',
            'angkatan.max' => 'Angkatan tidak boleh melebihi tahun sekarang',
            'status.required' => 'Status wajib diisi',
            'status.in' => 'Status harus salah satu dari: aktif, cuti, lulus, dropout',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
