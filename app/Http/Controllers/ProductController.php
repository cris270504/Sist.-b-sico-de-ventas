<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('products/Index', [
            'products' => Product::with('category')
            ->orderBy('id','desc')
            ->get(),
        ]);
    }

    public function show($id): Response
    {
        $product = Product::with('category')->findOrFail($id);

        return Inertia::render('products/Show', [
            'product' => $product,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('products/Create',[
            'categories' => Category::select('id','name')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'      => ['required','string','max:50'],
            'description' => ['nullable','string'],
            'price'      => ['required','numeric','min:0'],
            'stock'       => ['required','integer','min:0'],
            'active'      => ['required','boolean'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function edit($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return Inertia::render('products/Edit', [
            'product' => $product->load('category'),
            'categories' => Category::select('id','name')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name'      => ['required','string','max:50'],
            'description' => ['nullable','string'],
            'price'      => ['required','numeric','min:0'],
            'stock'       => ['required','integer','min:0'],
            'active'      => ['required','boolean'],
            'category_id' => ['nullable', Rule::exists('categories','id')],
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->saleItems()->exists()) {
            return back()->with('error', 'No se puede eliminar: el producto tiene ventas asociadas');
        } else {
            $product->delete();
            return back()->with('success', 'Producto eliminado.');
        }
    }
}
