<?php

namespace App\Services;

use App\Models\Menu;

class MenuService
{
    public function getAll(array $filters = [])
    {
        $query = Menu::query()->latest();

        if (!empty($filters['search'])) {
            $query->where('nama_menu', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['kategori'])) {
            $query->where('kategori', $filters['kategori']);
        }

        return $query->paginate(10)->withQueryString();
    }

    public function getCategories()
    {
        return Menu::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');
    }

    public function create(array $data)
    {
        return Menu::create($data);
    }

    public function update(Menu $menu, array $data)
    {
        $menu->update($data);

        return $menu;
    }

    public function delete(Menu $menu)
    {
        return $menu->delete();
    }
}