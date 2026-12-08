<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gunakan Template - UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F5F7FF;
            color: #172B4D;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
        }

        .main-content {
            margin-left: 260px;
            padding: 32px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 25px;
        }

        .subtitle {
            color: #64748B;
            margin: 0;
        }

        .template-label {
            display: inline-block;
            background: #E8F1FA;
            color: #004680;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .editor-card {
            background: white;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label,
        .field-label {
            display: block;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input[type="text"],
        input[type="datetime-local"],
        textarea,
        select {
            width: 100%;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 12px 13px;
            font-family: inherit;
            font-size: 14px;
            color: #172B4D;
            background: white;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #004680;
        }

        .target-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 22px;
        }

        .target-option,
        .check-option {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: #004680;
        }

        .date-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .question-card {
            border: 1px solid #E1E7F0;
            background: #FAFBFE;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 15px;
        }

        .question-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .question-number {
            font-weight: 700;
            color: #004680;
        }

        .remove-question {
            border: 0;
            background: #FEE2E2;
            color: #B91C1C;
            border-radius: 7px;
            padding: 8px 12px;
            cursor: pointer;
        }

        .question-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 12px;
        }

        .question-bottom select {
            width: auto;
            min-width: 180px;
        }

        .add-question {
            border: 1px dashed #004680;
            color: #004680;
            background: #E8F1FA;
            padding: 12px 16px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .button-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .right-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-cancel {
            background: #E2E8F0;
            color: #334155;
        }

        .btn-draft {
            background: white;
            color: #004680;
            border: 1px solid #004680;
        }

        .btn-publish {
            background: #004680;
            color: white;
        }

        .error-box {
            background: #FEE2E2;
            color: #991B1B;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        @media(max-width: 900px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .date-grid {
                grid-template-columns: 1fr;
            }
        }
/* Menyesuaikan ukuran logo sidebar UNSADA */
.sidebar img {
    width: 45px !important;
    height: 45px !important;
    max-width: 45px !important;
    object-fit: contain;
}


/* =====================================
   SIDEBAR ADMIN UNSADA
===================================== */

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100vh;
    background: #004680;
    padding: 25px 20px;
    z-index: 1000;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 35px;
}

.brand img {
    width: 45px;
    height: 45px;
    object-fit: contain;
    flex-shrink: 0;
}

.brand-info h3 {
    color: white;
    font-size: 16px;
    font-weight: 700;
    margin: 0;
    line-height: 1.4;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    color: white;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    border-radius: 8px;
}

.menu a:hover {
    background: rgba(255,255,255,0.15);
}

.menu .material-symbols-outlined {
    font-size: 21px;
}

.main-content {
    margin-left: 260px;
    width: calc(100% - 260px);
    min-height: 100vh;
    padding: 32px;
}

/* =====================================
   POSISI KONTEN UTAMA
===================================== */

.main-content {
    margin-left: 260px;
    width: calc(100% - 260px);
    min-height: 100vh;
    padding: 32px;
}

.sidebar a,
.sidebar button {
    text-decoration: none;
}

@media (max-width: 900px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main-content {
        margin-left: 0;
        width: 100%;
    }
}

    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">
        <div class="brand-info">
            <h3>Universitas Darma Persada</h3>
        </div>
    </div>

    <nav class="menu">
        <a href="{{ route('admin.bank-survei') }}">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali ke Bank Survei
        </a>
    </nav>
</aside>

