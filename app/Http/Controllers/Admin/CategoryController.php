<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller

{
    public function index()
    {
        $categories = Category::paginate(5); // 5 записей на странице
       // dd($categories);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view ('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], // цвет в формате #RRGGBB
        ]);

        Category::create($request->only(['title', 'color'])); // only: берём только нужные поля
//        $request->session()->flash('success', 'Категория добавлена');
        return redirect()->route('categories.index')->with('success', 'Категория добавлена');
    }


    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $category = Category::find($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);
        $category = Category::find($id);
        // $category->slug = null;
        $category->update($request->only(['title', 'color']));
        return redirect()->route('categories.index')->with('success', 'Изменения сохранены');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        // категорию, в которой есть посты, удалять нельзя
        if ($category->posts->count()) {
            return redirect()->route('categories.index')->with('error', 'Ошибка! У категории есть записи');
        }

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Категория удалена');
    }
}
