<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    public function index()
    {
        $publishers = Publisher::all();
        return view('publishers', compact('publishers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'address' => 'nullable|string'
        ]);

        Publisher::create($request->only('name', 'address'));

        return redirect()->route('publishers.index')->with('success', 'Publisher berhasil ditambahkan.');
    }

    public function update(Request $request, Publisher $publisher)
    {
        $request->validate([
            'name' => 'required|max:100',
            'address' => 'nullable|string'
        ]);

        $publisher->update($request->only('name', 'address'));

        return redirect()->route('publishers.index')->with('success', 'Publisher berhasil diperbarui.');
    }

    public function destroy(Publisher $publisher)
    {
        $publisher->delete();
        return redirect()->route('publishers.index')->with('success', 'Publisher berhasil dihapus.');
    }
}