<main class="main-content">

    <div class="page-header">
        <div>
            <h1>Gunakan Template</h1>
            <p class="subtitle">
                Sesuaikan template terlebih dahulu sebelum membuat survei baru.
            </p>
        </div>

    </div>

    @if ($errors->any())
        <div class="error-box">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.survei.store') }}" method="POST">
        @csrf

        <div class="editor-card">
            <h2 class="section-title">Informasi Survei</h2>

            <div class="form-group">
                <label for="surveyTitle">Judul Survei</label>
                <input
                    type="text"
                    id="surveyTitle"
                    name="title"
                    value="{{ old('title', $template->name) }}"
                    placeholder="Masukkan judul survei"
                >
            </div>

            <div class="form-group">
                <label for="surveyDescription">Deskripsi Survei</label>
                <textarea
                    id="surveyDescription"
                    name="description"
                    placeholder="Masukkan deskripsi survei"
                >{{ old('description', $template->description) }}</textarea>
            </div>
        </div>

        <div class="editor-card">
            <h2 class="section-title">Target Responden</h2>

            <div class="target-list">
                @php
                    $categories = [
                        'mahasiswa' => 'Mahasiswa',
                        'dosen' => 'Dosen',
                        'karyawan' => 'Karyawan',
                        'alumni' => 'Alumni',
                        'lainnya' => 'Lainnya',
                    ];

                    $selectedTargets = old('targets', []);
                @endphp

                @foreach ($categories as $value => $label)
                    <label class="target-option">
                        <input
                            type="checkbox"
                            name="targets[]"
                            value="{{ $value }}"
                            class="target-category"
                            {{ in_array($value, $selectedTargets) ? 'checked' : '' }}
                        >
                        {{ $label }}
                    </label>
                @endforeach
            </div>

            <div style="margin-top:18px">
                <label class="check-option">
                    <input
                        type="checkbox"
                        name="target_undecided"
                        value="1"
                        id="targetUndecided"
                        {{ old('target_undecided') ? 'checked' : '' }}
                    >
                    Belum Ditentukan (khusus Draft)
                </label>
            </div>
        </div>

        <div class="editor-card">
            <h2 class="section-title">Periode Survei</h2>

            <div class="date-grid">
                <div class="form-group">
                    <label for="startDate">Tanggal Mulai</label>
                    <input
                        type="datetime-local"
                        name="start_date"
                        id="startDate"
                        value="{{ old('start_date') }}"
                    >
                </div>

                <div class="form-group">
                    <label for="endDate">Tanggal Berakhir</label>
                    <input
                        type="datetime-local"
                        name="end_date"
                        id="endDate"
                        value="{{ old('end_date') }}"
                    >
                </div>
            </div>

            <label class="check-option">
                <input
                    type="checkbox"
                    name="no_deadline"
                    value="1"
                    id="noDeadline"
                    {{ old('no_deadline') ? 'checked' : '' }}
                >
                Survei tidak memiliki batas waktu
            </label>

            <div style="margin-top:18px">
                <label class="check-option">
                    <input
                        type="checkbox"
                        name="allow_image_feedback"
                        value="1"
                        {{ old('allow_image_feedback') ? 'checked' : '' }}
                    >
                    Izinkan responden mengunggah gambar pada Kritik & Saran
                </label>
            </div>
        </div>

        <div class="editor-card">
            <h2 class="section-title">Daftar Pertanyaan</h2>

            <p class="subtitle" style="margin-bottom:20px">
                Pertanyaan dari template dapat diubah, ditambah, atau dihapus.
            </p>

            <div id="questionsContainer">
                @foreach ($template->questions as $index => $question)
                    <div class="question-card">
                        <div class="question-top">
                            <span class="question-number">
                                Pertanyaan {{ $index + 1 }}
                            </span>

                            <button
                                type="button"
                                class="remove-question"
                                onclick="removeQuestion(this)"
                            >
                                Hapus
                            </button>
                        </div>

                        <div class="form-group">
                            <label>Isi Pertanyaan</label>
                            <textarea
                                name="questions[{{ $index }}][question_text]"
                                required
                            >{{ old("questions.$index.question_text", $question->question_text) }}</textarea>
                        </div>

                        <div class="question-bottom">
                            <div>
                                <label class="field-label">Jenis Pertanyaan</label>
                                <select name="questions[{{ $index }}][question_type]">
                                    <option value="rating"
                                        {{ old("questions.$index.question_type", $question->question_type) === 'rating' ? 'selected' : '' }}>
                                        Rating 1–5
                                    </option>
                                    <option value="text"
                                        {{ old("questions.$index.question_type", $question->question_type) === 'text' ? 'selected' : '' }}>
                                        Esai / Teks
                                    </option>
                                </select>
                            </div>

                            <label class="check-option">
                                <input
                                    type="checkbox"
                                    name="questions[{{ $index }}][is_required]"
                                    value="1"
                                    {{ old("questions.$index.is_required", $question->is_required) ? 'checked' : '' }}
                                >
                                Wajib dijawab
                            </label>
                        </div>

                        <input
                            type="hidden"
                            name="questions[{{ $index }}][order_number]"
                            value="{{ $index + 1 }}"
                            class="order-number"
                        >
                    </div>
                @endforeach
            </div>

            <button type="button" class="add-question" onclick="addQuestion()">
                + Tambah Pertanyaan
            </button>
        </div>

        <div class="editor-card">
            <h2 class="section-title">Kritik & Saran</h2>

            <div class="form-group">
                <label for="feedbackPrompt">Judul bagian Kritik & Saran</label>
                <input
                    type="text"
                    name="feedback_prompt"
                    id="feedbackPrompt"
                    value="{{ old('feedback_prompt', 'Kritik & Saran') }}"
                >
            </div>
        </div>

        <div class="editor-card">
            <div class="button-area">
                <a href="{{ route('admin.bank-survei') }}" class="btn btn-cancel">
                    Batal
                </a>

                <div class="right-buttons">
                    <button
                        type="submit"
                        name="action"
                        value="draft"
                        class="btn btn-draft"
                    >
                        Simpan sebagai Draft
                    </button>

                    <button
                        type="submit"
                        name="action"
                        value="publish"
                        class="btn btn-publish"
                    >
                        Publikasi Survei
                    </button>
                </div>
            </div>
        </div>

    </form>
