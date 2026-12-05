
@extends('layouts.app')

@section('title', 'Перегляд роботи студента')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">
        <h2>Робота студента №{{ $submission->id }}</h2>
    </div>

    <div class="card-body">

        <p>
            <strong>Студент:</strong>
            {{ $submission->student->user->name ?? 'Не вказано' }}
        </p>

        <p>
            <strong>Завдання:</strong>
            {{ $submission->assignment->title ?? 'Не вказано' }}
        </p>

        <p>
            <strong>Дата подання:</strong>
            {{ $submission->submitted_at }}
        </p>

        <p>
            <strong>Статус:</strong>

            @if ($submission->status === 'graded')
                <span class="badge bg-success">Оцінено</span>

            @elseif ($submission->status === 'revision')
                <span class="badge bg-warning text-dark">
                    На доопрацюванні
                </span>

            @elseif ($submission->status === 'submitted')
                <span class="badge bg-primary">Подано</span>

            @else
                {{ $submission->status }}
            @endif
        </p>

        <hr>

        <h5>Результат виконання</h5>

        <p>{{ $submission->result }}</p>

        <hr>

        <h5>Оцінювання</h5>

        <p>
            <strong>Оцінка:</strong>
            {{ $submission->grade->score ?? 'Не оцінено' }}
        </p>

        <p>
            <strong>Коментар викладача:</strong>
            {{ $submission->grade->comment ?? 'Коментар відсутній' }}
        </p>

        <p>
            <strong>Дата оцінювання:</strong>
            {{ $submission->grade->graded_at ?? 'Не вказано' }}
        </p>

        @can('grade', $submission)

            <hr>

            <h5>Виставлення оцінки</h5>

            <form action="{{ route('submissions.grade', $submission->id) }}"
                  method="POST" novalidate>

                @csrf

                <x-form.input
                    name="score"
                    label="Оцінка (0–100)"
                    type="number"
                    min="0"
                    max="100"
                    :value="$submission->grade->score ?? ''"
                    required
                />

                <div class="mb-3">
                    <label for="comment" class="form-label">
                        Коментар викладача
                    </label>

                    <textarea name="comment"
                              id="comment"
                              class="form-control @error('comment') is-invalid @enderror"
                              rows="3">{{ old('comment', $submission->grade->comment ?? '') }}</textarea>

                    @error('comment')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    Зберегти оцінку
                </button>

            </form>

        @endcan

        @can('returnForRevision', $submission)

            <form action="{{ route('submissions.revision', $submission->id) }}"
                  method="POST"
                  class="mt-3">

                @csrf
                @method('PATCH')

                <button type="submit" class="btn btn-warning">
                    Повернути на доопрацювання
                </button>

            </form>

        @endcan

        <hr>

        @can('update', $submission)

            <a href="{{ route('submissions.edit', $submission->id) }}"
               class="btn btn-warning">
                Доопрацювати роботу
            </a>

        @endcan

        <a href="{{ route('submissions.index') }}"
           class="btn btn-secondary">
            Повернутися до списку
        </a>

    </div>
</div>

@endsection



