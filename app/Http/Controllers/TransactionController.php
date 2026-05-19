<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Transaction::all()
        ]);
    }

    public function store(Request $request)
    {
        $transaction = Transaction::create([
            'customer_name' => $request->customer_name,
            'total' => $request->total
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil',
            'data' => $transaction
        ]);
    }
}