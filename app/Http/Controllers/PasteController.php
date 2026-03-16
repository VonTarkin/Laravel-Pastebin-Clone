<?php

namespace App\Http\Controllers;

use App\Models\Paste;
use App\Services\PasteService;
use Illuminate\Http\Request;

class PasteController extends Controller
{

    public function index()
    {
        $pastes = Paste::latest()->paginate(10);

        return view('pastes.index', compact('pastes'));
    }
    public function store(Request $request, PasteService $pasteService)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:10000'],
        ]);

        $paste = $pasteService->createPaste(
            $validated['title'],
            $validated['content']
        );

        return redirect('/' . $paste->slug)->with('success', 'Paste created successfully.');
    }

    public function show($slug)
    {
        $paste = Paste::where('slug', $slug)->first();

        if (!$paste) {
            return redirect('/')
                ->with('error', 'Paste not found.');
        }

        return view('paste', compact('paste'));
    }
}