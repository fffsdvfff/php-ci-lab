
@extends('layouts.app')

@section('title', 'Редагувати курс')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white">
        <h2>Редагування курсу #{{ $course->id }}</h2>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                Виправте помилки у формі нижче.
            </div>
        @endif

        <form action="{{ route('courses.update', $course->id) }}"
              method="POST" novalidate>

            @csrf
            @method('PUT')

            <x-form.input
                name="title"
                label="Назва курсу"
                :value="$course->title"
                required
            />

            <div class="mb-3">

                <label for="description" class="form-label">
                    Опис курсу
                </label>

                <textarea name="description"
                          id="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="3">{{ old('description', $course->description) }}</textarea>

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
                :value="$course->semester"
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
                            {{ old('teacher_id', $course->teacher_id) == $teacher->id ? 'selected' : '' }}>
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

                @php
                    $selectedGroups = session()->hasOldInput()
                        ? (array) old('groups', [])
                        : $course->groups->pluck('id')->toArray();
                @endphp

                @foreach ($groups as $group)

                    <div class="form-check form-check-inline">

                        <input class="form-check-input"
                               type="checkbox"
                               name="groups[]"
                               id="group_{{ $group->id }}"
                               value="{{ $group->id }}"
                               {{ in_array($group->id, $selectedGroups) ? 'checked' : '' }}>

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

            <button type="submit" class="btn btn-primary">
                Оновити
            </button>

            <a href="{{ route('courses.index') }}"
               class="btn btn-secondary">
                Скасувати
            </a>

        </form>

    </div>
</div>

@endsection
