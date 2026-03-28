<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UsersController extends Controller
{
    public function index(Request $request)
    {
    $search = $request->search;

    $users = User::query()
    ->when($search, function ($query) use ($search) {
        $query->where('name','LIKE',"%{$search}%")
              ->orWhere('email','LIKE',"%{$search}%");
    })
    ->latest()
    ->paginate(10)
    ->withQueryString();

    $totalUsers = User::count();

    return view('admin.users', compact('users','totalUsers'));
    }
}
