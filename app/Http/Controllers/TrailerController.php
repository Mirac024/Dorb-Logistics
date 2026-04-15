<?php

namespace App\Http\Controllers;

use App\Models\Trailer;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;

class TrailerController extends Controller
{
    public function index()
    {
        $trailers = Trailer::paginate(10);

        return view('trailers.index', compact('trailers'));
    }

    public function create()
    {
        return view('trailers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'license_plate' => 'required|unique:trailers,license_plate',
        ]);

        Trailer::create($validated);

        ToastMagic::success('Trailer toegevoegd.');

        return redirect()->route('trailers.index');
    }

    public function destroy(Trailer $trailer)
    {
        $trailer->delete();

        ToastMagic::success('Trailer verwijderd.');

        return redirect()->route('trailers.index');
    }
}
