<div style="max-width:800px;">
    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;border-radius:6px;margin-bottom:12px;">{{ session('success') }}</div>
    @endif

    <div style="background:white;padding:20px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.06);">
        <div style="margin-bottom:12px; font-weight:700; font-size:1.1rem;">{{ $productId ? 'Edit Produk' : 'Tambah Produk' }}</div>

        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" wire:model.defer="name" class="form-control" />
            @error('name') <div style="color:#d63031">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select wire:model="category_id" class="form-control">
                <option value="">-- Pilih Kategori --</option>
                @foreach($this->categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('category_id') <div style="color:#d63031">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Harga ($)</label>
            <input type="number" step="0.01" wire:model.defer="price" class="form-control" />
            @error('price') <div style="color:#d63031">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" wire:model.defer="stock" class="form-control" />
            @error('stock') <div style="color:#d63031">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea wire:model.defer="description" class="form-control" rows="6"></textarea>
            @error('description') <div style="color:#d63031">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Gambar Produk</label>
            @if($existingImage)
                <div style="margin-bottom:8px;"><img src="{{ asset('storage/' . $existingImage) }}" alt="" style="max-width:160px; border-radius:6px;"></div>
            @endif

            <div style="margin-bottom:8px;" id="preview-area">
                @if($image)
                    <div style="margin-bottom:8px;"><img src="{{ $image->temporaryUrl() }}" alt="Preview" style="max-width:160px; border-radius:6px;"></div>
                @endif
            </div>

            <input type="file" wire:model="image">

            <div style="margin-top:8px;">
                <div id="upload-progress" style="height:8px; background:#e5e7eb; border-radius:6px; overflow:hidden; display:none;">
                    <div id="upload-progress-bar" style="height:8px; background:linear-gradient(90deg,#667eea,#764ba2); width:0%"></div>
                </div>
                <div wire:loading wire:target="image" style="margin-top:6px;">Uploading...</div>
            </div>

            @error('image') <div style="color:#d63031">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex; gap:8px; margin-top:12px;">
            <button wire:click.prevent="save" class="btn btn-primary">{{ $productId ? 'Update Produk' : 'Tambah Produk' }}</button>
            <a href="{{ route('admin.products') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</div>

<script>
    // Listen for Livewire upload progress events
    if (window.Livewire) {
        Livewire.on('upload:progress', function(progress) {
            var container = document.getElementById('upload-progress');
            var bar = document.getElementById('upload-progress-bar');
            if (container && bar) {
                container.style.display = 'block';
                bar.style.width = progress.detail.percent + '%';
            }
        });

        Livewire.on('upload:finished', function() {
            var container = document.getElementById('upload-progress');
            var bar = document.getElementById('upload-progress-bar');
            if (container && bar) {
                bar.style.width = '100%';
                setTimeout(function(){ container.style.display = 'none'; bar.style.width = '0%'; }, 800);
            }
        });

        Livewire.on('upload:error', function() {
            var container = document.getElementById('upload-progress');
            var bar = document.getElementById('upload-progress-bar');
            if (container && bar) {
                bar.style.background = '#ff7675';
                setTimeout(function(){ container.style.display = 'none'; bar.style.width = '0%'; bar.style.background = '' ; }, 1200);
            }
        });
    }
</script>
