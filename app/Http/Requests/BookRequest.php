<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) ($this->user()?->is_admin ?? false);      
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $bookId = $this->route('book')?->id;

        return [
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'genre'       => 'required|string|max:100',
            'description' => 'required|string|max:5000',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
'published_at'        => 'nullable|string|max:20',
            'isbn'        => 'nullable|string|max:20|unique:books,isbn' . ($bookId ? ",$bookId" : ''),
            'publisher'   => 'nullable|string|max:255',
            'stock'       => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Judul buku wajib diisi.',
            'author.required'      => 'Penulis wajib diisi.',
            'genre.required'       => 'Kategori wajib dipilih.',
            'description.required' => 'Sinopsis wajib diisi.',
            'price.required'       => 'Harga wajib diisi.',
            'image.image'          => 'File harus berupa gambar.',
            'image.max'            => 'Ukuran gambar maksimal 2MB.',
            'isbn.unique'          => 'ISBN sudah digunakan buku lain.',
            'stock.required'       => 'Stok wajib diisi.',
        ];
    }
}
