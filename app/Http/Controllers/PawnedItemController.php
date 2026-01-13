<?php

namespace App\Http\Controllers;

use App\Models\PawnedItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PawnedItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $pawnedItems = PawnedItem::withTrashed()->get();
        } else {
            $pawnedItems = PawnedItem::where('user_id', $user->id)->get();
        }

        return view('pawned_items.index', compact('pawnedItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pawned_items.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'description' => 'required|string',
            'pawn_value' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'pawn_date' => 'required|date',
            'due_date' => 'required|date|after:pawn_date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['status'] = 'active';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('pawned_items', 'public');
        }

        PawnedItem::create($data);

        return redirect()->route('pawned_items.index')->with('success', 'Item pawned successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pawnedItem = PawnedItem::findOrFail($id);
        return view('pawned_items.show', compact('pawnedItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pawnedItem = PawnedItem::findOrFail($id);

        // Only allow owner or admin to edit
        if (Auth::id() !== $pawnedItem->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('pawned_items.edit', compact('pawnedItem'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pawnedItem = PawnedItem::findOrFail($id);

        // Only allow owner or admin to update
        if (Auth::id() !== $pawnedItem->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'item_name' => 'required|string|max:255',
            'description' => 'required|string',
            'pawn_value' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'pawn_date' => 'required|date',
            'due_date' => 'required|date|after:pawn_date',
            'status' => 'required|in:active,paid,redeemed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($pawnedItem->image) {
                Storage::disk('public')->delete($pawnedItem->image);
            }
            $data['image'] = $request->file('image')->store('pawned_items', 'public');
        }

        $pawnedItem->update($data);

        return redirect()->route('pawned_items.index')->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pawnedItem = PawnedItem::findOrFail($id);

        // Only allow owner or admin to delete
        if (Auth::id() !== $pawnedItem->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        // Soft delete
        $pawnedItem->delete();

        return redirect()->route('pawned_items.index')->with('success', 'Item deleted successfully.');
    }

    /**
     * Restore the specified resource from soft delete.
     */
    public function restore(string $id)
    {
        $pawnedItem = PawnedItem::withTrashed()->findOrFail($id);
        $pawnedItem->restore();

        return redirect()->route('pawned_items.index')->with('success', 'Item restored successfully.');
    }

    /**
     * Permanently delete the specified resource.
     */
    public function forceDelete(string $id)
    {
        $pawnedItem = PawnedItem::withTrashed()->findOrFail($id);

        // Delete image
        if ($pawnedItem->image) {
            Storage::disk('public')->delete($pawnedItem->image);
        }

        $pawnedItem->forceDelete();

        return redirect()->route('pawned_items.index')->with('success', 'Item permanently deleted.');
    }

    /**
     * Export to Excel.
     */
    public function exportExcel()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return Excel::download(new \App\Exports\PawnedItemsExport, 'pawned_items.xlsx');
    }

    /**
     * Export to PDF.
     */
    public function exportPdf()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $pawnedItems = PawnedItem::withTrashed()->get();
        $pdf = Pdf::loadView('pawned_items.pdf', compact('pawnedItems'));

        return $pdf->download('pawned_items.pdf');
    }
}
