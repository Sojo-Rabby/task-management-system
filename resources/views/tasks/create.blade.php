@extends('layouts.app')

@section('title', 'Create Task | Task Management System')

@section('content')
    <section class="mx-auto max-w-3xl rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold text-slate-800">Create New Task</h1>
        <p class="mt-1 text-sm text-slate-500">Add a task and assign a status to keep your team aligned.</p>

        <form method="POST" action="{{ route('tasks.store') }}" class="mt-6">
            @csrf
            @include('tasks._form', ['submitLabel' => 'Create Task'])
        </form>
    </section>
@endsection
