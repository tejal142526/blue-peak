<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $data['news'] = News::count();
        return view()->first(['admin.dashboard', 'admin.dashboard'], $data);
    }
}
