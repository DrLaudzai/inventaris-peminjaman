<?php

namespace App\Filament\Resources\ItemResource\Pages;


use App\Filament\Resources\ItemResource;
use App\Models\Item;
use App\Models\Kode;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CreateItem extends CreateRecord
{
    protected static string $resource = ItemResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public function MutateFormDataBeforeCreate(array $data): array
    {
        // Ambil Nomor terbesar dari Kode
        $lastNumber = Item::where('kode_id', $data['kode_id'])
            ->selectRaw('MAX(CAST(kode AS UNSIGNED)) as max_number')
            ->value('max_number');

        // Tentukan nomor berikutnya
        $nextNumber = $lastNumber ? $lastNumber + 1 : 1;

        $nomor = str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $data['kode'] = $nomor;

        return $data;
    }
}
