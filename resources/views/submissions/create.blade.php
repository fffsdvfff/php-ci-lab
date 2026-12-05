@extends('layouts.app')

@section('title', 'Подати роботу')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white">
        <h2>Подання роботи студента</h2>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                Виправте помилки у формі нижче.
            </div>
        @endif

        <form action="{{ route('submissions.store') }}"
              method="POST" novalidate>

            @csrf

            <div class="mb-3">
                <label for="student_id" class="form-label">
                    Студент
                </label>

                <select name="student_id" id="student_id"
                        class="form-select @error('student_id') is-invalid @enderror">

                    <option value="">-- Оберіть студента --</option>

                    @foreach ($students as $student)
                        <option value="{{ $student->id }}"
                            {{ old('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->user->name }}
                        </option>
                    @endforeach
                </select>

                @error('student_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="assignment_id" class="form-label">
                    Завдання
                </label>

                <select name="assignment_id" id="assignment_id"
                        class="form-select @error('assignment_id') is-invalid @enderror">

                    <option value="">-- Оберіть завдання --</option>

                    @foreach ($assignments as $assignment)
                        <option value="{{ $assignment->id }}"
                            {{ old('assignment_id') == $assignment->id ? 'selected' : '' }}>
                            {{ $assignment->title }}
                        </option>
                    @endforeach
                </select>

                @error('assignment_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="result" class="form-label">
                    Результат виконання
                </label>

                <textarea name="result" id="result"
                          class="form-control @error('result') is-invalid @enderror"
                          rows="4">{{ old('result') }}</textarea>

                @error('result')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">
                Подати роботу
            </button>

            <a href="{{ route('submissions.index') }}"
               class="btn btn-secondary">
                Скасувати
            </a>

        </form>

    </div>
</div>

@endsection
