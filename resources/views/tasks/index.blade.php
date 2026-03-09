<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-[#f2cc52] leading-tight">{{ __('Tasks') }}</h2>
            <span class="text-sm text-[#f6f2dc]/70">{{ now()->format('Y-m-d') }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->any())
                <div class="rounded-xl border border-rose-400/50 bg-rose-500/10 p-4 text-rose-100">
                    <p class="font-semibold">{{ __('Validation errors') }}</p>
                    <ul class="list-disc list-inside text-sm mt-2 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="gw-panel rounded-2xl p-6">
                <form method="POST" action="{{ route('tasks.store') }}" class="grid grid-cols-1 md:grid-cols-[2fr_1fr_auto] gap-3 items-end">
                    @csrf

                    <div>
                        <label for="title" class="block text-xs uppercase tracking-wide text-[#f6f2dc]/70 mb-2">{{ __('Task title') }}</label>
                        <input id="title" name="title" type="text" value="{{ old('title') }}" required
                            class="w-full rounded-xl border border-yellow-500/30 bg-black/50 text-[#f6f2dc] focus:border-yellow-400 focus:ring-yellow-500"
                            placeholder="{{ __('Write your next task') }}">
                    </div>

                    <div>
                        <label for="due_date" class="block text-xs uppercase tracking-wide text-[#f6f2dc]/70 mb-2">{{ __('Due date') }}</label>
                        <input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}"
                            class="w-full rounded-xl border border-yellow-500/30 bg-black/50 text-[#f6f2dc] focus:border-yellow-400 focus:ring-yellow-500">
                    </div>

                    <button type="submit" class="rounded-xl px-4 py-2.5 font-semibold text-black bg-yellow-400 hover:bg-yellow-300 transition">
                        {{ __('Add') }}
                    </button>
                </form>
            </div>

            <div class="gw-panel rounded-2xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-black/55 text-[#f2cc52]">
                        <tr>
                            <th class="text-left px-4 py-3">{{ __('Status') }}</th>
                            <th class="text-left px-4 py-3">{{ __('Title') }}</th>
                            <th class="text-left px-4 py-3">{{ __('Due') }}</th>
                            <th class="text-right px-4 py-3">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-yellow-500/10 text-[#f6f2dc]">
                        @forelse ($tasks as $task)
                            <tr>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border border-yellow-500/30 px-3 py-1.5 hover:bg-white/5 transition">
                                            {{ $task->is_done ? __('Done') : __('Todo') }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 {{ $task->is_done ? 'line-through opacity-60' : '' }}">{{ $task->title }}</td>
                                <td class="px-4 py-3 text-[#f6f2dc]/70">{{ $task->due_date?->format('Y-m-d') ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('{{ __('Delete this task?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 text-rose-200 px-3 py-1.5 hover:bg-rose-500/20 transition">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-[#f6f2dc]/60">{{ __('No tasks yet.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
