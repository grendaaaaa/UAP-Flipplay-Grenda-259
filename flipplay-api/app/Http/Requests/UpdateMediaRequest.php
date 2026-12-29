<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Aturan validasi update media (judul unik selain dirinya sendiri)
    public function rules(): array
    {
        $mediaId = $this->route('medium') ?? $this->route('media');
        if (is_object($mediaId)) {
            $mediaId = $mediaId->id;
        }

        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($mediaId),
            ],
            'type' => 'sometimes|required|string|in:Movie,Series,Anime,Podcast,Music,Book',
            'genre' => 'sometimes|required|string|max:100',
            'release_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'duration_minutes' => 'nullable|integer|min:1',
            'rating' => 'nullable|numeric|min:0|max:10',
            'description' => 'nullable|string',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    // Pesan error validasi
    public function messages(): array
    {
        return [
            'title.required' => 'Judul media tidak boleh kosong.',
            'title.unique' => 'Judul media sudah digunakan oleh media lain.',
            'type.in' => 'Tipe media harus berupa Movie, Series, Anime, Podcast, Music, atau Book.',
            'cover.image' => 'File cover harus berupa gambar.',
            'cover.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'cover.max' => 'Ukuran file cover maksimal 2MB.',
        ];
    }

    // Format respon JSON jika validasi gagal (HTTP 422)
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi gagal.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
