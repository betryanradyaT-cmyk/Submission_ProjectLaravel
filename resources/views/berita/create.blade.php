<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], textarea, select { width: 100%; max-width: 450px; padding: 8px; }
        .error { color: red; font-size: 14px; }
        button { padding: 8px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Tambah Berita</h2>

    <form action="/berita" method="POST">
        @csrf

        <div class="form-group">
            <label for="judul_berita">Judul Berita</label>
            <input type="text" id="judul_berita" name="judul_berita" value="{{ old('judul_berita') }}">
            @error('judul_berita')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="isi_berita">Isi Berita</label>
            <textarea id="isi_berita" name="isi_berita" rows="6">{{ old('isi_berita') }}</textarea>
            @error('isi_berita')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="kategori_berita">Kategori Berita</label>
            <select id="kategori_berita" name="kategori_berita">
                <option value="">-- Pilih Kategori --</option>
                <option value="Politik"    {{ old('kategori_berita') == 'Politik' ? 'selected' : '' }}>Politik</option>
                <option value="Ekonomi"    {{ old('kategori_berita') == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                <option value="Olahraga"   {{ old('kategori_berita') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                <option value="Teknologi"  {{ old('kategori_berita') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                <option value="Pendidikan" {{ old('kategori_berita') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
            </select>
            @error('kategori_berita')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="/berita">Kembali</a>
    </form>
</body>
</html>