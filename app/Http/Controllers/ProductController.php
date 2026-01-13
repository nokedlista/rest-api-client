<?php

namespace App\Http\Controllers;

use App\Http\Requests\CountyRequest;
use Illuminate\Support\Facades\Http;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{

    public function index(ProductRequest $request)
    {
        $needle = $request->get('needle');

        try {
            $url = $needle ? "products?needle=" . urlencode($needle) : "products";

            $response = Http::api()->get($url);

            if ($response->failed()) {
                $message = $response->json('message') ?? 'Ismeretlen hiba történt.';
                return redirect()
                    ->route('products.index')
                    ->with('error', "Hiba történt a lekérdezés során: $message");
            }

            $entities = ResponseHelper::getData($response);

            return view('products.index', ['entities' => $entities, 'isAuthenticated' => $this->isAuthenticated()]);

        } catch (\Exception $e) {
            return redirect()
                ->route('products.index')
                ->with('error', "Nem sikerült betölteni a megyéket: " . $e->getMessage());
        }

    }

    public function show($id)
    {
        try {
            $response = Http::api()->get("/products/$id");

            if ($response->failed()) {
                $message = $response->json('message') ?? 'A megye nem található vagy hiba történt.';
                return redirect()
                    ->route('products.index')
                    ->with('error', "Hiba: $message");
            }

            $body = $response->json();
            $entity = $body['county'] ?? null;

            if (!$entity) {
                return redirect()
                    ->route('products.index')
                    ->with('error', "A termék adatai nem érhetők el.");
            }

            return view('products.show', ['entity' => $entity]);

        } catch (\Exception $e) {
            return redirect()
                ->route('products.index')
                ->with('error', "Nem sikerült betölteni a termék adatait: " . $e->getMessage());
        }
    }

    public function create()
    {
        return view('products.create');
    }
	

    public function store(ProductRequest $request)
    {
        $name = $request->get('name');

        try {
            $response = Http::api()
                ->withToken($this->token)
                ->post('/counties', ['name' => $name]);

            if ($response->failed()) {
                $message = $response->json('message') ?? 'Nem sikerült létrehozni a megyét.';
                return redirect()
                    ->route('products.index')
                    ->with('error', "Hiba: $message");
            }

            return redirect()
                ->route('products.index')
                ->with('success', "$name termék sikeresen létrehozva!");

        } catch (\Exception $e) {
            return redirect()
                ->route('products.index')
                ->with('error', "Nem sikerült kommunikálni az API-val: " . $e->getMessage());
        }

    }

	public function edit($id)
    {
        try {
            $response = Http::api()->get("/products/$id");

            if ($response->failed()) {
                $message = $response->json('message') ?? 'A termék nem található vagy hiba történt.';
                return redirect()
                    ->route('products.index')
                    ->with('error', "Hiba: $message");
            }

            $body = $response->json();
            $entity = $body['product'] ?? null;

            if (!$entity) {
                return redirect()
                    ->route('products.index')
                    ->with('error', "A termék adatai nem érhetők el.");
            }

            return view('products.edit', ['entity' => $entity]);

        } catch (\Exception $e) {
            return redirect()
                ->route('products.index')
                ->with('error', "Nem sikerült betölteni a termék szerkesztő nézetét: " . $e->getMessage());
        }
    }


    public function update(ProductRequest $request, $id)
    {
        $product = $request->get('name, price, stock');

        try {
            $response = Http::api()
                ->withToken($this->token)
                ->put("/products/$id", [
                    'name' => $product->name,
                    'price' => $product->price,
                    'stock' => $product->stock

            ]);

            if ($response->successful()) {
                return redirect()
                    ->route('products.index')
                    ->with('success', "$product->name termék sikeresen frissítve!");
            }

            $errorMessage = $response->json('message') ?? 'Ismeretlen hiba történt.';
            return redirect()
                ->route('products.index')
                ->with('error', "Hiba történt: $errorMessage");

        } catch (\Exception $e) {
            return redirect()
                ->route('products.index')
                ->with('error', "Nem sikerült frissíteni: " . $e->getMessage());
        }
    }


    public function destroy($id)
    {
        try {
            $response = Http::api()
                ->withToken($this->token)
                ->delete("/products/$id", ['id' => $id]);

            if ($response->failed()) {
                $message = $response->json('message') ?? 'Nem sikerült törölni a terméket.';
                return redirect()
                    ->route('products.index')
                    ->with('error', "Hiba: $message");
            }

            $body = $response->json();
            $name = $body['name'] ?? 'Ismeretlen';

            return redirect()
                ->route('products.index')
                ->with('success', "$name termék sikeresen törölve!");

        } catch (\Exception $e) {
            return redirect()
                ->route('products.index')
                ->with('error', "Nem sikerült kommunikálni az API-val: " . $e->getMessage());
        }
    }

}