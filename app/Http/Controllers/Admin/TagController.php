<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::paginate(5); // 5 записей на странице
        return view('admin.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.tags.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], // цвет #RRGGBB
        ]);

        Tag::create($request->only(['title', 'color'])); // создание тега: только нужные поля

        return redirect()->route('tags.index')->with('success', 'Тэг добавлен');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $tag = Tag::find($id);
        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);
        $tag = Tag::find($id);
        $tag->update($request->only(['title', 'color']));

        return redirect()->route('tags.index')->with('success', 'Изменения сохранены');
    }

    public function destroy(string $id)
    {
        $tag = Tag::findOrFail($id);

        // тег, который привязан к постам, удалять нельзя
        if ($tag->posts->count()) {
            return redirect()->route('tags.index')->with('error', 'Ошибка! У тега есть записи');
        }

        $tag->delete();
        return redirect()->route('tags.index')->with('success', 'Тэг удалён');
    }
}
