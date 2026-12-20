<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::latest('tanggal')->latest()->paginate(10);

        $totalPengeluaran = Expense::sum('jumlah');

        return view('admin.expenses.index', compact(
            'expenses',
            'totalPengeluaran'
        ));
    }

    public function create()
    {
        return view('admin.expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        Expense::create($validated);

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Biaya operasional berhasil ditambahkan.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('admin.expenses.index')
            ->with('success', 'Biaya operasional berhasil dihapus.');
    }
}
