<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Category;

class TransactionController extends Controller
{
    // READ: Menampilkan daftar transaksi
    public function index()
    {
        $transactions = Transaction::with('category')
            ->where('user_id', auth()->id())
            ->latest('transaction_date')
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    // CREATE: Menampilkan form tambah transaksi
    public function create()
    {
        $categories = Category::where('user_id', auth()->id())->get();

        return view('transactions.create', compact('categories'));
    }

    // CREATE: Menyimpan transaksi baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:income,expense',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $category = Category::where('id', $data['category_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($category->type !== $data['type']) {
            return back()->withErrors([
                'category_id' => 'Jenis kategori tidak sesuai dengan transaksi.'
            ])->withInput();
        }

        $data['user_id'] = auth()->id();

        Transaction::create($data);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // UPDATE: Menampilkan form edit transaksi
    public function edit(string $id)
    {
        $transaction = Transaction::where('user_id', auth()->id())
            ->findOrFail($id);

        $categories = Category::where('user_id', auth()->id())->get();

        return view('transactions.edit', compact(
            'transaction',
            'categories'
        ));
    }

    // UPDATE: Menyimpan perubahan transaksi
    public function update(Request $request, string $id)
    {
        $transaction = Transaction::where('user_id', auth()->id())
            ->findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:income,expense',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $category = Category::where('id', $data['category_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($category->type !== $data['type']) {
            return back()->withErrors([
                'category_id' => 'Jenis kategori tidak sesuai dengan transaksi.'
            ])->withInput();
        }

        $transaction->update($data);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    // DELETE: Menghapus transaksi
    public function destroy(string $id)
    {
        $transaction = Transaction::where('user_id', auth()->id())
            ->findOrFail($id);

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
