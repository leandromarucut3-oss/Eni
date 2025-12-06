<?php

namespace App\Http\Controllers\Admin;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReceiptController extends \App\Http\Controllers\Controller
{
    /**
     * Display all receipts with filters and search
     */
    public function index(Request $request)
    {
        $query = Transaction::query()
            ->whereNotNull('receipt_path')
            ->with('user')
            ->latest('receipt_uploaded_at');

        // Search by user email or name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $transactions = $query->paginate(15);

        return view('admin.receipts.index', compact('transactions'));
    }
}
