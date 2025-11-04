<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <style>
    html, body {
      margin: 0;
      padding: 0;
      width: 90mm;
      height: 55mm;
      overflow: hidden;
      font-family: notoserifjp, sans-serif;
      color: #fff;
      background: transparent;
    }

    .page {
      position: relative;
      width: 90mm;
      height: 55mm;
      overflow: hidden;
    }

    .field {
      position: absolute;
      margin: 0;
      line-height: 1.0;
    }
  </style>
</head>
<body>
  <div class="page">

    <!-- 名前 -->
    <p class="field"
         style="top: 20mm; left: 45mm; font-size: 24pt; color: #ffffff;">
      {{ $name }}
    </p>

    <!-- Email -->
    <p class="field"
         style="top: 35mm; left: 25mm; font-size: 10pt; color: #ffffff;">
      Email: {{ $email }}
    </p>

    <!-- TEL -->
    <p class="field"
         style="top: 40mm; left: 25mm; font-size: 10pt; color: #ffffff;">
      TEL: {{ $phone }}
    </p>

  </div>
</body>
</html>