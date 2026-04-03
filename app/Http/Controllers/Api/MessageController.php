<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Тухайн хэрэглэгчийн чатны түүхийг авах
    public function index(Request $request) {
        return $request->user()->messages()->orderBy('created_at', 'asc')->get();
    }

    // Шинэ мессеж хадгалах
    public function store(Request $request) {
        $fields = $request->validate([
            'text' => 'required|string',
            'is_user' => 'required|boolean'
        ]);

        return $request->user()->messages()->create($fields);
    }
}
