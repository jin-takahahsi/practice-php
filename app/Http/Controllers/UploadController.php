<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        // バリデーション（画像のみ、2MBまで）
        $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        // storage/app/public/uploads に保存
        $path = $request->file('image')->store('uploads', 'public');

        // 結果画面へパスを渡す
        return view('uploaded', ['path' => $path]);
    }
}