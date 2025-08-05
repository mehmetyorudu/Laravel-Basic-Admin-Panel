@extends('layouts.app')

@section('title', 'Kurs Düzenle')
@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('KURS DÜZENLE') }}
    </h2>
@endsection

@section('content')
    <div class="container mt-4">

        <hr>
        <br>
        <div class="mb-3 text-end">
            <a href="{{ route('courseGet') }}" class="btn btn-success">Geri Dön</a>
        </div>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <ul class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form id="courseForm" action="{{ route('courseUpdatePost', ['id' => $course->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <input class="form-control" value="{{ $course->course_title }}" type="text" name="course_title" placeholder="Başlık">
            </div>

            <div class="mb-3">
                <input class="form-control" value="{{ $course->course_content }}" type="text" name="course_content" placeholder="İçerik">
            </div>

            <div class="mb-3">
                <input class="form-control" value="{{ $course->course_must }}" type="number" name="course_must" placeholder="Saat">
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" name="course_confirm" type="checkbox" value="1" id="flexCheckDefault">
                <label class="form-check-label" for="flexCheckDefault">Onaylıyorum</label>
            </div>

            <div class="mb-3">
                <button type="button" id="submitBtn" class="btn btn-primary w-100">Değişiklikleri Kaydet</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById("submitBtn").addEventListener("click", function () {
            const checkbox = document.getElementById("flexCheckDefault");
            if (!checkbox.checked) {
                Swal.fire("Uyarı", "Lütfen önce onay kutusunu işaretleyin.", "warning");
                return;
            }

            Swal.fire({
                title: "Değişiklikleri kaydetmek istiyor musunuz?",
                showDenyButton: true,
                confirmButtonText: "Kaydet",
                denyButtonText: "İptal",
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById("courseForm").submit();
                } else if (result.isDenied) {
                    Swal.fire("Değişiklikler kaydedilmedi", "", "info");
                }
            });
        });
    </script>
@endsection
