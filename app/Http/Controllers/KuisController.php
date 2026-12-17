<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KuisController extends Controller
{
    public function index()
    {
        $pertanyaan = [
            [
                'id' => 1,
                'teks' => 'Seberapa sering kamu merasa kewalahan dengan tugas kuliah?',
                'pilihan' => [
                    0 => 'Tidak pernah',
                    1 => 'Jarang',
                    2 => 'Sering',
                    3 => 'Hampir selalu',
                ],
            ],
            [
                'id' => 2,
                'teks' => 'Seberapa sering kamu mengalami kesulitan tidur karena memikirkan perkuliahan?',
                'pilihan' => [
                    0 => 'Tidak pernah',
                    1 => 'Jarang',
                    2 => 'Sering',
                    3 => 'Hampir selalu',
                ],
            ],
            [
                'id' => 3,
                'teks' => 'Seberapa sering kamu merasa cemas menghadapi ujian atau tugas?',
                'pilihan' => [
                    0 => 'Tidak pernah',
                    1 => 'Jarang',
                    2 => 'Sering',
                    3 => 'Hampir selalu',
                ],
            ],
        ];

        return view('kuis.index', compact('pertanyaan'));
    }

    public function hasil(Request $request)
    {
        $jawaban = $request->validate([
            'jawaban' => ['required', 'array', 'size:3'],
            'jawaban.*' => ['required', 'integer', 'between:0,3'],
        ]);

        $skor = array_sum($jawaban['jawaban']);

        return view('kuis.hasil', [
            'skor' => $skor,
            'jumlahPertanyaan' => count($jawaban['jawaban']),
        ]);
    }
}
