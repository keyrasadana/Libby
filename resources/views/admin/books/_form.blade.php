@php
$isEdit = $book !== null;
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Judul Buku *</label>
        <input type="text" name="title" class="form-control-libby"
            value="{{ old('title', $book->title ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Penulis *</label>
        <input type="text" name="author" class="form-control-libby"
            value="{{ old('author', $book->author ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Kategori *</label>
        <select name="genre" class="form-select-libby" required>
            <option value="">— Pilih Kategori —</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->name }}" @selected(old('genre', $book->genre ?? '') === $cat->name)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Harga (Rp) *</label>
        <input type="number" name="price" class="form-control-libby" min="0" step="100"
            value="{{ old('price', $book->price ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Stok *</label>
        <input type="number" name="stock" class="form-control-libby" min="0"
            value="{{ old('stock', $book->stock ?? 0) }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Tanggal Terbit</label>
        <input type="text" name="published_at" class="form-control-libby" placeholder="2024 atau 2024-05-10"
            value="{{ old('published_at', $book->published_at ?? '') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" class="form-control-libby"
            value="{{ old('isbn', $book->isbn ?? '') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Penerbit</label>
        <input type="text" name="publisher" class="form-control-libby"
            value="{{ old('publisher', $book->publisher ?? '') }}">
    </div>

    <div class="col-12">
        <label class="form-label">Sinopsis / Deskripsi *</label>
        <textarea name="description" class="form-control-libby" rows="5" required>{{ old('description', $book->description ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Cover Buku (JPG/PNG/WebP, maks 2MB)</label>
        @if($isEdit && $book->image)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $book->image) }}" class="thumb"
                style="width: 80px; height: 106px;">
            <small class="text-grey d-block mt-1">Cover saat ini. Upload baru untuk mengganti.</small>
        </div>
        @endif
        <input type="file" name="image" class="form-control-libby" accept="image/*">
    </div>
</div>
