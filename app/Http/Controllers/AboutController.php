<?php

namespace App\Http\Controllers;

use App\Models\Developer;
use Illuminate\Http\Response;

class AboutController extends Controller
{
    public function index()
    {
        $developers = Developer::select('id', 'name', 'nim', 'role', 'jobdesk', 'photo_mime')
            ->orderBy('id')
            ->get();

        return view('Aboutus-page', compact('developers'));
    }

    public function photo($id): Response
    {
        $developer = Developer::select('id', 'photo_mime', 'photo_blob')->findOrFail($id);

        abort_if(empty($developer->photo_blob), 404);

        return response($developer->photo_blob, 200)
            ->header('Content-Type', $developer->photo_mime ?: 'image/jpeg')
            ->header('Cache-Control', 'public, max-age=86400');
    }
}