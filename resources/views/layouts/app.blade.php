<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Task Management System')</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                :root {
                    color-scheme: light;
                    --bg: #f1f5f9;
                    --panel: #ffffff;
                    --text: #0f172a;
                    --muted: #475569;
                    --line: #dbe3ee;
                    --primary: #0f172a;
                    --primary-hover: #1f2937;
                    --danger-bg: #fef2f2;
                    --danger-text: #b91c1c;
                    --success-bg: #ecfdf5;
                    --success-text: #047857;
                }

                * {
                    box-sizing: border-box;
                }

                body {
                    margin: 0;
                    font-family: Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
                    background: var(--bg);
                    color: var(--text);
                    line-height: 1.45;
                }

                a {
                    color: inherit;
                    text-decoration: none;
                }

                .mx-auto {
                    margin-left: auto;
                    margin-right: auto;
                }

                .w-full {
                    width: 100%;
                }

                .max-w-6xl {
                    max-width: 1120px;
                }

                .px-4 {
                    padding-left: 1rem;
                    padding-right: 1rem;
                }

                .py-6 {
                    padding-top: 1.5rem;
                    padding-bottom: 1.5rem;
                }

                .mb-8 {
                    margin-bottom: 2rem;
                }

                .mb-6 {
                    margin-bottom: 1.5rem;
                }

                .mt-6 {
                    margin-top: 1.5rem;
                }

                .mt-4 {
                    margin-top: 1rem;
                }

                .mt-1 {
                    margin-top: .25rem;
                }

                .grid {
                    display: grid;
                }

                .gap-4 {
                    gap: 1rem;
                }

                .gap-3 {
                    gap: .75rem;
                }

                .items-center {
                    align-items: center;
                }

                .justify-between {
                    justify-content: space-between;
                }

                .justify-end {
                    justify-content: flex-end;
                }

                .flex,
                .inline-flex {
                    display: flex;
                }

                .inline-flex {
                    display: inline-flex;
                }

                .flex-wrap {
                    flex-wrap: wrap;
                }

                .rounded-lg {
                    border-radius: .75rem;
                }

                .rounded-md {
                    border-radius: .5rem;
                }

                .rounded-full {
                    border-radius: 999px;
                }

                .border {
                    border: 1px solid var(--line);
                }

                .bg-white {
                    background: var(--panel);
                }

                .shadow-sm {
                    box-shadow: 0 1px 2px rgba(15, 23, 42, .05);
                }

                .p-4 {
                    padding: 1rem;
                }

                .p-6 {
                    padding: 1.5rem;
                }

                .px-3 {
                    padding-left: .75rem;
                    padding-right: .75rem;
                }

                .px-4 {
                    padding-left: 1rem;
                    padding-right: 1rem;
                }

                .py-1 {
                    padding-top: .25rem;
                    padding-bottom: .25rem;
                }

                .py-2 {
                    padding-top: .5rem;
                    padding-bottom: .5rem;
                }

                .py-3 {
                    padding-top: .75rem;
                    padding-bottom: .75rem;
                }

                .font-bold {
                    font-weight: 700;
                }

                .font-semibold {
                    font-weight: 600;
                }

                .font-medium {
                    font-weight: 500;
                }

                .text-xl {
                    font-size: 1.25rem;
                }

                .text-2xl {
                    font-size: 1.5rem;
                }

                .text-base {
                    font-size: 1rem;
                }

                .text-sm {
                    font-size: .875rem;
                }

                .text-xs {
                    font-size: .75rem;
                }

                .text-center {
                    text-align: center;
                }

                .text-left {
                    text-align: left;
                }

                .text-right {
                    text-align: right;
                }

                .uppercase {
                    text-transform: uppercase;
                }

                .tracking-wider {
                    letter-spacing: .06em;
                }

                .overflow-hidden {
                    overflow: hidden;
                }

                .overflow-x-auto {
                    overflow-x: auto;
                }

                .min-w-full {
                    min-width: 100%;
                }

                table {
                    border-collapse: collapse;
                }

                th,
                td {
                    border-bottom: 1px solid var(--line);
                    vertical-align: top;
                }

                thead tr {
                    background: #f8fafc;
                }

                input,
                select,
                textarea,
                button {
                    font: inherit;
                }

                input,
                select,
                textarea {
                    width: 100%;
                    border: 1px solid #cbd5e1;
                    background: #fff;
                    color: var(--text);
                    border-radius: .5rem;
                    padding: .55rem .7rem;
                    outline: 0;
                }

                input:focus,
                select:focus,
                textarea:focus {
                    border-color: #94a3b8;
                    box-shadow: 0 0 0 3px rgba(148, 163, 184, .2);
                }

                button,
                .btn,
                a.inline-flex {
                    align-items: center;
                    justify-content: center;
                    gap: .35rem;
                }

                .bg-slate-900 {
                    background: var(--primary);
                    color: #fff;
                    border: 1px solid var(--primary);
                }

                .bg-slate-900:hover,
                .hover\:bg-slate-700:hover {
                    background: var(--primary-hover);
                }

                .bg-red-50 {
                    background: var(--danger-bg);
                    color: var(--danger-text);
                }

                .bg-emerald-50 {
                    background: var(--success-bg);
                    color: var(--success-text);
                }

                .text-red-600,
                .text-red-700 {
                    color: var(--danger-text);
                }

                .text-slate-500,
                .text-slate-600,
                .text-slate-700 {
                    color: var(--muted);
                }

                .text-slate-800,
                .text-slate-900 {
                    color: var(--text);
                }

                .text-white {
                    color: #fff;
                }

                .sm\:grid-cols-3 {
                    grid-template-columns: 1fr;
                }

                .sm\:grid-cols-2 {
                    grid-template-columns: 1fr;
                }

                .max-w-3xl {
                    max-width: 820px;
                }

                .pt-1 {
                    padding-top: .25rem;
                }

                .w-full {
                    width: 100%;
                }

                @media (min-width: 640px) {
                    .sm\:grid-cols-3 {
                        grid-template-columns: repeat(3, minmax(0, 1fr));
                    }

                    .sm\:grid-cols-2 {
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                    }

                    .sm\:px-6 {
                        padding-left: 1.5rem;
                        padding-right: 1.5rem;
                    }
                }

                @media (min-width: 1024px) {
                    .lg\:px-8 {
                        padding-left: 2rem;
                        padding-right: 2rem;
                    }
                }
            </style>
        @endif
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900">
        <div class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
            <header class="mb-8 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('tasks.index') }}" class="text-xl font-bold tracking-tight text-slate-800">
                    Task Management System
                </a>

                <a
                    href="{{ route('tasks.create') }}"
                    class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700"
                >
                    + New Task
                </a>
            </header>

            @yield('content')
        </div>
    </body>
</html>
