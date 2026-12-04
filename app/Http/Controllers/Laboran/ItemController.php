<?php

namespace App\Http\Controllers\Laboran;

use App\Services\ActivityLogger;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::latest()->paginate(10);

        return view('laboran.items.index', compact('items'));
    }

    public function create()
    {
        return view('laboran.items.form');
    }

    public function store(Request $request)
    {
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

        $item = Item::create($data);

        ActivityLogger::log('CREATE_ITEM', 'Tambah barang ' . $item->code);

        return redirect()
            ->route('laboran.items.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        return view('laboran.items.form', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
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

        ActivityLogger::log('UPDATE_ITEM', 'Ubah barang ' . $item->code);

        return redirect()
            ->route('laboran.items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        if (Loan::where('item_id', $item->id)->exists()) {
            return back()->withErrors([
                'item' => 'Barang tidak dapat dihapus karena memiliki riwayat peminjaman.',
            ]);
        }

        $item->delete();

        ActivityLogger::log('DELETE_ITEM', 'Hapus barang ' . $item->code);

        return redirect()
            ->route('laboran.items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}