
@extends('layouts.app')

@section('title', 'Перегляд завдання')

@section('content')

<div class="card shadow-sm">

    <div class="card-header">
        <h2>{{ $assignment->title }}</h2>
    </div>

    <div class="card-body">

        <p><strong>ID:</strong> {{ $assignment->id }}</p>

        <p>
            <strong>Опис:</strong>
            {{ $assignment->description }}
        </p>

        <p>
            <strong>Курс:</strong>
            {{ $assignment->course->title ?? 'Не вказано' }}
        </p>

        <p>
            <strong>Група:</strong>
            {{ $assignment->group->name ?? 'Не вказано' }}
        </p>

        <p>
            <strong>Тип завдання:</strong>
            {{ $assignment->type->name ?? 'Не вказано' }}
        </p>

        <p>
            <strong>Термін виконання:</strong>
            {{ $assignment->deadline }}
        </p>

        <a href="{{ route('assignments.index') }}"
           class="btn btn-secondary">
            Повернутися до списку
        </a>

    </div>
</div>

@endsection
