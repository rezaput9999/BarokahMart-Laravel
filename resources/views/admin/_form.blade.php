
@php
    $p = $product ?? null;
    $gambarSaatIni = $p?->gambar;
@endphp

<div class="space-y-4 max-w-xl bg-white border rounded-xl p-6">

    {{-- Kategori --}}
    <div>
        <label class="font-semibold block mb-1" for="category_id">
            Kategori
        </label>

        <select id="category_id" name="category_id"
                class="w-full rounded-lg border-gray-300" required>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}"
                    @selected(old('category_id', $p?->category_id) == $c->id)>
                    {{ $c->nama }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Nama Produk --}}
    <div>
        <label class="font-semibold block mb-1" for="nama">
            Nama produk
        </label>

        <input id="nama" name="nama" type="text"
               value="{{ old('nama', $p?->nama ?? '') }}"
               class="w-full rounded-lg border-gray-300" required>
    </div>

    {{-- Deskripsi --}}
    <div>
        <label class="font-semibold block mb-1" for="deskripsi">
            Deskripsi
        </label>

        <textarea id="deskripsi" name="deskripsi" rows="3"
                  class="w-full rounded-lg border-gray-300">{{ old('deskripsi', $p?->deskripsi ?? '') }}</textarea>
    </div>

    {{-- Harga Beli, Harga Jual, dan Stok --}}
    <div class="grid grid-cols-2 gap-4">

        {{-- Harga Beli --}}
        <div>
            <label class="font-semibold block mb-1" for="harga_beli">
                Harga Beli (Rp)
            </label>

            <input id="harga_beli"
                   type="number"
                   min="0"
                   step="1"
                   name="harga_beli"
                   value="{{ old('harga_beli', $p?->harga_beli ?? 0) }}"
                   placeholder="Contoh: 6000"
                   class="w-full rounded-lg border-gray-300"
                   required>

            <p class="text-xs text-gray-500 mt-1">
                Contoh: Rp6.000 isi 6000
            </p>
        </div>

        {{-- Harga Jual --}}
        <div>
            <label class="font-semibold block mb-1" for="harga">
                Harga Jual (Rp)
            </label>

            <input id="harga"
                   type="number"
                   min="0"
                   step="1"
                   name="harga"
                   value="{{ old('harga', $p?->harga ?? 0) }}"
                   placeholder="Contoh: 10000"
                   class="w-full rounded-lg border-gray-300"
                   required>

            <p class="text-xs text-gray-500 mt-1">
                Contoh: Rp10.000 isi 10000
            </p>
        </div>

        {{-- Stok --}}
        <div>
            <label class="font-semibold block mb-1" for="stok">
                Stok
            </label>

            <input id="stok"
                   type="number"
                   min="0"
                   name="stok"
                   value="{{ old('stok', $p?->stok ?? 0) }}"
                   class="w-full rounded-lg border-gray-300"
                   required>
        </div>

    </div>

    {{-- Diskon --}}
    <div class="border-t pt-4">
        <h3 class="font-semibold mb-2">Diskon (opsional)</h3>

        <div class="grid grid-cols-3 gap-4">

            {{-- Persen --}}
            <div>
                <label class="text-sm block mb-1" for="diskon_persen">Diskon (%)</label>
                <input id="diskon_persen" type="number" min="1" max="90" step="1"
                    name="diskon_persen"
                    value="{{ old('diskon_persen', $p?->diskon_persen) }}"
                    placeholder="Contoh: 20"
                    class="w-full rounded-lg border-gray-300">
                @error('diskon_persen')
                    <p class="text-sm text-red-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Mulai --}}
            <div>
                <label class="text-sm block mb-1" for="diskon_mulai">Mulai</label>
                <input id="diskon_mulai" type="datetime-local"
                    name="diskon_mulai"
                    value="{{ old('diskon_mulai', $p?->diskon_mulai?->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded-lg border-gray-300">
            </div>

            {{-- Selesai --}}
            <div>
                <label class="text-sm block mb-1" for="diskon_selesai">Berakhir</label>
                <input id="diskon_selesai" type="datetime-local"
                    name="diskon_selesai"
                    value="{{ old('diskon_selesai', $p?->diskon_selesai?->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded-lg border-gray-300">
                @error('diskon_selesai')
                    <p class="text-sm text-red-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <p class="text-xs text-gray-500 mt-1">
            Kosongkan Mulai/Berakhir kalau diskon berlaku terus. Kosongkan Diskon (%) untuk menghapus diskon.
        </p>
    </div>

    {{-- Gambar Produk --}}
    <div>
        <label class="font-semibold block mb-1" for="gambar">
            Gambar produk (JPG, PNG, WEBP, maks 2 MB)
        </label>

        <img id="preview"
             alt="Pratinjau gambar produk"
             src="{{ $gambarSaatIni ? asset('storage/' . $gambarSaatIni) : '' }}"
             class="h-40 w-40 object-cover rounded-lg border mb-3 {{ $gambarSaatIni ? '' : 'hidden' }}">

        <input id="gambar"
               type="file"
               name="gambar"
               accept="image/png,image/jpeg,image/webp">

        @error('gambar')
            <p class="text-sm text-red-700 mt-1">{{ $message }}</p>
        @enderror

        @if ($gambarSaatIni)
            <label class="flex items-center gap-2 text-sm mt-2">
                <input type="checkbox"
                       name="hapus_gambar"
                       value="1"
                       class="rounded border-gray-300">
                Hapus gambar saat ini
            </label>
        @endif
    </div>

    {{-- Tombol Simpan --}}
    <button type="submit"
            class="bg-green-700 hover:bg-green-800 text-white font-semibold rounded-lg px-6 py-2.5">
        Simpan
    </button>

</div>

{{-- Preview Gambar --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputGambar = document.getElementById('gambar');
    const preview = document.getElementById('preview');

    if (inputGambar && preview) {
        inputGambar.addEventListener('change', function (e) {
            const file = e.target.files[0];

            if (!file) return;

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });
    }
});
</script>
