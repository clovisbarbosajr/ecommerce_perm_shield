<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SlidersController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('position')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    public function show($slider)
    {
        Log::info('=== SHOW SLIDER ===');
        Log::info('ID do slider: ' . $slider);

        try {
            $slider = Slider::findOrFail($slider);
            Log::info('Slider encontrado: ' . json_encode($slider->toArray()));

            return response()->json($slider);
        } catch (\Exception $e) {
            Log::error('Erro ao buscar slider: ' . $e->getMessage());
            return response()->json(['error' => 'Slider não encontrado'], 404);
        }
    }

    public function store(Request $request)
    {
        Log::info('=== STORE SLIDER ===');
        Log::info('Método da requisição: ' . $request->method());
        Log::info('URL da requisição: ' . $request->url());
        Log::info('Dados recebidos: ' . json_encode($request->all()));
        Log::info('Arquivo de imagem: ' . ($request->hasFile('image') ? 'Sim' : 'Não'));
        Log::info('Headers: ' . json_encode($request->headers->all()));

        try {
            $data = $request->validate([
                'small_text' => 'required|max:255',
                'big_text' => 'required|max:255',
                'action' => 'required',
                'target' => 'required|in:_self,_blank',
                'button_text' => 'required|max:255',
                'image' => 'nullable|image|max:2048',
            ]);

            Log::info('Validação passou');

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('sliders', 'public');
                Log::info('Imagem salva: ' . $data['image']);
            } else {
                Log::info('Nenhuma imagem fornecida');
            }

            $data['position'] = Slider::max('position') + 1;
            Log::info('Posição calculada: ' . $data['position']);

            $slider = Slider::create($data);

            Log::info('Slider criado com sucesso: ' . $slider->id);
            Log::info('Slider criado: ' . json_encode($slider->toArray()));

            return response()->json(['success' => true, 'slider' => $slider]);
        } catch (\Exception $e) {
            Log::error('Erro ao criar slider: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $slider)
    {
        Log::info('=== UPDATE SLIDER ===');
        Log::info('ID do slider: ' . $slider);
        Log::info('Dados recebidos: ' . json_encode($request->all()));

        try {
            $slider = Slider::findOrFail($slider);

            $data = $request->validate([
                'small_text' => 'required|max:255',
                'big_text' => 'required|max:255',
                'action' => 'required',
                'target' => 'required|in:_self,_blank',
                'button_text' => 'required|max:255',
                'image' => 'nullable|image|max:2048',
            ]);

            Log::info('Validação passou');

            if ($request->hasFile('image')) {
                Storage::disk('public')->delete($slider->image);
                $data['image'] = $request->file('image')->store('sliders', 'public');
                Log::info('Nova imagem salva: ' . $data['image']);
            }

            $slider->update($data);
            Log::info('Slider atualizado com sucesso');

            return response()->json(['success' => true, 'slider' => $slider]);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar slider: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

            public function destroy($slider)
    {
        Log::info('=== DESTROY SLIDER ===');
        Log::info('ID do slider: ' . $slider);
        Log::info('Usuário autenticado: ' . (auth('admin')->check() ? 'Sim' : 'Não'));
        Log::info('Método da requisição: ' . request()->method());
        Log::info('URL da requisição: ' . request()->url());
        Log::info('Headers: ' . json_encode(request()->headers->all()));

        try {
            $slider = Slider::findOrFail($slider);
            Log::info('Slider encontrado: ' . $slider->id);

            if ($slider->image) {
                Storage::disk('public')->delete($slider->image);
                Log::info('Imagem excluída: ' . $slider->image);
            }

            $slider->delete();
            Log::info('Slider excluído com sucesso');

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Erro ao excluir slider: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $position => $id) {
            Slider::where('id', $id)->update(['position' => $position]);
        }
        return response()->json(['success' => true]);
    }
}
