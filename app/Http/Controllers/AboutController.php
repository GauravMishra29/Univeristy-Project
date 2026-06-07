<?php
// ── AboutController ─────────────────────────────────────────────────────────
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()   { return view('pages.about'); }
    public function history() { return view('pages.about'); }
    public function leadership() { return view('pages.about'); }
    public function campus()  { return view('pages.about'); }
}