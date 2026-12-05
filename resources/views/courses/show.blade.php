@extends('layouts.app')

@section('title', 'Перегляд курсу')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">
        <h2>{{ $course->title }}</h2>
    </div>

    <div class="card-body">

        <p><strong>ID:</strong> {{ $course->id }}</p>

        <p>
            <strong>Опис:</strong>
            {{ $course->description ?? 'Опис відсутній' }}
        </p>

        <p>
            <strong>Викладач:</strong>
            {{ $course->teacher->user->name ?? 'Не вказано' }}
        </p>

        <p>
            <strong>Семестр:</strong>
            {{ $course->semester }}
        </p>

        <h5>Навчальні групи</h5>

        @forelse ($course->groups as $group)
            <span class="badge bg-secondary">
                {{ $group->name ?? $group->id }}
            </span>
        @empty
            <p>Групи відсутні.</p>
        @endforelse

        <hr>

        <h5>Завдання курсу</h5>

        <ul>
            @forelse ($course->assignments as $assignment)
                <li>
                    <a href="{{ route('assignments.show', $assignment->id) }}">
                        {{ $assignment->title }}
                    </a>
                </li>
            @empty
                <li>Завдання відсутні.</li>
            @endforelse
        </ul>

        <a href="{{ route('courses.index') }}"
           class="btn btn-secondary">
            Повернутися до списку
        </a>

    </div>
</div>

@endsection
