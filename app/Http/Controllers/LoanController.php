<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogger;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function laboranIndex()
    {
        $loans = Loan::with(['user', 'item'])
            ->latest()
            ->paginate(10);

        return view('laboran.loans', compact('loans'));
    }

    public function approve(Loan $loan)
    {
        $result = DB::transaction(function () use ($loan) {
            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'pending') {
                return false;
            }

            $item = Item::whereKey($loan->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                in_array($item->condition, ['rusak_berat', 'maintenance'], true)
                || $item->available_stock < $loan->quantity
            ) {
                return false;
            }

            $item->decrement('available_stock', $loan->quantity);

            $loan->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
            ]);

            return true;
        });

        if (!$result) {
            return back()->withErrors([
                'loan' => 'Peminjaman tidak dapat disetujui. Periksa status dan stok barang.',
            ]);
        }

        ActivityLogger::log('APPROVE_LOAN', 'Setujui peminjaman ID ' . $loan->id);

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function reject(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->withErrors([
                'loan' => 'Peminjaman sudah diproses.',
            ]);
        }

        $loan->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
        ]);

        ActivityLogger::log('REJECT_LOAN', 'Tolak peminjaman ID ' . $loan->id);

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function markReturned(Loan $loan)
    {
        $result = DB::transaction(function () use ($loan) {
            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'approved') {
                return false;
            }

            $item = Item::whereKey($loan->item_id)
                ->lockForUpdate()
                ->firstOrFail();

            $item->increment('available_stock', $loan->quantity);

            $loan->update([
                'status' => 'returned',
            ]);

            return true;
        });

        if (!$result) {
            return back()->withErrors([
                'loan' => 'Peminjaman tidak dapat ditandai sebagai dikembalikan.',
            ]);
        }

        ActivityLogger::log('RETURN_LOAN', 'Pengembalian peminjaman ID ' . $loan->id);

        return back()->with('success', 'Barang berhasil dikembalikan.');
    }

    public function penggunaStore(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
            'purpose' => 'required|string|max:1000',
        ]);

        $item = Item::findOrFail($data['item_id']);

        if (
            in_array($item->condition, ['rusak_berat', 'maintenance'], true)
            || $item->available_stock < $data['quantity']
        ) {
            return back()->withErrors([
                'quantity' => 'Barang tidak tersedia atau stok tidak mencukupi.',
            ])->withInput();
        }

        $loan = Loan::create([
            'user_id' => auth()->id(),
            'item_id' => $data['item_id'],
            'quantity' => $data['quantity'],
            'borrow_date' => $data['borrow_date'],
            'return_date' => $data['return_date'],
            'purpose' => $data['purpose'],
            'status' => 'pending',
        ]);

        ActivityLogger::log('CREATE_LOAN', 'Ajukan peminjaman ID ' . $loan->id . ' (barang ID ' . $loan->item_id . ', jumlah ' . $loan->quantity . ')');

        return redirect()
            ->route('pengguna.loans')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function penggunaIndex()
    {
        $loans = Loan::with('item')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pengguna.loans', compact('loans'));
    }
}