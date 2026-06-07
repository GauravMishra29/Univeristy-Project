<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// ── CampusController ─────────────────────────────────
class CampusController extends Controller
{
    public function index() { return view('pages.campus'); }
}