</main>

<script>
    let questionCounter = {{ $template->questions->count() }};

    function addQuestion() {
        const container = document.getElementById('questionsContainer');
        const index = questionCounter++;

        const card = document.createElement('div');
        card.className = 'question-card';

        card.innerHTML = `
            <div class="question-top">
                <span class="question-number">Pertanyaan Baru</span>
                <button type="button" class="remove-question"
                    onclick="removeQuestion(this)">Hapus</button>
            </div>

            <div class="form-group">
                <label>Isi Pertanyaan</label>
                <textarea
                    name="questions[${index}][question_text]"
                    placeholder="Tuliskan pertanyaan..."
                    required
                ></textarea>
            </div>

            <div class="question-bottom">
                <div>
                    <label class="field-label">Jenis Pertanyaan</label>
                    <select name="questions[${index}][question_type]">
                        <option value="rating">Rating 1–5</option>
                        <option value="text">Esai / Teks</option>
                    </select>
                </div>

                <label class="check-option">
                    <input
                        type="checkbox"
                        name="questions[${index}][is_required]"
                        value="1"
                        checked
                    >
                    Wajib dijawab
                </label>
            </div>

            <input
                type="hidden"
                name="questions[${index}][order_number]"
                value="${index + 1}"
                class="order-number"
            >
        `;

        container.appendChild(card);
        updateQuestionNumbers();
    }

    function removeQuestion(button) {
        button.closest('.question-card').remove();
        updateQuestionNumbers();
    }

    function updateQuestionNumbers() {
        const cards = document.querySelectorAll('.question-card');

        cards.forEach((card, index) => {
            card.querySelector('.question-number').textContent =
                'Pertanyaan ' + (index + 1);

            card.querySelector('.order-number').value = index + 1;
        });
    }

    const targetUndecided = document.getElementById('targetUndecided');
    const targetCategories = document.querySelectorAll('.target-category');

    targetUndecided.addEventListener('change', function () {
        if (this.checked) {
            targetCategories.forEach(item => item.checked = false);
        }
    });

    targetCategories.forEach(item => {
        item.addEventListener('change', function () {
            if (this.checked) {
                targetUndecided.checked = false;
            }
        });
    });

    const noDeadline = document.getElementById('noDeadline');
    const endDate = document.getElementById('endDate');

    function updateEndDate() {
        endDate.disabled = noDeadline.checked;

        if (noDeadline.checked) {
            endDate.value = '';
        }
    }

    noDeadline.addEventListener('change', updateEndDate);
    updateEndDate();
</script>

</body>
</html>
