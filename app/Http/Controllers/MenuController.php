<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Services\MenuService;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    protected MenuService $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function index(Request $request)
    {
        $menus = $this->menuService->getAll(
            $request->only(['search', 'kategori'])
        );

        $categories = $this->menuService->getCategories();

        $totalMenu = Menu::count();
        $menuAktif = Menu::where('status', true)->count();
        $menuTidakAktif = Menu::where('status', false)->count();

        return view('produk', compact(
            'menus',
            'categories',
            'totalMenu',
            'menuAktif',
            'menuTidakAktif'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status');

        $this->menuService->create($data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $produk)
    {
        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status');

        $this->menuService->update($produk, $data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $produk)
    {
        $this->menuService->delete($produk);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}