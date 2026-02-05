<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display all items
     */
    public function index()
    {
        // Load all items with their student info
        $items = Item::with('student')->orderBy('created_at', 'desc')->get();

        return view('admin.items', compact('items'));
    }

    /**
     * Update item status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:registered,lost,found,returned'
        ]);

        $item = Item::findOrFail($id);
        $item->status = $request->status;
        $item->save();

        return back()->with('success', 'Item status updated successfully!');
    }
}
