<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WarrantyNote;
use Illuminate\Support\Facades\Storage;

class WarrantyNoteController extends Controller
{
    public function list($warranty_id)
    {
        $notes = WarrantyNote::where('warranty_id', $warranty_id)->orderBy('created_at', 'asc')->get();
        return response()->json($notes);
    }

    public function store(Request $request, $warranty_id)
    {
        $data = [
            'warranty_id' => $warranty_id,
            'text' => $request->input('text'),
        ];
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('warranty_notes', 'public');
            $data['attachment'] = $path;
        }
        $note = WarrantyNote::create($data);
        return response()->json($note);
    }
}
