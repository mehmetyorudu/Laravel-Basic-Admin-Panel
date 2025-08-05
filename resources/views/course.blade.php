@extends('layouts.app')

@section('title', 'Kurslar')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('KURSLAR') }}
    </h2>
@endsection

@section('content')
    <div class="container mt-4 d-flex justify-content-end gap-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Çıkış Yap</button>
        </form>

        <a href="{{ route('courseInsert') }}" class="btn btn-success">Kurs Ekle</a>
    </div>


    <br>

    <div class="row">
        @foreach($data['course'] as $key)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $key->course_title }}</h5>
                        <p class="card-text flex-grow-1">{{ $key->course_content }}</p>
                        <p><strong>Süre:</strong> {{ $key->course_must }} saat</p>
                        <br>
                        <div class="mt-auto d-flex justify-content-between">

                            <a href="{{ route('courseUpdate', ['id' => $key->id]) }}" class="btn btn-primary btn-m">Düzenle</a>

                            <form id="delete-form-{{ $key->id }}" action="{{ route('courseDelete', ['id' => $key->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-m" onclick="confirmDelete({{ $key->id }})">Sil</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: "Emin misiniz?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Evet, sil!",
                cancelButtonText: "İptal"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Silindi!",
                        text: "Kayıt başarıyla silindi.",
                        icon: "success",
                        showConfirmButton: false,
                        timer: 1000
                    }).then(() => {
                        document.getElementById('delete-form-' + id).submit();
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire({
                        title: "İptal Edildi",
                        text: "Kayıt silinmedi :)",
                        icon: "error"
                    });
                }
            });
        }
    </script>
@endsection
