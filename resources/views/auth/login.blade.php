
@extends('layouts.app')

@section('title', 'Вхід у систему')

@section('content')

<div class="card shadow-sm mx-auto" style="max-width: 500px;">

    <div class="card-header">
        <h2>Вхід у систему EduTask</h2>
    </div>

    <div class="card-body">

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <x-form.input
                name="email"
                label="Електронна пошта"
                type="email"
                required
            />

            <div class="mb-3">
                <label for="password" class="form-label">
                    Пароль
                </label>

                <input type="password"
                       name="password"
                       id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required>

                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Увійти
            </button>

            <a href="{{ route('home') }}"
               class="btn btn-secondary">
                Скасувати
            </a>

        </form>

    </div>
</div>

@endsection
