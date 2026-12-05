
@extends('layouts.app')

@section('title', 'Редагувати завдання')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white">
        <h2>Редагування завдання #{{ $assignment->id }}</h2>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                Виправте помилки у формі нижче.
            </div>
        @endif

        <form action="{{ route('assignments.update', $assignment->id) }}"
              method="POST" novalidate>

            @csrf
            @method('PUT')

            <x-form.input
                name="title"
                label="Назва завдання"
                :value="$assignment->title"
                required
            />

            <div class="mb-3">
                <label for="description" class="form-label">
                    Опис завдання
                </label>

                <textarea name="description"
                          id="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="3">{{ old('description', $assignment->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="course_id" class="form-label">
                    Курс
                </label>

                <select name="course_id" id="course_id"
                        class="form-select @error('course_id') is-invalid @enderror">

                    <option value="">-- Оберіть курс --</option>

                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ old('course_id', $assignment->course_id) == $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                    @endforeach

                </select>

                @error('course_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="group_id" class="form-label">
                    Навчальна група
                </label>

                <select name="group_id" id="group_id"
                        class="form-select @error('group_id') is-invalid @enderror">

                    <option value="">-- Оберіть групу --</option>

                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}"
                            {{ old('group_id', $assignment->group_id) == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach

                </select>

                @error('group_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="type_id" class="form-label">
                    Тип завдання
                </label>

                <select name="type_id" id="type_id"
                        class="form-select @error('type_id') is-invalid @enderror">

                    <option value="">-- Оберіть тип --</option>

                    @foreach ($types as $type)
                        <option value="{{ $type->id }}"
                            {{ old('type_id', $assignment->type_id) == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach

                </select>

                @error('type_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <x-form.input
                name="deadline"
                label="Термін виконання"
                type="datetime-local"
                :value="\Illuminate\Support\Carbon::parse($assignment->deadline)->format('Y-m-d\TH:i')"
                required
            />

            <button type="submit" class="btn btn-primary">
                Оновити
            </button>

            <a href="{{ route('assignments.index') }}"
               class="btn btn-secondary">
                Скасувати
            </a>

        </form>

    </div>
</div>

@endsection
