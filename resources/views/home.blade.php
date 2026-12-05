
@extends('layouts.app')

@section('title', 'Головна сторінка')

@section('content')
    <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
        <h1 class="display-5 fw-bold">Вітаємо в EduTask!</h1>

        <p class="col-md-8 fs-4">
            Система управління навчальним процесом,
            курсами, завданнями та роботами студентів.
        </p>

        <a href="{{ route('courses.index') }}"
           class="btn btn-primary btn-lg">
            Перейти до курсів
        </a>
    </div>
@endsection
