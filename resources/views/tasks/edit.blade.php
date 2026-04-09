@extends('layouts.app')

@section('title', 'Edit Task | Task Management System')

@section('content')
    <section class="mx-auto max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold text-slate-800">Edit Task</h1>
        <p class="mt-1 text-sm text-slate-500">Update details and keep progress tracking accurate.</p>

        <form method="POST" action="{{ route('tasks.update', $task) }}" class="mt-6">
            @csrf
            @method('PUT')
            @include('tasks._form', ['submitLabel' => 'Update Task'])
        </form>
    </section>
@endsection
