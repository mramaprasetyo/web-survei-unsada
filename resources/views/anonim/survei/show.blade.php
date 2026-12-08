<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $survey->title }} - Survei Anonim UNSADA</title>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F5F7FF;
            color: #172B4D;
        }

        .header {
            background: #004680;
            color: white;
            padding: 18px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
            background: white;
            border-radius: 7px;
            padding: 3px;
        }

        .brand h2 {
            font-size: 14px;
        }

        .brand p {
            font-size: 11px;
            color: #D5E5F5;
            margin-top: 4px;
        }

        .back-link {
            color: white;
            text-decoration: none;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px 50px;
        }

        .anonymous-note {
            background: #E8F1FA;
            border: 1px solid #C6D9EC;
            color: #004680;
            padding: 15px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.7;
        }

        .survey-header {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 22px;
            border: 1px solid #E1E7F0;
        }

        .survey-header h1 {
            color: #004680;
            font-size: 24px;
            margin-bottom: 13px;
        }

        .survey-description {
            color: #64748B;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .survey-info {
            margin-top: 18px;
            padding-top: 15px;
            border-top: 1px solid #E1E7F0;
            color: #64748B;
            font-size: 12px;
        }

        .survey-item {
            background: white;
            border: 1px solid #E1E7F0;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 17px;
        }

        .question-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .required {
            color: #D9363E;
        }

        .optional {
            color: #64748B;
            font-size: 12px;
            font-weight: normal;
        }

        .rating-options {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .rating-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            color: #64748B;
            font-size: 12px;
        }

        .rating-option input {
            width: 20px;
            height: 20px;
            accent-color: #004680;
            cursor: pointer;
        }

        textarea {
            width: 100%;
            min-height: 120px;
            padding: 13px;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            resize: vertical;
            outline: none;
        }

        textarea:focus,
        input[type="file"]:focus {
            border-color: #004680;
        }

        .description-content {
            color: #475569;
            line-height: 1.8;
            font-size: 14px;
            white-space: pre-line;
        }

        .element-image {
            width: 100%;
            max-height: 450px;
            object-fit: contain;
            border-radius: 8px;
            margin-top: 8px;
        }

        .image-caption {
            color: #64748B;
            font-size: 12px;
            margin-top: 9px;
            text-align: center;
        }

        .feedback-upload {
            margin-top: 20px;
        }

        .feedback-upload label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .feedback-upload input {
            font-size: 13px;
            max-width: 100%;
        }

        .form-note {
            color: #64748B;
            font-size: 12px;
            margin-top: 8px;
        }

        .submit-area {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
        }

        .submit-button {
            background: #004680;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #00365F;
        }

        .alert {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .header {
                padding: 15px;
            }

            .brand h2 {
                font-size: 12px;
            }

            .back-link {
                font-size: 11px;
            }

            .container {
                margin-top: 20px;
                padding: 0 13px 35px;
            }

            .survey-header,
            .survey-item {
                padding: 20px;
            }

            .survey-header h1 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    <header class="header">

        <div class="brand">
            <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA">

            <div>
                <h2>Universitas Darma Persada</h2>
                <p>Pengisian Survei Anonim</p>
            </div>
        </div>

        <a href="{{ route('survei.anonim') }}" class="back-link">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali
        </a>

    </header>

    <main class="container">

        <div class="anonymous-note">
            <strong>Mode Responden Anonim</strong><br>
            Kamu tidak perlu masuk atau mengisi identitas. Jawaban akan disimpan
            tanpa dikaitkan dengan akun maupun kategori responden.
        </div>

        <section class="survey-header">

            <h1>{{ $survey->title }}</h1>

            @if($survey->description)
                <p class="survey-description">{{ $survey->description }}</p>
            @endif

            <div class="survey-info">
                Dibuat oleh:
                {{ $survey->admin->name ?? 'Admin UNSADA' }}
            </div>

        </section>

        @if($errors->any())
            <div class="alert">
                <strong>Periksa kembali jawaban kamu:</strong>

                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('survei.anonim.store', $survey->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            @php
                $surveyItems = collect($survey->questions)
                    ->map(function ($question) {
                        $question->display_type = 'question';
                        return $question;
                    })
                    ->concat(
                        collect($survey->elements)->map(function ($element) {
                            $element->display_type = 'element';
                            return $element;
                        })
                    )
                    ->sortBy('order_number')
                    ->values();
            @endphp

            @foreach($surveyItems as $item)

                <section class="survey-item">

                    @if($item->display_type === 'question')

                        <div class="question-title">
                            {{ $item->question_text }}

                            @if($item->is_required)
                                <span class="required">*</span>
                            @else
                                <span class="optional">(Opsional)</span>
                            @endif
                        </div>

                        @if($item->question_type === 'rating')

                            <div class="rating-options">

                                @for($i = 1; $i <= 5; $i++)

                                    <label class="rating-option">
                                        <input
                                            type="radio"
                                            name="answers[{{ $item->id }}]"
                                            value="{{ $i }}"
                                            {{ old('answers.' . $item->id) == $i ? 'checked' : '' }}
                                            {{ $item->is_required ? 'required' : '' }}
                                        >
                                        <span>{{ $i }}</span>
                                    </label>

                                @endfor

                            </div>

                            <p class="form-note">
                                Skala penilaian 1 sampai 5.
                            </p>

                        @elseif($item->question_type === 'text')

                            <textarea
                                name="answers[{{ $item->id }}]"
                                placeholder="Tuliskan jawaban kamu..."
                                {{ $item->is_required ? 'required' : '' }}
                            >{{ old('answers.' . $item->id) }}</textarea>

                        @endif

                    @elseif($item->display_type === 'element')

                        @if($item->element_type === 'description')

                            <div class="description-content">
                                {{ $item->content }}
                            </div>

                        @elseif($item->element_type === 'image')

                            @if($item->image_path)
                                <img
                                    src="{{ asset('storage/' . $item->image_path) }}"
                                    alt="{{ $item->image_caption ?? 'Gambar survei' }}"
                                    class="element-image"
                                >
                            @endif

                            @if($item->image_caption)
                                <p class="image-caption">
                                    {{ $item->image_caption }}
                                </p>
                            @endif

                        @elseif($item->element_type === 'feedback')

                            <div class="question-title">
                                {{ $item->content ?: 'Kritik dan Saran' }}
                                <span class="optional">(Opsional)</span>
                            </div>

                            <textarea
                                name="feedback"
                                placeholder="Tuliskan kritik dan saran kamu..."
                            >{{ old('feedback') }}</textarea>

                            @if($survey->allow_image_feedback)

                                <div class="feedback-upload">

                                    <label for="feedback_image">
                                        Unggah Gambar Pendukung (Opsional)
                                    </label>

                                    <input
                                        type="file"
                                        name="feedback_image"
                                        id="feedback_image"
                                        accept="image/jpeg,image/png,image/jpg,image/webp"
                                    >

                                    <p class="form-note">
                                        Format JPG, JPEG, PNG, atau WEBP.
                                        Maksimal 5 MB.
                                    </p>

                                </div>

                            @endif

                        @endif

                    @endif

                </section>

            @endforeach

            <div class="submit-area">
                <button type="submit" class="submit-button">
                    Kirim Jawaban
                </button>
            </div>

        </form>

    </main>

</body>
</html>
