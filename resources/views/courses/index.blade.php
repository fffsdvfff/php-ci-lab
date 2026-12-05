
@extends('layouts.app')

@section('title', 'Курси')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Список курсів</h1>

    @can('create', App\Models\Course::class)
        <a href="{{ route('courses.create') }}"
           class="btn btn-primary">
            Додати курс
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
            <th>Назва курсу</th>
            <th>Викладач</th>
            <th>Групи</th>
            <th>Семестр</th>
            <th>Дії</th>
        </tr>
    </thead>

    <tbody>

        @forelse ($courses as $course)
            <tr>

                <td>{{ $course->id }}</td>

                <td>{{ $course->title }}</td>

                <td>
                    {{ $course->teacher->user->name ?? 'Не вказано' }}
                </td>

                <td>
                    @forelse ($course->groups as $group)
                        <span class="badge bg-secondary">
                            {{ $group->name }}
                        </span>
                    @empty
                        <span class="text-muted">Немає груп</span>
                    @endforelse
                </td>

                <td>{{ $course->semester }}</td>

                <td>
                    <div class="d-flex flex-wrap gap-1">

                        <a href="{{ route('courses.show', $course->id) }}"
                           class="btn btn-sm btn-info">
                            Перегляд
                        </a>

                        @can('update', $course)

                            <a href="{{ route('courses.edit', $course->id) }}"
                               class="btn btn-sm btn-warning">
                                Редагувати
                            </a>

                        @endcan

                        @can('delete', $course)

                            <form action="{{ route('courses.destroy', $course->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Дійсно видалити курс?');">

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
                <td colspan="6" class="text-center">
                    Курсів не знайдено.
                </td>
            </tr>
        @endforelse

    </tbody>
</table>

{{ $courses->links('pagination::bootstrap-5') }}

@endsection

