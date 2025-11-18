<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    // Get all posts
    public function index()
    {
        return Lokasi::all();
    }

    // Create a new post
    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'lattitude' => 'required|max:255',
            'longitude' => 'required|max:255',
        ]);
        
        return Lokasi::create($request->all());
    }

    // Get a single post by ID
    public function show($id)
    {
        return Lokasi::find($id);
    }

    // Update a post by ID
    public function update(Request $request, $id)
    {
        $post = Lokasi::find($id);

        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'lattitude' => 'required|max:255',
            'longitude' => 'required|max:255',
        ]);
        
        $post->update($request->all());

        return $post;
    }

    // Delete a post by ID
    public function destroy($id)
    {
        return Lokasi::destroy($id);
    }
}