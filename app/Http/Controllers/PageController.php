<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    /**
     * Tampilkan halaman informasi statis (bantuan, syarat, privasi).
     */
    public function show(string $page): View
    {
        $content = config("gasvote.pages.{$page}");

        abort_if($content === null, 404);

        return view('pages.show', ['page' => $content]);
    }
}
