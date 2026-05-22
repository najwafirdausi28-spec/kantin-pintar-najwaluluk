<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Edit Menu</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            min-height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            padding: 2rem;
        }
        
        .form-container { 
            background: white; 
            padding: 2.5rem; 
            border-radius: 16px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3); 
            width: 100%; 
            max-width: 500px;
        }
        
        .form-header { 
            margin-bottom: 2rem; 
            text-align: center;
        }
        
        .form-header h2 { 
            font-size: 28px;
            color: #667eea; 
            margin-bottom: 0.5rem;
        }
        
        .form-header p {
            color: #999;
            font-size: 14px;
        }
        
        .form-group { 
            margin-bottom: 1.5rem;
        }
        
        label { 
            display: block; 
            margin-bottom: 0.8rem; 
            font-size: 14px; 
            font-weight: 600; 
            color: #333;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
        }
        
        .file-input-label {
            display: inline-block;
            padding: 12px 16px;
            background: #f0f0f0;
            border: 2px dashed #667eea;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            width: 100%;
            transition: 0.3s;
            color: #667eea;
            font-weight: 600;
        }
        
        .file-input-label:hover {
            background: #e6e6ff;
        }
        
        input[type="file"] {
            display: none;
        }
        
        .preview-image {
            margin-top: 1rem;
            max-width: 100%;
            max-height: 300px;
            border-radius: 8px;
        }
        
        .current-image {
            margin-top: 1rem;
            padding: 1rem;
            background: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        
        .current-image h4 {
            margin: 0 0 0.5rem 0;
            font-size: 13px;
            color: #666;
        }
        
        .current-image img {
            max-width: 100%;
            max-height: 250px;
            border-radius: 6px;
        }
        
        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .btn-submit, .btn-batal {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-batal {
            background: #f0f0f0;
            color: #333;
        }
        
        .btn-batal:hover {
            background: #e0e0e0;
        }
        
        .error-message {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 14px;
        }
        
        .error {
            color: #d32f2f;
            font-size: 12px;
            margin-top: 0.3rem;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h2>✏️ Edit Menu</h2>
            <p>Perbarui informasi menu</p>
        </div>

        @if ($errors->any())
            <div class="error-message">
                <strong>Oops!</strong> Ada kesalahan saat mengubah data.
                <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/menu/update/{{ $menu->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Nama Menu <span style="color: #d32f2f;">*</span></label>
                <input type="text" name="nama_menu" value="{{ $menu->nama_menu }}" required>
                @error('nama_menu')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Kategori <span style="color: #d32f2f;">*</span></label>
                <select name="kategori" required>
                    <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>🍕 Makanan</option>
                    <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>🥤 Minuman</option>
                    <option value="Cemilan" {{ $menu->kategori == 'Cemilan' ? 'selected' : '' }}>🍿 Cemilan</option>
                </select>
                @error('kategori')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga Satuan (Rp) <span style="color: #d32f2f;">*</span></label>
                <input type="number" name="harga" value="{{ $menu->harga }}" min="0" required>
                @error('harga')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi (Opsional)</label>
                <textarea name="deskripsi">{{ $menu->deskripsi }}</textarea>
                @error('deskripsi')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Foto Menu (Opsional)</label>
                
                @if($menu->gambar && file_exists(public_path($menu->gambar)))
                    <div class="current-image">
                        <h4>Foto Saat Ini:</h4>
                        <img src="/{{ $menu->gambar }}" alt="{{ $menu->nama_menu }}">
                    </div>
                @endif
                
                <div class="file-input-wrapper" style="margin-top: 1rem;">
                    <label for="gambar" class="file-input-label">📸 Klik untuk ganti foto menu</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                </div>
                <img id="preview" class="preview-image" alt="Preview" style="display: none;">
                @error('gambar')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="button-group">
                <button type="submit" class="btn-submit">✓ Perbarui</button>
                <a href="/menu" class="btn-batal" style="text-decoration: none; display: flex; align-items: center; justify-content: center;">← Batal</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('gambar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('preview');
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>