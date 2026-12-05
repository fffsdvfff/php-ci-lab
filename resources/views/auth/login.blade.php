@extends('layouts.app')

@section('title', 'Вхід у систему')

@section('content')

<div class="card shadow-sm mx-auto" style="max-width: 500px;">

    <div class="card-header">
        <h3>Вхід у систему EduTask</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <x-form.input
                name="email"
                label="Електронна пошта"
                type="email"
                required
                autofocus
            />

            <x-form.input
                name="password"
                label="Пароль"
                type="password"
                required
            />

            <div class="mb-3 form-check">
                <input type="checkbox"
                       class="form-check-input"
                       id="remember"
                       name="remember">

                <label class="form-check-label" for="remember">
                    Запам'ятати мене
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Увійти
            </button>

            <div class="text-center mt-3">
                Ще немає облікового запису?
                <a href="{{ route('register') }}">
                    Зареєструватися
                </a>
            </div>

        </form>

    </div>
</div>

@endsection

