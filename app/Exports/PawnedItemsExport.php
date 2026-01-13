<?php

namespace App\Exports;

use App\Models\PawnedItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PawnedItemsExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return PawnedItem::withTrashed()->with('user')->get()->map(function ($item) {
            return [
                'ID' => $item->id,
                'User Name' => $item->user->name ?? 'N/A',
                'Item Name' => $item->item_name,
                'Description' => $item->description,
                'Pawn Value' => $item->pawn_value,
                'Interest Rate' => $item->interest_rate . '%',
                'Pawn Date' => $item->pawn_date->format('Y-m-d'),
                'Due Date' => $item->due_date->format('Y-m-d'),
                'Status' => $item->status,
                'Image' => $item->image ? 'Yes' : 'No',
                'Created At' => $item->created_at->format('Y-m-d H:i:s'),
                'Updated At' => $item->updated_at->format('Y-m-d H:i:s'),
                'Deleted At' => $item->deleted_at ? $item->deleted_at->format('Y-m-d H:i:s') : 'N/A',
            ];
        });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'User Name',
            'Item Name',
            'Description',
            'Pawn Value',
            'Interest Rate',
            'Pawn Date',
            'Due Date',
            'Status',
            'Image',
            'Created At',
            'Updated At',
            'Deleted At',
        ];
    }
}
