<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>アップロード結果</title>
</head>
<body>
    <h1>アップロード完了！</h1>

    <p>保存先: {{ $path }}</p>

    {{-- アップロードした画像を表示 --}}
    <img src="{{ asset('storage/' . $path) }}" alt="アップロード画像" style="max-width: 400px;">
</body>
</html>