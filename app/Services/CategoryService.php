<?php

namespace App\Services;

use App\DTOs\CategoryData;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use App\Models\Category;
use DomainException;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepository
    ) {}

    public function store(CategoryData $data)
    {
        $imagePath = null;

        if ($data->image) {
            $imagePath = $data->image->store('categories', 'public');
        }

        return $this->categoryRepository->create([
            'name' => $data->name,
            'description' => $data->description,
            'image' => $imagePath,
        ]);
    }

    public function update(Category $category, CategoryData $data)
    {
        $imagePath = $category->image;

        if ($data->image) {
            $imagePath = $data->image->store('categories', 'public');
        }

        $previousImage = $category->image;

        $category->update([
            'name' => $data->name,
            'description' => $data->description,
            'image' => $imagePath,
        ]);

        // Eliminar la imagen anterior después de actualizar.
        if ($data->image && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return $category;
    }

    /**
     * Eliminar categoría
     */
    public function delete(Category $category): void
    {
        $imagePath = $category->image;

        try {
            // Primero intentamos eliminar la categoría.
            $category->delete();

        } catch (QueryException $e) {

            // MySQL 1451: existen registros asociados.
            if (($e->errorInfo[1] ?? null) == 1451) {
                throw new DomainException(
                    'No se puede eliminar esta categoría porque tiene productos asociados. Primero debes reasignar o eliminar los productos de la categoría.'
                );
            }

            throw $e;
        }

        // Eliminar la imagen únicamente si la categoría
        // se eliminó correctamente.
        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}