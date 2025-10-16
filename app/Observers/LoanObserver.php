<?php

namespace App\Observers;

use App\Models\Loan;

class LoanObserver
{

    public function creating(Loan $loan): void
    {
        // Automatically set the status to 'pending' when a loan is created
        $loan->status = 'pending';
    }
    /**
     * Handle the Loan "created" event.
     */
    public function created(Loan $loan): void
    {
        //mengurangi jumlah item pada saat peminjaman
        // $item = $loan->item;
        // if ($item && $loan->jumlah > 0) {
        //     $item->jumlah -= $loan->jumlah;
        //     $item->save();
        // }
    }

    /**
     * Handle the Loan "updated" event.
     */
    public function updated(Loan $loan): void
    {
        //
    }

    /**
     * Handle the Loan "deleted" event.
     */
    public function deleted(Loan $loan): void
    {
        //
    }

    /**
     * Handle the Loan "restored" event.
     */
    public function restored(Loan $loan): void
    {
        //
    }

    /**
     * Handle the Loan "force deleted" event.
     */
    public function forceDeleted(Loan $loan): void
    {
        //
    }
}
