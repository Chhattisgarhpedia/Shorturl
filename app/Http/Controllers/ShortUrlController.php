<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;
use App\Http\Requests\StoreShortUrlRequest;



class ShortUrlController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'super_admin') {
        $urls = ShortUrl::latest()->get();
    } elseif ($user->role === 'admin') {
        $urls = ShortUrl::where(
            'company_id',
            $user->company_id
        )->latest()->get();
    } else {
        $urls = ShortUrl::where(
            'user_id',
            $user->id
        )->latest()->get();
    }

        return view('short_urls.index', compact('urls'));
    }

    public function create()
    {
        if (auth()->user()->role === 'super_admin') {
        abort(403);
    }
        return view('short_urls.create');
    }


    private function generateCode()
{
    do {
        $code = Str::random(6);
    } while (
        ShortUrl::where('short_code', $code)->exists()
    );

    return $code;
}


    public function store(StoreShortUrlRequest $request)
    {

        if (auth()->user()->role === 'super_admin') {
        abort(403);
    }

        ShortUrl::create([
            'company_id' => auth()->user()->company_id,
            'user_id' => auth()->id(),
            'original_url' => $request->original_url,
            'short_code' => $this->generateCode(),
        ]);

        return redirect()->route('short-urls.index');
    }


    public function redirect($code)
{
    $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();

    $shortUrl->increment('clicks');

    return redirect()->away($shortUrl->original_url);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
