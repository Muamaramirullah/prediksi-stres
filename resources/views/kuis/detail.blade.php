<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @isset($skor)
            Hasil Kuis | TenangKu
        @else
            {{ $quiz['judul'] }} | TenangKu
        @endisset
    </title>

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
            --teal-50: #eef8f6;
            --bg: #f4f8f8;
            --ink: #12262a;
            --muted: #6a7f84;
            --line: #dbe8e6;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Outfit', Arial, sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
        }

        /* =====================================
           HALAMAN KUIS
        ===================================== */

        .content {
            max-width: 960px;
            margin: 0 auto;
            padding: 35px 24px 40px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            color: var(--teal-800);
            font-weight: 600;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--teal-950);
        }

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
            background: linear-gradient(
                120deg,
                var(--teal-950),
                var(--teal-800) 55%,
                var(--teal-500)
            );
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

        .quiz-head::before {
            width: 260px;
            height: 260px;
            top: -110px;
            right: -60px;
        }

        .quiz-head::after {
            width: 170px;
            height: 170px;
            bottom: -90px;
            right: 160px;
        }

        .head-inner {
            position: relative;
            z-index: 1;
        }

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

        .head-title {
            font-size: 30px;
            font-weight: 700;
            margin: 16px 0 6px;
        }

        .head-desc {
            color: #ffffffd0;
            margin: 0 0 22px;
            max-width: 560px;
            font-size: 15.5px;
        }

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

        .quiz-body {
            padding: 40px 44px 30px;
        }

        .question-step {
            display: none;
            min-height: 280px;
        }

        .question-step.active {
            display: block;
            animation: rise .35s ease;
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        /* =====================================
           PILIHAN JAWABAN - VERTIKAL
        ===================================== */

        .options {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            gap: 12px;
            width: 100%;
            max-width: 650px;
            margin: 0 auto;
        }

        .options > div {
            display: block;
            width: 100%;
        }

        .option-input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .option-pill {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
            min-height: 58px;
            padding: 16px 22px;
            border: 1.5px solid var(--line);
            background: var(--teal-50);
            color: var(--teal-900);
            font-size: 16px;
            font-weight: 600;
            text-align: left;
            border-radius: 14px;
            cursor: pointer;
            transition: all .18s ease;
            user-select: none;
            margin: 0;
        }

        .option-pill:hover {
            border-color: var(--teal-700);
            background: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px #0f7a6c18;
        }

        .option-input:checked + .option-pill {
            background: linear-gradient(
                135deg,
                var(--teal-700),
                var(--teal-900)
            );
            border-color: var(--teal-900);
            color: #fff;
            box-shadow: 0 8px 20px #0a524933;
        }

        .option-input:focus-visible + .option-pill {
            outline: 3px solid #17a89a66;
            outline-offset: 3px;
        }

        .quiz-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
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

        .btn-prev:hover {
            background: var(--teal-50);
            border-color: var(--teal-700);
        }

        .btn-next {
            background: linear-gradient(
                135deg,
                var(--teal-800),
                var(--teal-700)
            );
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 13px 26px;
            box-shadow: 0 10px 22px #0f7a6c3a;
            transition: transform .15s ease;
        }

        .btn-next:hover:not(:disabled) {
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-next:disabled {
            background: #a9d3cc;
            box-shadow: none;
            color: #fff;
            opacity: 1;
            cursor: not-allowed;
        }

        .footer-note {
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            padding: 26px 0 0;
        }

        /* =====================================
           HALAMAN HASIL KUIS
        ===================================== */

        .result-container {
            max-width: 760px;
            margin: 45px auto;
            padding: 20px;
        }

        .result-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 28px;
            padding: 42px;
            text-align: center;
            box-shadow: 0 20px 50px #0a52491a;
        }

        .result-icon {
            width: 85px;
            height: 85px;
            margin: 0 auto 22px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: var(--teal-100);
            color: var(--teal-700);
            font-size: 36px;
        }

        .result-label {
            color: var(--teal-700);
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .12em;
        }

        .result-card h1 {
            font-weight: 800;
            font-size: 30px;
            margin: 12px 0;
        }

        .result-description {
            color: var(--muted);
            line-height: 1.7;
            max-width: 540px;
            margin: 0 auto;
        }

        .score {
            font-size: 52px;
            font-weight: 800;
            color: var(--teal-700);
            margin: 28px 0 0;
        }

        .score-max {
            font-size: 22px;
            color: var(--muted);
        }

        .score-caption {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 24px;
        }

        .result-progress {
            height: 14px;
            background: #e8f1ef;
            border-radius: 20px;
            overflow: hidden;
        }

        .result-progress-bar {
            height: 100%;
            background: linear-gradient(
                90deg,
                var(--teal-800),
                var(--teal-500)
            );
            border-radius: 20px;
            transition: width .5s ease;
        }

        .info-box {
            padding: 17px;
            border-radius: 14px;
            background: var(--teal-50);
            border: 1px solid var(--teal-100);
            color: var(--teal-900);
            text-align: left;
            font-size: 14px;
            line-height: 1.7;
            margin: 28px 0;
        }

        .btn-primary-custom {
            display: block;
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            color: #fff;
            background: var(--teal-700);
            text-decoration: none;
            font-weight: 700;
            transition: .2s;
        }

        .btn-primary-custom:hover {
            background: var(--teal-950);
            color: #fff;
        }

        .btn-secondary-custom {
            display: block;
            width: 100%;
            padding: 13px;
            border-radius: 12px;
            border: 1px solid var(--line);
            color: var(--teal-900);
            background: #fff;
            text-decoration: none;
            font-weight: 600;
            margin-top: 12px;
        }

        .btn-secondary-custom:hover {
            background: var(--teal-50);
            color: var(--teal-950);
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 576px) {
            .content {
                padding: 20px 14px 32px;
            }

            .quiz-head {
                padding: 26px 22px 24px;
            }

            .quiz-body {
                padding: 28px 20px 22px;
            }

            .head-title {
                font-size: 24px;
            }

            .question-text {
                font-size: 22px;
                margin-bottom: 26px;
            }

            .options {
                gap: 10px;
            }

            .option-pill {
                width: 100%;
                min-width: 0;
                min-height: 54px;
                padding: 14px 16px;
                font-size: 15px;
            }

            .quiz-nav {
                flex-wrap: wrap;
            }

            .quiz-nav button {
                font-size: 13px;
                padding: 11px 15px;
            }

            .result-container {
                margin: 20px auto;
                padding: 14px;
            }

            .result-card {
                padding: 28px 20px;
            }

            .result-card h1 {
                font-size: 25px;
            }

            .score {
                font-size: 42px;
            }
        }
    </style>
</head>

<body>

@php
    $pilihan = [
        0 => 'Sangat Tidak Pernah',
        1 => 'Jarang',
        2 => 'Kadang-kadang',
        3 => 'Sering',
        4 => 'Sangat Sering',
    ];

    $total = count($pertanyaan);
@endphp

{{-- =====================================================
     TAMPILAN HASIL KUIS
===================================================== --}}

@isset($skor)

    <main class="result-container">

        <div class="result-card">

            <div class="result-icon">
                <i class="bi bi-check2-circle"></i>
            </div>

            <div class="result-label">
                TenangKu · Hasil Kuis
            </div>

            <h1>Kuis Berhasil Diselesaikan!</h1>

            <p class="result-description">
                Kamu telah menyelesaikan
                <strong>{{ $quiz['judul'] }}</strong>.
                Terima kasih sudah meluangkan waktu untuk mengenali
                kondisi dirimu.
            </p>

            <div class="score">
                {{ $skor }}

                <span class="score-max">
                    / {{ $skorMaksimal }}
                </span>
            </div>

            <div class="score-caption">
                Total skor jawaban
            </div>

            <div class="result-progress">
                <div
                    class="result-progress-bar"
                    role="progressbar"
                    style="width: {{ $persentase }}%"
                    aria-valuenow="{{ $persentase }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                ></div>
            </div>

            <p class="mt-3 fw-semibold">
                {{ $persentase }}% dari skor maksimum
            </p>

            <div class="text-secondary small">
                {{ $jumlahPertanyaan }} pertanyaan telah dijawab.
            </div>

            <div class="info-box">
                <i class="bi bi-info-circle-fill me-2"></i>

                <strong>Informasi:</strong>

                Skor ini merupakan ringkasan jawaban untuk refleksi diri,
                bukan diagnosis medis atau psikologis. Hasil ini belum
                merupakan prediksi dari model Machine Learning.
            </div>

            {{-- Tombol diubah: "Kembali ke Pilihan Kuis" -> "Ke Riwayat Kuis".
                 Sesuaikan nama route 'kuis.riwayat' dengan route riwayat di web.php Anda. --}}
            <a href="{{ route('kuis.riwayat') }}" class="btn-primary-custom">
                <i class="bi bi-clock-history me-1"></i>
                Ke Riwayat Kuis
            </a>

            <a href="{{ route('dashboard') }}" class="btn-secondary-custom">
                <i class="bi bi-house me-1"></i>
                Kembali ke Dashboard
            </a>

        </div>

        <div class="footer-note">
            TenangKu · Sistem Prediksi Tingkat Stres Mahasiswa
        </div>

    </main>

{{-- =====================================================
     TAMPILAN PERTANYAAN KUIS
===================================================== --}}

@else

    <main class="content">

        <a href="{{ route('kuis.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Pilihan Kuis
        </a>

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

        @if ($total > 0)

            <form
                action="{{ route('kuis.hasil', ['jenis' => $jenis]) }}"
                method="POST"
                class="quiz-shell"
                id="quizForm"
            >

                @csrf

                <div class="quiz-head">

                    <div class="head-inner">

                        <span class="pill-badge">
                            TenangKu · {{ $quiz['kategori'] }}
                        </span>

                        <h2 class="head-title">
                            {{ $quiz['judul'] }}
                        </h2>

                        <p class="head-desc">
                            {{ $quiz['deskripsi'] }}
                            Jawablah sesuai kondisi yang kamu alami.
                        </p>

                        <div class="progress-row">
                            <span id="progressText">
                                Pertanyaan 1 dari {{ $total }}
                            </span>

                            <span id="progressPercent">
                                0%
                            </span>
                        </div>

                        <div class="progress-track">
                            <div
                                class="progress-fill"
                                id="progressFill"
                            ></div>
                        </div>

                    </div>

                </div>

                <div class="quiz-body">

                    @foreach ($pertanyaan as $no => $teks)

                        <div
                            class="question-step {{ $loop->first ? 'active' : '' }}"
                            data-step-index="{{ $loop->index }}"
                            data-question-key="{{ $no }}"
                        >

                            <div class="text-center">
                                <span class="q-number">
                                    <i class="bi bi-chat-dots"></i>
                                    Soal {{ $loop->iteration }}
                                </span>
                            </div>

                            <h3 class="question-text">
                                {{ $teks }}
                            </h3>

                            {{-- PILIHAN JAWABAN VERTIKAL --}}

                            <div class="options">

                                @foreach ($pilihan as $nilai => $label)

                                    <div>

                                        <input
                                            type="radio"
                                            class="option-input"
                                            id="q{{ $no }}_{{ $nilai }}"
                                            name="jawaban[{{ $no }}]"
                                            value="{{ $nilai }}"
                                            @checked(
                                                (string) old("jawaban.$no") === (string) $nilai
                                            )
                                        >

                                        <label
                                            for="q{{ $no }}_{{ $nilai }}"
                                            class="option-pill"
                                        >
                                            {{ $label }}
                                        </label>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    @endforeach

                    <div class="quiz-nav">

                        <button
                            type="button"
                            class="btn-prev"
                            id="btnPrev"
                        >
                            <i class="bi bi-chevron-left"></i>
                            Sebelumnya
                        </button>

                        <button
                            type="button"
                            class="btn-next"
                            id="btnNext"
                            disabled
                        >
                            Selanjutnya
                            <i class="bi bi-chevron-right"></i>
                        </button>

                        <button
                            type="submit"
                            class="btn-next d-none"
                            id="btnSubmit"
                            disabled
                        >
                            <i class="bi bi-check2-circle"></i>
                            Kirim Jawaban
                        </button>

                    </div>

                </div>

            </form>

        @else

            <div class="alert alert-warning">
                Belum ada pertanyaan untuk kuis ini.
            </div>

        @endif

        <div class="footer-note">
            TenangKu · Sistem Prediksi Tingkat Stres Mahasiswa
        </div>

    </main>

@endisset

{{-- =====================================================
     JAVASCRIPT NAVIGASI KUIS
===================================================== --}}

@unless(isset($skor))

<script>
(function () {

    const form = document.getElementById('quizForm');

    if (!form) {
        return;
    }

    const steps = Array.from(
        document.querySelectorAll('.question-step')
    );

    const total = steps.length;

    if (total === 0) {
        return;
    }

    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');
    const btnSubmit = document.getElementById('btnSubmit');

    const fill = document.getElementById('progressFill');
    const progressText = document.getElementById('progressText');
    const percentEl = document.getElementById('progressPercent');

    let current = 0;
    let autoAdvanceTimer = null;

    /*
     * Memeriksa apakah pertanyaan sudah dijawab.
     */
    function isAnswered(index) {

        const questionKey = steps[index].dataset.questionKey;

        return form.querySelector(
            'input[name="jawaban[' + questionKey + ']"]:checked'
        ) !== null;

    }

    /*
     * Menghitung jumlah pertanyaan yang sudah dijawab.
     */
    function countAnswered() {

        let count = 0;

        steps.forEach(function (step, index) {

            if (isAnswered(index)) {
                count++;
            }

        });

        return count;

    }

    /*
     * Memperbarui tampilan pertanyaan dan progress.
     */
    function render() {

        steps.forEach(function (element, index) {

            element.classList.toggle(
                'active',
                index === current
            );

        });

        const answered = countAnswered();

        const percent = Math.round(
            (answered / total) * 100
        );

        fill.style.width = percent + '%';

        percentEl.textContent = percent + '%';

        progressText.textContent =
            'Pertanyaan ' + (current + 1) + ' dari ' + total;

        btnPrev.style.visibility =
            current === 0 ? 'hidden' : 'visible';

        const last = current === total - 1;

        btnNext.classList.toggle('d-none', last);

        btnSubmit.classList.toggle('d-none', !last);

        btnNext.disabled = !isAnswered(current);

        btnSubmit.disabled = answered < total;

    }

    /*
     * Tombol pertanyaan selanjutnya.
     */
    btnNext.addEventListener('click', function () {

        if (current < total - 1 && isAnswered(current)) {

            if (autoAdvanceTimer) {
                clearTimeout(autoAdvanceTimer);
            }

            current++;

            render();

        }

    });

    /*
     * Tombol pertanyaan sebelumnya.
     */
    btnPrev.addEventListener('click', function () {

        if (current > 0) {

            if (autoAdvanceTimer) {
                clearTimeout(autoAdvanceTimer);
            }

            current--;

            render();

        }

    });

    /*
     * Ketika mahasiswa memilih jawaban.
     */
    form.querySelectorAll('.option-input').forEach(function (input) {

        input.addEventListener('change', function () {

            if (autoAdvanceTimer) {
                clearTimeout(autoAdvanceTimer);
            }

            render();

            /*
             * Pindah otomatis setelah memilih jawaban,
             * kecuali jika berada di pertanyaan terakhir.
             */
            if (current < total - 1) {

                autoAdvanceTimer = setTimeout(function () {

                    if (isAnswered(current)) {

                        current++;

                        render();

                    }

                }, 280);

            }

        });

    });

    /*
     * Cegah pengiriman sebelum seluruh pertanyaan dijawab.
     */
    form.addEventListener('submit', function (event) {

        if (countAnswered() < total) {

            event.preventDefault();

            alert('Silakan jawab semua pertanyaan terlebih dahulu.');

            const firstUnanswered = steps.findIndex(function (step, index) {

                return !isAnswered(index);

            });

            if (firstUnanswered !== -1) {

                current = firstUnanswered;

                render();

            }

        }

    });

    /*
     * Tampilkan pertanyaan pertama.
     */
    render();

})();
</script>

@endunless

</body>
</html>