<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'phone' => ['required', 'string', 'min:6', 'max:40', 'regex:/^[0-9+\-\s().]+$/'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'service_interest' => ['nullable', 'string', 'max:150'],
            'project_brief' => ['required', 'string', 'max:3000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,xls,xlsx,dwg,zip,jpg,jpeg,png', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'phone.min' => 'Nomor HP / WhatsApp minimal 6 digit.',
            'phone.regex' => 'Format nomor HP / WhatsApp tidak valid.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'service_id.exists' => 'Jenis pelayanan konstruksi yang dipilih tidak ditemukan.',
            'project_brief.required' => 'Uraian singkat proyek wajib diisi.',
            'attachment.mimes' => 'Lampiran harus berformat PDF, XLS/XLSX, DWG, ZIP, JPG, atau PNG.',
            'attachment.max' => 'Ukuran file lampiran maksimal 10 MB.',
        ];
    }
}
