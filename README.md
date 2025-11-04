
```bash
composer require tecnickcom/tcpdf
```


## フォント
https://fonts.google.com/noto/specimen/Noto+Serif+JP

ダウンロードして以下に配置

```bash
storage/fonts/
```

```bash
php vendor/tecnickcom/tcpdf/tools/tcpdf_addfont.php -i storage/fonts/NotoSerifJP-Regular.ttf
```