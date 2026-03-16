<?php

namespace App\Services;

use App\Models\Paste;
use Illuminate\Support\Str;

class PasteService
{
    public function createPaste(string $title, string $content): Paste
    {
        $slug = $this->generateUniqueSlug();

        return Paste::create([
            'slug' => $slug,
            'title' => $title,
            'content' => $content,
        ]);
    }

    private function generateUniqueSlug(): string
    {
        do {
            $slug = Str::random(6);
        } while (Paste::where('slug', $slug)->exists());

        return $slug;
    }
}