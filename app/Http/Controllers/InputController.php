<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\Input\InputService;
use App\DTOs\Input\InputDTO;
use App\Http\Requests\Input\StoreInputRequest;
use App\Http\Requests\Input\UpdateInputRequest;
use App\Models\Input;
use Illuminate\Support\Facades\DB;

class InputController extends Controller
{
    public function __construct(
        private readonly InputService $inputService
    ) {}

    /**
     * Listado de insumos
     */
    public function index()
    {
        $inputs = $this->inputService->getAll();

        $lowStockInputs = Input::whereColumn('stock', '<=', 'min_stock')->get();

        return view('inputs.index', compact('inputs', 'lowStockInputs'));
    }

    /**
     * Formulario de creación
     */
    public function create()
    {
        return view('inputs.create');
    }

    /**
     * Guardar insumo
     */
    public function store(StoreInputRequest $request)
    {
        $dto = InputDTO::fromRequest($request->validated());

        $this->inputService->create($dto);

        return redirect()
            ->route('inputs.index')
            ->with('success', 'Insumo creado correctamente');
    }

    /**
     * Formulario de edición
     */
    public function edit(Input $input)
    {
        return view('inputs.edit', compact('input'));
    }

    /**
     * Actualizar insumo
     */
    public function update(UpdateInputRequest $request, Input $input)
    {
        $dto = InputDTO::fromRequest($request->validated());

        $this->inputService->update($input, $dto);

        return redirect()
            ->route('inputs.index')
            ->with('success', 'Insumo actualizado correctamente');
    }

    /**
     * Eliminar insumo
     */
    public function destroy(Input $input)
    {
        // Comprobar si el insumo está asociado a alguna producción.
        $hasProductions = DB::table('production_inputs')
            ->where('inputs_id', $input->id)
            ->exists();

        if ($hasProductions) {
            return redirect()
                ->route('inputs.index')
                ->with(
                    'error',
                    'No se puede eliminar este insumo porque está asociado a una o más producciones. Se debe conservar su registro para mantener la trazabilidad de las producciones.'
                );
        }

        // Si no tiene producciones asociadas, permitir su eliminación.
        $this->inputService->delete($input);

        return redirect()
            ->route('inputs.index')
            ->with('success', 'Insumo eliminado correctamente');
    }
}
