<?php

namespace App\Filament\Resources\LoanResource\Pages;

use App\Filament\Resources\LoanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Loan;


class CreateLoan extends CreateRecord
{
    protected static string $resource = LoanResource::class;

    protected function getRedirectUrl(): string
{
    return $this->getResource()::getUrl('index');
}

    protected function mutateFormDataBeforceCreate(array $data): array
    {
        // Automatically set the user_id to the currently authenticated user's ID
        $data['user_id'] = auth()->id();
        return $data;
    }

    // protected function canCreate(): bool
    // {
    // // Cek apakah masih ada item yang stoknya lebih dari 0
    // return Item::where('jumlah', '>', 0)->exists();
    // }

    protected function handleRecordCreation(array $data): Loan
    {
        $data = $this->form->getState();
        $userId = auth()->id();

        $loanDate   = $data['loan_date'];
        $returnDate = $data['return_date'] ?? null;
        $jumlah     = $data['jumlah'] ?? 1;
        $status     = 'pending';

        $lastLoan = null;

        foreach ((array) $data['item_id'] as $itemId) {
            $lastLoan = Loan::create([
                'user_id'     => $userId,
                'item_id'     => $itemId,
                'jumlah'      => $jumlah,
                'loan_date'   => $loanDate,
                'return_date' => $returnDate,
                'status'      => $status,
            ]);
        }

        return $lastLoan; // Wajib return Loan
    }
}


