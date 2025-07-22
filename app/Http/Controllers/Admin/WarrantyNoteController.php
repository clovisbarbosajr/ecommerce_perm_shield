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

    public function destroy($warranty_id, $note_id)
    {
        $note = WarrantyNote::where('warranty_id', $warranty_id)->where('id', $note_id)->first();
        if (!$note) {
            return response()->json(['error' => 'Nota não encontrada.'], 404);
        }
        // Remove o arquivo de anexo se existir
        if ($note->attachment) {
            \Storage::disk('public')->delete($note->attachment);
        }
        $note->delete();
        return response()->json(['success' => true]);
    }
}
