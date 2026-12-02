<?php

namespace App\Http\Controllers\Laboran;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    private function checkRole(): void
    {
        abort_unless(auth()->user()->role === 'laboran', 403);
    }

    public function index()
    {
        $this->checkRole();

        $items = Item::latest()->paginate(10);

        return view('laboran.items.index', compact('items'));
    }

    public function create()
    {
        $this->checkRole();

        return view('laboran.items.form');
    }

    public function store(Request $request)
    {
        $this->checkRole();

        $data = $request->validate([
            'code' => 'required|string|max:50|unique:items,code',
            'name' => 'required|string|max:255',
            'category' => 'required|in:Jaringan,Komputer,Multimedia,IoT',
            'total_stock' => 'required|integer|min:0',
            'available_stock' => 'required|integer|min:0',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat,maintenance',
            'description' => 'nullable|string',
        ]);

        if ($data['available_stock'] > $data['total_stock']) {
            return back()
                ->withErrors([
                    'available_stock' => 'Stok tersedia tidak boleh melebihi total stok.',
                ])
                ->withInput();
        }

        Item::create($data);

        return redirect()
            ->route('laboran.items.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        $this->checkRole();

        return view('laboran.items.form', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $this->checkRole();

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('items', 'code')->ignore($item->id),
            ],
            'name' => 'required|string|max:255',
            'category' => 'required|in:Jaringan,Komputer,Multimedia,IoT',
            'total_stock' => 'required|integer|min:0',
            'available_stock' => 'required|integer|min:0',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat,maintenance',
            'description' => 'nullable|string',
        ]);

        if ($data['available_stock'] > $data['total_stock']) {
            return back()
                ->withErrors([
                    'available_stock' => 'Stok tersedia tidak boleh melebihi total stok.',
                ])
                ->withInput();
        }

        $item->update($data);

        return redirect()
            ->route('laboran.items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $this->checkRole();

        if (Loan::where('item_id', $item->id)->exists()) {
            return back()->withErrors([
                'item' => 'Barang tidak dapat dihapus karena memiliki riwayat peminjaman.',
            ]);
        }

        $item->delete();

        return redirect()
            ->route('laboran.items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}