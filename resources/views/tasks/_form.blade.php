@php
    /** @var \App\Models\Task $task */
@endphp

<div class="grid gap-5">
    <div>
        <label for="title" class="mb-1 block text-sm font-medium text-slate-700">Title <span class="text-red-600">*</span></label>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $task->title) }}"
            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none ring-0 transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
            placeholder="e.g., Prepare sprint planning notes"
            required
        >
        @error('title')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-slate-700">Description</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none ring-0 transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
            placeholder="Add details, acceptance criteria, notes..."
        >{{ old('description', $task->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status <span class="text-red-600">*</span></label>
            <select
                id="status"
                name="status"
                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none ring-0 transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
                required
            >
                @foreach ($statuses as $statusValue => $label)
                    <option value="{{ $statusValue }}" @selected(old('status', $task->status) === $statusValue)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="due_date" class="mb-1 block text-sm font-medium text-slate-700">Due Date</label>
            <input
                id="due_date"
                name="due_date"
                type="date"
                value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}"
                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none ring-0 transition focus:border-slate-400 focus:ring-2 focus:ring-slate-200"
            >
            @error('due_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-1">
        <button
            type="submit"
            class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700"
        >
            {{ $submitLabel ?? 'Save Task' }}
        </button>
        <a
            href="{{ route('tasks.index') }}"
            class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
        >
            Cancel
        </a>
    </div>
</div>
