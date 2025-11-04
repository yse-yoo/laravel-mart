<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use TCPDF;

class PdfController extends Controller
{
    public function form()
    {
        return view('card.index');
    }

    public function generate(Request $request)
    {
        $data = [
            'name' => $request->input('name', '山田 太郎'),
            'email' => $request->input('email', 'taro@example.com'),
            'phone' => $request->input('phone', '090-1234-5678'),
            'pos' => [
                'email_top' => 35,
                'email_left' => 30,
            ],
        ];

        // 名刺サイズ (90x55mm)
        $pdf = new \TCPDF('L', 'mm', [90, 55]);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->AddPage();

        // 背景
        $bg = public_path('bg.png');
        if (file_exists($bg)) {
            $pdf->Image($bg, 0, 0, 90, 55, '', '', '', false, 300, '', false, false, 0);
        }


        // HTMLテンプレートをレンダリング
        $html = view('card.pdf.index', $data)->render();

        // 文字を後から重ねる
        $pdf->SetFont('notoserifjp', '', 11);
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('card.pdf', 'I');
    }
}
