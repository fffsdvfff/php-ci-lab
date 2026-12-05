
@extends('layouts.app')

@section('title', 'Завдання')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Список завдань</h1>

    @can('create', App\Models\Assignment::class)
        <a href="{{ route('assignments.create') }}"
           class="btn btn-primary">
            Додати завдання
        </a>
    @endcan
</div>

@if ($errors->has('delete'))
    <div class="alert alert-danger">
        {{ $errors->first('delete') }}
    </div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Назва завдання</th>
            <th>Курс</th>
            <th>Група</th>
            <th>Тип завдання</th>
            <th>Термін виконання</th>
            <th>Дії</th>
        </tr>
    </thead>

    <tbody>

        @forelse ($assignments as $assignment)
            <tr>

                <td>{{ $assignment->id }}</td>
                <td>{{ $assignment->title }}</td>
                <td>{{ $assignment->course->title ?? 'Не вказано' }}</td>
                <td>{{ $assignment->group->name ?? 'Не вказано' }}</td>
                <td>{{ $assignment->type->name ?? 'Не вказано' }}</td>
                <td>{{ $assignment->deadline }}</td>

                <td>
                    <div class="d-flex flex-wrap gap-1">

                        <a href="{{ route('assignments.show', $assignment->id) }}"
                           class="btn btn-sm btn-info">
                            Перегляд
                        </a>

                        @can('update', $assignment)

                            <a href="{{ route('assignments.edit', $assignment->id) }}"
                               class="btn btn-sm btn-warning">
                                Редагувати
                            </a>

                        @endcan

                        @can('delete', $assignment)

                            <form action="{{ route('assignments.destroy', $assignment->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Дійсно видалити завдання?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger">
                                    Видалити
                                </button>

                            </form>

                        @endcan

                    </div>
                </td>

            </tr>

        @empty
            <tr>
                <td colspan="7" class="text-center">
                    Завдань не знайдено.
                </td>
            </tr>
        @endforelse

    </tbody>
</table>

{{ $assignments->links('pagination::bootstrap-5') }}

@endsection


