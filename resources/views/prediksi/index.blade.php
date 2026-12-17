<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quiz Prediksi Stres | TenangKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal-950: #083f39;
            --teal-900: #0a5249;
            --teal-800: #0d665a;
            --teal-700: #0f7a6c;
            --teal-500: #17a89a;
            --teal-100: #d9f1ed;
            --teal-50:  #eef8f6;
            --bg:       #f4f8f8;
            --ink:      #12262a;
            --muted:    #6a7f84;
            --line:     #dbe8e6;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Outfit', Arial, sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
        }

        .content {
            max-width: 960px;
            margin: 0 auto;
            padding: 48px 24px 40px;
        }

        /* =============== QUIZ CARD =============== */
        .quiz-shell {
            border-radius: 28px;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--line);
            box-shadow: 0 24px 60px #0a524926;
        }

        .quiz-head {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, var(--teal-950) 0%, var(--teal-800) 55%, var(--teal-500) 130%);
            color: #fff;
            padding: 34px 44px 30px;
        }

        .quiz-head::before,
        .quiz-head::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: #ffffff14;
        }

        .quiz-head::before { width: 260px; height: 260px; top: -110px; right: -60px; }
        .quiz-head::after  { width: 170px; height: 170px; bottom: -90px; right: 160px; }

        .head-inner { position: relative; z-index: 1; }

        .pill-badge {
            display: inline-block;
            background: #ffffff1f;
            border: 1px solid #ffffff3d;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            padding: 8px 16px;
            border-radius: 30px;
        }

        .head-title { font-size: 30px; font-weight: 700; margin: 16px 0 6px; }
        .head-desc  { color: #ffffffd0; margin: 0 0 22px; max-width: 560px; font-size: 15.5px; }

        .progress-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .progress-track {
            height: 9px;
            background: #ffffff2e;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 0;
            background: #fff;
            border-radius: 10px;
            transition: width .4s ease;
        }

        .quiz-body { padding: 40px 44px 30px; }

        .question-step { display: none; min-height: 280px; }
        .question-step.active { display: block; animation: rise .35s ease; }

        @keyframes rise {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .q-number {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--teal-800);
            background: var(--teal-100);
            padding: 6px 14px;
            border-radius: 20px;
        }

        .question-text {
            font-size: 30px;
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
            margin: 20px auto 36px;
            max-width: 620px;
        }

        .options {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 14px;
        }

        .option-input { display: none; }

        .option-pill {
            display: inline-block;
            min-width: 170px;
            text-align: center;
            padding: 14px 26px;
            border: 1.5px solid var(--line);
            background: var(--teal-50);
            color: var(--teal-900);
            font-size: 16px;
            font-weight: 600;
            border-radius: 40px;
            cursor: pointer;
            transition: all .18s ease;
            user-select: none;
        }

        .option-pill:hover {
            border-color: var(--teal-700);
            background: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px #0f7a6c22;
        }

        .option-input:checked + .option-pill {
            background: linear-gradient(135deg, var(--teal-700), var(--teal-900));
            border-color: var(--teal-900);
            color: #fff;
            box-shadow: 0 12px 26px #0a524944;
        }

        .quiz-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--line);
            margin-top: 30px;
            padding-top: 22px;
        }

        .btn-prev {
            background: #fff;
            color: var(--teal-900);
            border: 1.5px solid var(--line);
            border-radius: 12px;
            font-weight: 600;
            padding: 12px 22px;
        }

        .btn-prev:hover { background: var(--teal-50); border-color: var(--teal-700); }

        .btn-next {
            background: linear-gradient(135deg, var(--teal-800), var(--teal-700));
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 13px 26px;
            box-shadow: 0 10px 22px #0f7a6c3a;
            transition: transform .15s ease;
        }

        .btn-next:hover:not(:disabled) { transform: translateY(-1px); color: #fff; }
        .btn-next:disabled { background: #a9d3cc; box-shadow: none; color: #fff; opacity: 1; }

        .footer-note {
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            padding: 26px 0 0;
        }

        .alert { border-radius: 16px; margin-bottom: 20px; }

        /* =============== RESPONSIVE =============== */
        @media (max-width: 576px) {
            .content { padding: 20px 14px 32px; }
            .quiz-head { padding: 26px 22px 24px; }
            .quiz-body { padding: 28px 20px 22px; }
            .head-title { font-size: 24px; }
            .question-text { font-size: 22px; margin-bottom: 26px; }
            .option-pill { min-width: 0; width: 100%; }
            .options > div { width: 100%; }
        }

        @media print {
            .quiz-nav { display: none !important; }
        }
    </style>
</head>
<body>

@php
    $pertanyaan = [
        1  => 'Seberapa sering Anda merasa kesal karena hal-hal yang terjadi di luar dugaan?',
        2  => 'Seberapa sering Anda merasa tidak mampu mengendalikan hal penting dalam kehidupan kuliah?',
        3  => 'Seberapa sering Anda merasa sulit berkonsentrasi karena tekanan?',
        4  => 'Seberapa sering Anda sulit tidur atau sering terbangun karena memikirkan kuliah?',
        5  => 'Seberapa sering Anda merasa kewalahan karena beban akademik yang menumpuk?',
        6  => 'Seberapa sering Anda merasa gelisah akibat tugas dan tenggat waktu?',
        7  => 'Seberapa sering Anda merasa lelah secara fisik maupun mental tanpa sebab jelas?',
        8  => 'Seberapa sering Anda merasa cemas menghadapi ujian atau presentasi?',
        9  => 'Seberapa sering Anda menarik diri dari teman atau kegiatan karena merasa tertekan?',
        10 => 'Seberapa sering Anda merasa mudah marah atau sensitif saat menghadapi masalah kuliah?',
    ];

    $pilihan = [
        0 => 'Sangat Tidak Pernah',
        1 => 'Jarang',
        2 => 'Kadang-kadang',
        3 => 'Sering',
        4 => 'Sangat Sering',
    ];

    $total = count($pertanyaan);
@endphp

<main class="content">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali jawaban Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('prediksi.store') }}" method="POST" class="quiz-shell" id="quizForm">
        @csrf

        {{-- Header hijau + progress --}}
        <div class="quiz-head">
            <div class="head-inner">
                <span class="pill-badge">TenangKu · Quiz Prediksi Stres</span>
                <h2 class="head-title">Kenali kondisi dirimu 🌿</h2>
                <p class="head-desc">
                    Jawab setiap pertanyaan sesuai kondisimu satu bulan terakhir.
                    Tidak ada jawaban benar atau salah.
                </p>

                <div class="progress-row">
                    <span id="progressText">Pertanyaan 1 dari {{ $total }}</span>
                    <span id="progressPercent">0%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
            </div>
        </div>

        {{-- Soal --}}
        <div class="quiz-body">
            @foreach ($pertanyaan as $no => $teks)
                <div class="question-step {{ $no === 1 ? 'active' : '' }}" data-step="{{ $no }}">
                    <div class="text-center">
                        <span class="q-number"><i class="bi bi-chat-dots"></i> Soal {{ $no }}</span>
                    </div>

                    <h3 class="question-text">{{ $teks }}</h3>

                    <div class="options">
                        @foreach ($pilihan as $nilai => $label)
                            <div>
                                <input type="radio" class="option-input"
                                       id="q{{ $no }}_{{ $nilai }}"
                                       name="jawaban[{{ $no }}]"
                                       value="{{ $nilai }}"
                                       @checked((string) old("jawaban.$no") === (string) $nilai)>
                                <label for="q{{ $no }}_{{ $nilai }}" class="option-pill">
                                    {{ $label }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="quiz-nav">
                <button type="button" class="btn-prev" id="btnPrev">
                    <i class="bi bi-chevron-left"></i> Sebelumnya
                </button>

                <button type="button" class="btn-next" id="btnNext" disabled>
                    Selanjutnya <i class="bi bi-chevron-right"></i>
                </button>
                <button type="submit" class="btn-next d-none" id="btnSubmit" disabled>
                    <i class="bi bi-check2-circle"></i> Kirim Jawaban
                </button>
            </div>
        </div>
    </form>

    <div class="footer-note">
        TenangKu · Sistem Prediksi Tingkat Stres Mahasiswa
    </div>
</main>

<script>
    (function () {
        var total = {{ $total }};
        var steps = document.querySelectorAll('.question-step');
        var btnPrev = document.getElementById('btnPrev');
        var btnNext = document.getElementById('btnNext');
        var btnSubmit = document.getElementById('btnSubmit');
        var fill = document.getElementById('progressFill');
        var text = document.getElementById('progressText');
        var percentEl = document.getElementById('progressPercent');

        var current = 1;

        function isAnswered(n) {
            return document.querySelector('input[name="jawaban[' + n + ']"]:checked') !== null;
        }

        function countAnswered() {
            var c = 0;
            for (var i = 1; i <= total; i++) { if (isAnswered(i)) c++; }
            return c;
        }

        function render() {
            steps.forEach(function (el) {
                el.classList.toggle('active', Number(el.dataset.step) === current);
            });

            var percent = Math.round((countAnswered() / total) * 100);
            fill.style.width = percent + '%';
            percentEl.textContent = percent + '%';
            text.textContent = 'Pertanyaan ' + current + ' dari ' + total;

            btnPrev.style.visibility = current === 1 ? 'hidden' : 'visible';

            var last = current === total;
            btnNext.classList.toggle('d-none', last);
            btnSubmit.classList.toggle('d-none', !last);

            btnNext.disabled = !isAnswered(current);
            btnSubmit.disabled = countAnswered() < total;
        }

        btnNext.addEventListener('click', function () {
            if (current < total && isAnswered(current)) {
                current++;
                render();
            }
        });

        btnPrev.addEventListener('click', function () {
            if (current > 1) {
                current--;
                render();
            }
        });

        document.querySelectorAll('.option-input').forEach(function (input) {
            input.addEventListener('change', function () {
                render();
                if (current < total) {
                    setTimeout(function () {
                        current++;
                        render();
                    }, 280);
                }
            });
        });

        render();
    })();
</script>

</body>
</html>