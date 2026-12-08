<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class ProductClientController extends Controller
{
    private $baseUrl;
    private $token;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.api.url'),
            '/'
        );
        $this->baseUrl = env('API_BASE_URL','http://rekayasa_web_251011700326.test/api');
        $this->token = config('services.api.token');
    }

    // HEADER BEARER TOKEN UNTUK SEMUA REQUEST
    private function api()
    {
        return Http::timeout(10)
            ->acceptJson()
            ->withToken($this->token);
    }

    // MENAMPILKAN SEMUA PRODUK (GET)
    public function index()
    {
        try {
            $response = $this->api()
                ->get($this->baseUrl . '/products');

            if ($response->successful()) {

                $result = $response->json();

                $products = $result['data'] ?? $result;

                return view(
                    'products_client.index',
                    compact('products')
                );
            }

            return view('products_client.index', [
                'products' => []
            ])->with(
                'error',
                'Gagal mengambil data API. Status: '
                . $response->status()
            );

        } catch (ConnectionException $e) {

            return view('products_client.index', [
                'products' => []
            ])->with(
                'error',
                'Koneksi API gagal: ' . $e->getMessage()
            );
        }
    }

    // MENAMPILKAN FORM TAMBAH
    public function create()
    {
        return view('products_client.create');
    }

    // MENAMBAHKAN PRODUK (POST)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
        ]);

        try {
            $response = $this->api()
                ->post(
                    $this->baseUrl . '/products',
                    $validated
                );

            if ($response->successful()) {

                return redirect()
                    ->route('client.products.index')
                    ->with('success', 'Produk berhasil ditambahkan!');
            }

            $errors = $response->json('errors');

            if (
                $response->status() === 422 &&
                is_array($errors)
            ) {
                return back()
                    ->withInput()
                    ->withErrors($errors);
            }

            return back()
                ->withInput()
                ->with(
                    'error',
                    $response->json('message')
                    ?? 'Gagal menambahkan produk.'
                );

        } catch (ConnectionException $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // MENAMPILKAN FORM EDIT (GET)
    public function edit(string $id)
    {
        try {
            $response = $this->api()
                ->get($this->baseUrl . '/products/' . $id);

            if ($response->successful()) {

                $result = $response->json();

                $product = $result['data'] ?? $result;

                if (!$product) {

                    return redirect()
                        ->route('client.products.index')
                        ->with(
                            'error',
                            'Data produk tidak ditemukan.'
                        );
                }

                return view(
                    'products_client.edit',
                    compact('product')
                );
            }

            return redirect()
                ->route('client.products.index')
                ->with(
                    'error',
                    'Produk tidak ditemukan di API.'
                );

        } catch (ConnectionException $e) {

            return redirect()
                ->route('client.products.index')
                ->with(
                    'error',
                    'Koneksi API gagal: ' . $e->getMessage()
                );
        }
    }

    // MENGUBAH PRODUK (PUT)
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        try {
            $response = $this->api()
                ->put(
                    $this->baseUrl . '/products/' . $id,
                    $validated
                );

            if ($response->successful()) {

                return redirect()
                    ->route('client.products.index')
                    ->with(
                        'success',
                        'Produk berhasil diperbarui!'
                    );
            }

            return back()
                ->withInput()
                ->with(
                    'error',
                    $response->json('message')
                    ?? 'Gagal memperbarui produk.'
                );

        } catch (ConnectionException $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // MENGHAPUS PRODUK (DELETE)
    public function destroy(string $id)
    {
        try {
            $response = $this->api()
                ->delete(
                    $this->baseUrl . '/products/' . $id
                );

            if ($response->successful()) {

                return redirect()
                    ->route('client.products.index')
                    ->with(
                        'success',
                        'Produk berhasil dihapus!'
                    );
            }

            return back()
                ->with(
                    'error',
                    $response->json('message')
                    ?? 'Gagal menghapus produk dari API.'
                );

        } catch (ConnectionException $e) {

            return back()->with(
                'error',
                'Koneksi API gagal: ' . $e->getMessage()
            );
        }
    }
}