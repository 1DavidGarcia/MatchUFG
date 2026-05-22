<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class UserController extends Controller
{
    public function index(Request $request): View|string
    {
        if ($request->ajax()) {
            $users = User::with('role')->paginate(15);
            return view('admin.users.partials.table_rows', compact('users'))->render();
        }
        return view('admin.users.index');
    }
}
