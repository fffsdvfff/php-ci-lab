
@extends('layouts.app')

@section('title', 'Роботи студентів')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Список робіт студентів</h1>

    <a href="{{ route('submissions.create') }}"
       class="btn btn-primary">
        Подати роботу
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Студент</th>
            <th>Завдання</th>
            <th>Дата подання</th>
            <th>Статус</th>
            <th>Оцінка</th>
            <th>Дії</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($submissions as $submission)
            <tr>
                <td>{{ $submission->id }}</td>

                <td>{{ $submission->student->user->name ?? 'Не вказано' }}</td>

                <td>{{ $submission->assignment->title ?? 'Не вказано' }}</td>

                <td>{{ $submission->submitted_at }}</td>

                <td>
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
                </td>

                <td>{{ $submission->grade->score ?? 'Не оцінено' }}</td>

                <td>
                    <div class="d-flex flex-wrap gap-1">

                        <a href="{{ route('submissions.show', $submission->id) }}"
                           class="btn btn-sm btn-info">
                            Перегляд
                        </a>

                        @if (auth()->user()?->role === 'teacher')

                            <a href="{{ route('submissions.edit', $submission->id) }}"
                               class="btn btn-sm btn-warning">
                                Редагувати
                            </a>

                            <form action="{{ route('submissions.destroy', $submission->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Дійсно видалити роботу?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger">
                                    Видалити
                                </button>

                            </form>

                        @endif

                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">
                    Робіт студентів не знайдено.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $submissions->links('pagination::bootstrap-5') }}

@endsection

