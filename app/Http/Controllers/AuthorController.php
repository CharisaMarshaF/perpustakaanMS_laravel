<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::latest()->get();
        return view('author', compact('authors'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100']);
        Author::create($request->only('name'));
        return redirect()->route('authors.index')->with('success', 'Author berhasil ditambahkan.');
    }

    public function update(Request $request, Author $author)
    {
        $request->validate(['name' => 'required|string|max:100']);
        $author->update($request->only('name'));
        return redirect()->route('authors.index')->with('success', 'Author berhasil diperbarui.');
    }

    public function destroy(Author $author)
    {
        $author->delete();
        return redirect()->route('authors.index')->with('success', 'Author berhasil dihapus.');
    }
}
