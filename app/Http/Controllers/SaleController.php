<?php

namespace App\Http\Controllers;

use App\Models\{Sale, SaleItem, Product, Customer};
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sales = Sale::with('customer:id,name')
            ->withCount('items')
            ->orderBy('id')
            ->get(['id','series','date','total','customer_id'])
            ->map(function ($s) {
                return [
                    'id'          => $s->id,
                    'series'      => $s->series,
                    'date'        => Carbon::parse($s->date)->toIso8601String(),
                    'subtotal'    => (float) $s->total,
                    'customer'    => $s->customer ? ['id'=>$s->customer->id,'name'=>$s->customer->name] : null,
                    'items_count' => $s->items_count,
                ];
            });

        return Inertia::render('Sales/Index', ['sales' => $sales]);
    }

    public function create()
    {
        return Inertia::render('Sales/Create', [
            'customers' => Customer::where('active', true)
                ->orderBy('name')
                ->get(['id','name']),
            'products'  => Product::where('active', true)
                ->orderBy('name')
                ->get(['id','name','price','stock']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id'         => ['required','integer','exists:customers,id'],
            'notes'               => ['nullable','string'],
            'items'               => ['required','array','min:1'],
            'items.*.product_id'  => ['required','integer','exists:products,id'],
            'items.*.description' => ['nullable','string','max:255'],
            'items.*.quantity'    => ['required','integer','min:1'],
            'items.*.unit_price'  => ['required','numeric','min:0'],
        ]);

        $items = collect($data['items'])->map(function ($it) {
            $qty   = (int)($it['quantity'] ?? 0);
            $price = (float)($it['unit_price'] ?? 0);
            return [
                'product_id'  => (int)$it['product_id'],
                'description' => $it['description'] ?? null,
                'quantity'    => $qty,
                'unit_price'  => $price,
                'total'       => round($qty * $price, 2),
            ];
        });

        $total = $items->sum('total');

        DB::transaction(function () use ($data, $items, $total) {
            $sale = Sale::create([
                'customer_id' => $data['customer_id'],
                'date'        => now(),
                'total'       => $total,
                'notes'       => $data['notes'] ?? null,
            ]);

            $products = Product::whereIn('id', $items->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $details = [];

            foreach ($items as $line) {
                $product = $products[$line['product_id']] ?? null;
                if (!$product) {
                    throw new \RuntimeException('Producto no encontrado.');
                }
                if ($product->stock < $line['quantity']) {
                    throw new \RuntimeException(
                        "Stock insuficiente para {$product->name} (disponible: {$product->stock})"
                    );
                }

                $product->decrement('stock', $line['quantity']);

                $details[] = [
                    'product_id'  => $product->id,
                    'description' => $line['description'] ?: $product->name,
                    'quantity'    => $line['quantity'],
                    'unit_price'  => $line['unit_price'],
                    'total'       => $line['total'],
                ];
            }

            $sale->items()->createMany($details);
        });

        return redirect()->route('sales.index')->with('success', 'Venta registrada correctamente.');
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer:id,name', 'items.product:id,name']);
        return Inertia::render('Sales/Show', ['sale' => $sale]);
    }

    public function edit(Sale $sale)
{
    $sale->load(['customer:id,name', 'items.product:id,name,price,stock']);

    $customers = Customer::where('active', true)
        ->orderBy('name')
        ->get(['id','name']);

    $products  = Product::where('active', true)
        ->orderBy('name')
        ->get(['id','name','price','stock']);

    return Inertia::render('Sales/Edit', [
        'sale'      => $sale,
        'customers' => $customers,
        'products'  => $products,
    ]);
}

public function update(Request $request, Sale $sale)
{
    $data = $request->validate([
        'customer_id'         => ['nullable','integer','exists:customers,id'],
        'date'                => ['nullable','date'],
        'notes'               => ['nullable','string'],
        'items'               => ['required','array','min:1'],
        'items.*.id'          => ['nullable','integer','exists:sale_items,id'],
        'items.*.product_id'  => ['required','integer','exists:products,id'],
        'items.*.description' => ['nullable','string','max:255'],
        'items.*.quantity'    => ['required','integer','min:1'],
        'items.*.unit_price'  => ['required','numeric','min:0'],
    ]);

    $items = collect($data['items'])->map(function ($it) {
        $qty   = (int)($it['quantity'] ?? 0);
        $price = (float)($it['unit_price'] ?? 0);
        return [
            'product_id'  => (int)$it['product_id'],
            'description' => $it['description'] ?? null,
            'quantity'    => $qty,
            'unit_price'  => $price,
            'total'       => round($qty * $price, 2),
        ];
    });

    $total = $items->sum('total');

    DB::transaction(function () use ($sale, $data, $items, $total) {
        $sale->loadMissing('items');

        foreach ($sale->items as $old) {
            $product = Product::lockForUpdate()->find($old->product_id);
            if ($product) {
                $product->increment('stock', $old->quantity);
            }
        }

        $sale->items()->delete();

        $sale->update([
            'customer_id' => $data['customer_id'] ?? null,
            'date'        => $data['date'] ?? $sale->date,
            'total'       => $total,              // <- usa 'total', no 'subtotal'
            'notes'       => $data['notes'] ?? null,
        ]);

        $products = Product::whereIn('id', $items->pluck('product_id'))
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $details = [];
        foreach ($items as $line) {
            $product = $products[$line['product_id']] ?? null;

            if (!$product) {
                abort(422, 'Producto no encontrado.');
            }
            if ($product->stock < $line['quantity']) {
                abort(422, "Stock insuficiente para {$product->name} (disponible: {$product->stock})");
            }

            $product->decrement('stock', $line['quantity']);

            $details[] = [
                'product_id'  => $product->id,
                'description' => $line['description'] ?: $product->name,
                'quantity'    => $line['quantity'],
                'unit_price'  => $line['unit_price'],
                'total'       => $line['total'],
            ];
        }

        $sale->items()->createMany($details);
    });

    return redirect()->route('sales.index', $sale)->with('success', 'Venta actualizada.');
}


    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            foreach ($sale->items as $it) {
                $product = Product::lockForUpdate()->find($it->product_id);
                if ($product) $product->increment('stock', $it->quantity);
            }
            $sale->items()->delete();
            $sale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Venta anulada y stock repuesto.');
    }
}