<?php

namespace App\Http\Controllers;

use App\Models\Speakers;
use Illuminate\Http\Request;

class SpeakersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $speakers = Speakers::all();
        return view('speakers.index', compact('speakers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('speakers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_speaker'   => 'required|string|max:255',
            'asal_instansi'  => 'required|string|max:255',
            'topic'          => 'required|string|max:255',
            'summary'        => 'required|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Upload Foto
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('speakers', 'public');
        }

        Speakers::create($validated);

        return redirect()->route('speakers.index')
            ->with('success', 'Speaker berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $speaker = Speakers::findOrFail($id);
        return view('speakers.show', compact('speaker'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $speaker = Speakers::findOrFail($id);
        return view('speakers.edit', compact('speaker'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_speaker' => 'required',
            'asal_instansi' => 'required',
            'topic' => 'required',
            'summary' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $speaker = Speakers::findOrFail($id);

        // Update field biasa
        $speaker->nama_speaker = $request->nama_speaker;
        $speaker->asal_instansi = $request->asal_instansi;
        $speaker->topic = $request->topic;
        $speaker->summary = $request->summary;

        // Update Foto (jika ada upload baru)
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('speakers', 'public');
            $speaker->foto = $path;
        }

        $speaker->save();

        return redirect()->route('speakers.index')->with('success', 'Data speaker berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $speaker = Speakers::findOrFail($id);

        $speaker->delete();

        return redirect()->route('speakers.index')
            ->with('success', 'Speaker berhasil dihapus!');
    }
}
