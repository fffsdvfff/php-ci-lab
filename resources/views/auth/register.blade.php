
@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')

<div class="card shadow-sm mx-auto" style="max-width: 500px;">

    <div class="card-header">
        <h3>Реєстрація в EduTask</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <x-form.input
                name="name"
                label="Ім'я та прізвище"
                required
                autofocus
            />

            <x-form.input
                name="email"
                label="Електронна пошта"
                type="email"
                required
            />

            <div class="mb-3">
                <label for="group_id" class="form-label">
                    Навчальна група
                </label>

                <select name="group_id"
                        id="group_id"
                        class="form-select @error('group_id') is-invalid @enderror"
                        required>

                    <option value="">Оберіть групу</option>

                    @foreach($groups as $group)
                        <option value="{{ $group->id }}"
                            @selected(old('group_id') == $group->id)>
                            {{ $group->name }}
                        </option>
                    @endforeach

                </select>

                @error('group_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <x-form.input
                name="password"
                label="Пароль"
                type="password"
                required
            />

            <x-form.input
                name="password_confirmation"
                label="Підтвердження пароля"
                type="password"
                required
            />

            <button type="submit" class="btn btn-primary w-100">
                Зареєструватися
            </button>

            <div class="text-center mt-3">
                Вже маєте обліковий запис?
                <a href="{{ route('login') }}">
                    Увійти
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
