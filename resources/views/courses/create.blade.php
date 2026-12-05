
@extends('layouts.app')

@section('title', 'Додати курс')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white">
        <h2>Створення нового курсу</h2>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                Виправте помилки у формі нижче.
            </div>
        @endif

        <form action="{{ route('courses.store') }}" method="POST" novalidate>
            @csrf

            <x-form.input
                name="title"
                label="Назва курсу"
                required
            />

            <div class="mb-3">
                <label for="description" class="form-label">
                    Опис курсу
                </label>

                <textarea name="description"
                          id="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="4">{{ old('description') }}</textarea>

                @error('description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <x-form.input
                name="semester"
                label="Семестр"
                type="number"
                min="1"
                max="8"
                required
            />

            <!-- Зв'язок 1:M -->
            <div class="mb-3">
                <label for="teacher_id" class="form-label">
                    Викладач
                </label>

                <select name="teacher_id"
                        id="teacher_id"
                        class="form-select @error('teacher_id') is-invalid @enderror">

                    <option value="">-- Оберіть викладача --</option>

                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}"
                            {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->user->name }}
                        </option>
                    @endforeach

                </select>

                @error('teacher_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Зв'язок M:M -->
            <div class="mb-3">

                <label class="form-label d-block">
                    Навчальні групи
                </label>

                @foreach ($groups as $group)
                    <div class="form-check form-check-inline">

                        <input class="form-check-input"
                               type="checkbox"
                               name="groups[]"
                               id="group_{{ $group->id }}"
                               value="{{ $group->id }}"
                               {{ in_array($group->id, (array) old('groups', [])) ? 'checked' : '' }}>

                        <label class="form-check-label"
                               for="group_{{ $group->id }}">
                            {{ $group->name }}
                        </label>

                    </div>
                @endforeach

                @error('groups')
                    <div class="text-danger small">
                        {{ $message }}
                    </div>
                @enderror

                @error('groups.*')
                    <div class="text-danger small">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button type="submit" class="btn btn-success mt-3">
                Зберегти
            </button>

            <a href="{{ route('courses.index') }}"
               class="btn btn-secondary mt-3">
                Скасувати
            </a>

        </form>
    </div>
</div>

@endsection
