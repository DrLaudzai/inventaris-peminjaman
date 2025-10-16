<?php

// app/Http/Controllers/Api/LoanController.php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

    class LoanController extends Controller {
    public function store(Request $r){
        $loan = Loan::create([
        'item_id'=>$r->item_id,
        'borrower'=>$r->borrower,
        'status'=>'dipinjam',
        ]);
        return response()->json($loan,201);
    }
}
