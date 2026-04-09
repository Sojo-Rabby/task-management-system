@extends('layouts.app')

@section('title', 'Tasks | Task Management System')

@section('content')
    <section class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">Pending</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ $tasks->where('status', 'pending')->count() }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">In Progress</p>
            <p class="mt-1 text-2xl font-bold text-blue-600">{{ $tasks->where('status', 'in_progress')->count() }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-sm text-slate-500">Completed</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $tasks->where('status', 'completed')->count() }}</p>
        </div>
    </section>

    @if (session('success'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Task</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">Due Date</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($tasks as $task)
                        <tr>
                            <td class="px-4 py-3 align-top">
                                <p class="font-semibold text-slate-800">{{ $task->title }}</p>
                                @if ($task->description)
                                    <p class="mt-1 max-w-xl text-sm text-slate-500">{{ $task->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'in_progress' => 'bg-blue-100 text-blue-700',
                                        'completed' => 'bg-emerald-100 text-emerald-700',
                                    ];
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $statusColors[$task->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $statuses[$task->status] ?? $task->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 align-top text-sm text-slate-700">
                                {{ $task->due_date?->format('d M Y') ?? '—' }}
                            </td>
                            <td class="px-4 py-3 align-top">
                                <div class="flex justify-end gap-2">
                                    <a
                                        href="{{ route('tasks.edit', $task) }}"
                                        class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50"
                                    >
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?');">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-md border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 transition hover:bg-red-100"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center">
                                <p class="text-base font-medium text-slate-700">No tasks yet.</p>
                                <p class="mt-1 text-sm text-slate-500">Create your first task to get started.</p>
                                <a
                                    href="{{ route('tasks.create') }}"
                                    class="mt-4 inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700"
                                >
                                    + Create Task
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
