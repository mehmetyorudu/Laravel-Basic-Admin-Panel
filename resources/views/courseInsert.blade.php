@extends('layouts.app')

@section('title', 'Kurs Ekle')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('KURS EKLE') }}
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

        <form action="{{ route('courseInsertPost') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row justify-content-center">
            <div class="col-3 mb-3 dd-flex row justify-content-center ">
                <input class="form-control " value="{{ old('course_title') }}" type="text" name="course_title" placeholder="Başlık">
            </div>
            </div>
            <div class="row justify-content-center">
            <div class="col-3 mb-3">
                <input class="form-control" value="{{ old('course_content') }}" type="text" name="course_content" placeholder="İçerik">
            </div>
            </div>
            <div class="row justify-content-center">
            <div class="col-3 mb-3">
                <input class="form-control" value="{{ old('course_must') }}" type="number" name="course_must" placeholder="Saat">
            </div>
            </div>

            <div class="form-check  mb-3">
                <div class="mb-3 d-flex justify-content-center align-items-center">
                    <input class="form-check-input me-2" name="course_confirm" type="checkbox" value="1" id="flexCheckDefault">
                    <label class="form-check-label" for="flexCheckDefault">Onaylıyorum</label>
                </div>
            </div>

            <div class="row justify-content-center">
            <div class="col-3 mb-3">
                <input class="btn btn-primary w-100" type="submit" value="Kurs Ekle">
            </div>
            </div>
        </form>
    </div>
@endsection
