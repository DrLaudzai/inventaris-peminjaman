<x-filament::page>
    <div class="space-y-6">
        {{-- 🔹 Form detail barang --}}
        {{ $this->form }}

        <hr class="my-4">

        {{-- 🔹 Tabel histori peminjaman --}}
        {{ $this->table }}
    </div>
</x-filament::page>
