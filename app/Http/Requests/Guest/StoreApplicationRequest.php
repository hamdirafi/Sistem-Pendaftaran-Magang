<?php

namespace App\Http\Requests\Guest;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isGuest() ?? false;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'internship_vacancy_id' => ['required', 'integer', 'exists:internship_vacancies,id'],
            'applicant_name' => ['required', 'string', 'max:120'],
            'applicant_email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'university' => ['required', 'string', 'max:160'],
            'major' => ['required', 'string', 'max:120'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
            'motivation' => ['required', 'string', 'min:20', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'internship_vacancy_id.required' => 'Pilih lowongan magang terlebih dahulu.',
            'applicant_name.required' => 'Nama lengkap pelamar wajib diisi.',
            'applicant_email.required' => 'Email pelamar wajib diisi.',
            'phone.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'university.required' => 'Asal universitas/instansi wajib diisi.',
            'major.required' => 'Program studi/jurusan wajib diisi.',
            'semester.required' => 'Semester saat ini wajib diisi.',
            'portfolio_url.url' => 'URL portofolio harus diawali http:// atau https://.',
            'motivation.required' => 'Motivasi pendaftaran wajib diisi.',
            'motivation.min' => 'Motivasi pendaftaran minimal 20 karakter.',
        ];
    }
}
