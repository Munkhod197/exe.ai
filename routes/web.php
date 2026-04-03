<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('chat');
});

// AI-аас хариу авах түр зуурын Route (Дараа нь Gemini API-тай холбож болно)
Route::post('/chat/send', function (Request $request) {
    return response()->json([
        'reply' => "EXE.AI: Таны ирүүлсэн '" . $request->message . "' хүсэлтийг хүлээн авлаа. Би боловсруулж байна..."
    ]);
});
