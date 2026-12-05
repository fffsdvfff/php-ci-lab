
@extends('layouts.app')

@section('title', 'Редагування роботи')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h2>Редагування роботи #{{ $submission->id }}</h2>
    </div>

    <div class="card-body">

        <p>
            <strong>Студент:</strong>
            {{ $submission->student->user->name }}
        </p>

        <p>
            <strong>Завдання:</strong>
            {{ $submission->assignment->title }}
        </p>

        <form action="{{ route('submissions.resubmit', $submission->id) }}"
              method="POST" novalidate>

            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label for="result" class="form-label">
                    Результат виконання
                </label>

                <textarea name="result" id="result"
                          class="form-control @error('result') is-invalid @enderror"
                          rows="4">{{ old('result', $submission->result) }}</textarea>

                @error('result')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Оновити
            </button>

            <a href="{{ route('submissions.index') }}"
               class="btn btn-secondary">
                Скасувати
            </a>

        </form>

    </div>
</div>

@endsection
