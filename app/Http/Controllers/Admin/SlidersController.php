<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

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
            Log::info('Imagem do slider: ' . $slider->image);
            Log::info('URL completa da imagem: /storage/' . $slider->image);

            // Criar array com dados do slider para garantir consistência
            $sliderData = [
                'id' => $slider->id,
                'small_text' => $slider->small_text,
                'big_text' => $slider->big_text,
                'action' => $slider->action,
                'target' => $slider->target,
                'button_text' => $slider->button_text,
                'image' => $slider->image,
                'position' => $slider->position,
                'created_at' => $slider->created_at,
                'updated_at' => $slider->updated_at
            ];

            return response()->json(['success' => true, 'slider' => $sliderData]);
        } catch (\Exception $e) {
            Log::error('Erro ao buscar slider: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'Slider not found'], 404);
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
                'image' => 'required|image|max:2048',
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

        try {
            $slider = Slider::findOrFail($slider);

            $data = $request->validate([
                'small_text' => 'required|max:255',
                'big_text' => 'required|max:255',
                'action' => 'required',
                'target' => 'required|in:_self,_blank',
                'button_text' => 'required|max:255',
            ]);

            Log::info('Validação passou');

            $slider->update($data);
            Log::info('Slider atualizado com sucesso');

            return response()->json([
                'success' => true,
                'slider' => $slider->fresh(),
                'message' => 'Slider updated successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar slider: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Substitui apenas a imagem do slider
     */
    public function replaceImage(Request $request, $slider)
    {
        Log::info('=== REPLACE IMAGE SLIDER ===');
        Log::info('ID do slider: ' . $slider);

        try {
            $slider = Slider::findOrFail($slider);
            Log::info('Slider encontrado antes da substituição: ' . json_encode($slider->toArray()));

            // Validar a imagem
            $request->validate([
                'replace_image' => 'required|image|max:2048',
            ]);

            // Verifica se o slider já possui uma imagem
            if ($slider->image) {
                Log::info('Imagem antiga encontrada: ' . $slider->image);
                // Remove a imagem antiga
                Storage::disk('public')->delete($slider->image);
                Log::info('Imagem antiga removida: ' . $slider->image);
            } else {
                Log::info('Slider não possuía imagem anterior');
            }

            // Salva a nova imagem
            $newImagePath = $request->file('replace_image')->store('sliders', 'public');
            Log::info('Nova imagem salva: ' . $newImagePath);

            // Verificar se a imagem foi salva corretamente
            if (Storage::disk('public')->exists($newImagePath)) {
                Log::info('Nova imagem confirmada no storage: ' . $newImagePath);

                // Verificar tamanho do arquivo
                $fileSize = Storage::disk('public')->size($newImagePath);
                Log::info('Tamanho do arquivo: ' . $fileSize . ' bytes');
            } else {
                Log::error('ERRO: Nova imagem não encontrada no storage após salvar!');
            }

            // Atualiza apenas o campo da imagem
            Log::info('Tentando atualizar slider com nova imagem: ' . $newImagePath);

            // Usar save() em vez de update() para garantir que os eventos sejam disparados
            $slider->image = $newImagePath;
            $saveResult = $slider->save();
            Log::info('Resultado do save: ' . ($saveResult ? 'true' : 'false'));

            // Verificar se o campo foi realmente atualizado
            Log::info('Campo image após save: ' . $slider->image);

            Log::info('Imagem do slider substituída com sucesso');

            // Forçar recarregamento do slider do banco para garantir dados atualizados
            $slider->refresh();

            // Log para debug
            Log::info('Slider após refresh: ' . json_encode($slider->toArray()));
            Log::info('Nova imagem no slider: ' . $slider->image);

            // Verificar se a imagem foi realmente atualizada no banco
            $sliderFromDB = Slider::find($slider->id);
            Log::info('Slider buscado diretamente do banco: ' . json_encode($sliderFromDB->toArray()));
            Log::info('Imagem no slider do banco: ' . $sliderFromDB->image);

            // Usar o slider do banco para a resposta final
            $finalSlider = $sliderFromDB;

            // Limpar cache relacionado ao slider
            Cache::forget('slider_' . $slider->id);
            Log::info('Cache do slider limpo');

            // Forçar flush do cache se necessário
            Cache::flush();
            Log::info('Cache geral limpo');

            // Log final para debug
            Log::info('=== RESPOSTA FINAL ===');
            Log::info('Slider retornado: ' . json_encode($finalSlider->toArray()));
            Log::info('Imagem final: ' . $finalSlider->image);
            Log::info('URL da imagem: /storage/' . $finalSlider->image);

            // Criar array com dados do slider para garantir que não há problemas de serialização
            $sliderData = [
                'id' => $finalSlider->id,
                'small_text' => $finalSlider->small_text,
                'big_text' => $finalSlider->big_text,
                'action' => $finalSlider->action,
                'target' => $finalSlider->target,
                'button_text' => $finalSlider->button_text,
                'image' => $finalSlider->image,
                'position' => $finalSlider->position,
                'created_at' => $finalSlider->created_at,
                'updated_at' => $finalSlider->updated_at
            ];

            Log::info('Dados do slider para resposta: ' . json_encode($sliderData));

            return response()->json([
                'success' => true,
                'message' => 'Image replaced successfully',
                'slider' => $sliderData,
                'debug_info' => [
                    'new_image_path' => $newImagePath,
                    'slider_image_field' => $finalSlider->image,
                    'full_image_url' => '/storage/' . $finalSlider->image
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Erro de validação: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'error' => 'Invalid file. Please make sure it is a valid image with maximum size of 2MB.'
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erro ao substituir imagem do slider: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'error' => 'Internal server error. Please try again.'
            ], 500);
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
