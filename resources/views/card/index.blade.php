<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>名刺ジェネレーター</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-100 to-white min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-md">
    <h1 class="text-2xl font-bold text-center mb-6 text-gray-700">🪪 名刺ジェネレーター</h1>
    <form method="POST" action="/card" class="space-y-4">
      @csrf
      <div>
        <label class="block text-gray-600">氏名</label>
        <input type="text" name="name" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block text-gray-600">肩書・役職</label>
        <input type="text" name="title" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block text-gray-600">会社名</label>
        <input type="text" name="company" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block text-gray-600">メールアドレス</label>
        <input type="email" name="email" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block text-gray-600">電話番号</label>
        <input type="text" name="phone" class="w-full border rounded p-2">
      </div>
      <button type="submit"
        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded w-full">
        PDFを生成
      </button>
    </form>
  </div>
</body>
</html>