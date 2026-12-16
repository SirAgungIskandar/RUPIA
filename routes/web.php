<?php

use App\Models\Developer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('page.landing-page');
});

Route::get('/dashboard', function () {
    return view('page.dashboard-page');
});

Route::get('/about', function () {
    $developers = Developer::select('id', 'name', 'nim', 'role', 'jobdesk', 'photo_mime')
        ->orderBy('id')
        ->get();

    return view('Aboutus-page', compact('developers'));
});

Route::get('/about/photo/{id}', function ($id) {
    $developer = Developer::findOrFail($id);

    abort_if(empty($developer->photo_blob), 404);

    return response($developer->photo_blob, 200)
        ->header('Content-Type', $developer->photo_mime ?: 'image/jpeg')
        ->header('Cache-Control', 'public, max-age=86400');
});

Route::redirect('/aboutus', '/about');

Route::post('/profile/update', function (Request $request) {
    $validated = $request->validate([
        'nama_lengkap' => ['required', 'string', 'max:120'],
        'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $user = $request->user();

    if (!$user) {
        return back()->with('error', 'Silakan login terlebih dahulu untuk mengubah profil.');
    }

    $data = [
        'nama_lengkap' => $validated['nama_lengkap'],
    ];

    if ($request->hasFile('photo')) {
        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        $data['foto'] = $request->file('photo')->store('avatars', 'public');
    }

    $user->update($data);

    return back()->with('success', 'Profil berhasil diperbarui.');