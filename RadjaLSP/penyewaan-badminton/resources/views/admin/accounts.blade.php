@extends('layouts.admin')
@section('title', 'Akun Penyewa')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-slate-100">Akun penyewa</h1>
    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Setujui atau tolak pendaftaran akun penyewa baru.</p>
</div>

<div class="surface-panel overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400">
                <tr>
                    <th class="px-5 py-3.5">Penyewa</th>
                    <th class="px-5 py-3.5">Telepon</th>
                    <th class="px-5 py-3.5">Terdaftar</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($users as $user)
                    <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                        <td class="px-5 py-4">
                            <strong class="font-semibold text-slate-900 dark:text-slate-100">{{ $user->name }}</strong>
                            <span class="block text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}</span>
                        </td>
                        <td class="px-5 py-4 tabular-nums text-slate-700 dark:text-slate-300">{{ $user->phone ?: '—' }}</td>
                        <td class="px-5 py-4 tabular-nums text-slate-700 dark:text-slate-300">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-4">
                            <x-status-badge :status="$user->account_status" />
                        </td>
                        <td class="px-5 py-4">
                            @if ($user->account_status === 'pending')
                                <div class="flex flex-wrap gap-2">
                                    @foreach (['approved' => 'Setujui', 'rejected' => 'Tolak'] as $status => $label)
                                        <form method="POST" action="{{ route('admin.accounts.update', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="account_status" value="{{ $status }}">
                                            <button class="{{ $status === 'approved' ? 'btn-primary px-3 py-1.5 text-xs' : 'btn-danger px-3 py-1.5 text-xs' }}">
                                                <x-icon :name="$status === 'approved' ? 'check-circle' : 'x-circle'" class="size-4" />
                                                <span>{{ $label }}</span>
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-slate-400 dark:text-slate-600">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-5 py-8 text-center text-slate-500 dark:text-slate-400" colspan="5">Belum ada akun penyewa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection
