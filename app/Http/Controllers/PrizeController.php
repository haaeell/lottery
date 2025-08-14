<?php

namespace App\Http\Controllers;

use App\Models\Prize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class PrizeController extends Controller
{
    public function index()
    {
        return view('prizes.index', ['prizes' => Prize::all()]);
    }

    public function data()
    {
        $prizes = Prize::query()->orderByRaw('CAST(number AS INTEGER) ASC');

        return DataTables::of($prizes)
            ->addIndexColumn()
            ->addColumn('image', function ($prize) {
                return $prize->image ? '<img src="' . asset('storage/' . $prize->image) . '" class="img-thumbnail w-50 img rounded">' : 'No Image';
            })
            ->addColumn('action', function ($prize) {
                return '
                    <button class="text-yellow-500 btnEdit" data-id="' . $prize->id . '">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <button class="text-red-500 btnDelete" data-id="' . $prize->id . '">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                ';
            })
            ->rawColumns(['image', 'action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'quantity' => 'required|integer|min:0',
        ]);

        $data = [
            'name' => $request->name,
            'quantity' => $request->quantity,
            'number' => $request->number
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('prizes', 'public');
        }

        Prize::create($data);

        return response()->json(['message' => 'Prize created successfully']);
    }

    public function edit(Prize $prize)
    {
        return response()->json($prize);
    }

    public function update(Request $request, Prize $prize)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'quantity' => 'required|integer|min:0',
        ]);

        $data = [
            'name' => $request->name,
            'quantity' => $request->quantity,
            'number' => $request->number
        ];

        if ($request->hasFile('image')) {
            if ($prize->image) {
                Storage::disk('public')->delete($prize->image);
            }
            $data['image'] = $request->file('image')->store('prizes', 'public');
        }

        $prize->update($data);

        return response()->json(['message' => 'Prize updated successfully']);
    }

    public function destroy(Prize $prize)
    {
        if ($prize->image) {
            Storage::disk('public')->delete($prize->image);
        }
        $prize->delete();
        return response()->json(['message' => 'Prize deleted successfully']);
    }

    public function getPrizes()
    {
        $prizes =  Prize::where('quantity', '>', 0)->get();

        return response()->json($prizes);
    }
}
