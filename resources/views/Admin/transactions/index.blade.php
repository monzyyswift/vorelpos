@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-semibold text-slate-900 dark:text-slate-100">Riwayat Transaksi</h1>
            <p class="mt-2 text-sm text-slate-700 dark:text-slate-300">Daftar semua transaksi yang terjadi di sistem.</p>
        </div>
    </div>

    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 dark:ring-white/10 sm:rounded-lg">
                    <table class="min-w-full divide-y divide-slate-300 dark:divide-slate-700">
                        <thead class="bg-slate-50 dark:bg-slate-900">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900 dark:text-slate-200 sm:pl-6">Invoice</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900 dark:text-slate-200">Tanggal</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900 dark:text-slate-200">Metode</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900 dark:text-slate-200">Total</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900 dark:text-slate-200">Status</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                    <span class="sr-only">Aksi</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white dark:bg-slate-950">
                            @forelse($transactions as $trx)
                            <tr class="bg-white even:bg-slate-50 dark:bg-slate-950 dark:even:bg-slate-900">
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900 dark:text-slate-100 sm:pl-6">
                                    {{ $trx->invoice }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500 dark:text-slate-300">
                                    {{ $trx->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm uppercase text-slate-600 dark:text-slate-400">
                                    {{ $trx->payment_method }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-slate-700 dark:text-slate-100">
                                    Rp {{ number_format($trx->total, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm">
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2 text-xs font-semibold leading-5 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-200">
                                        {{ $trx->status }}
                                    </span>
                                </td>
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                    <a href="{{ route('admin.transactions.show', $trx->invoice) }}" class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1.5 text-indigo-700 transition hover:bg-indigo-100 dark:bg-indigo-500/10 dark:text-indigo-200 dark:hover:bg-indigo-500/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                                            <path d="M12 4.5C7.857 4.5 4.5 7.857 4.5 12s3.357 7.5 7.5 7.5 7.5-3.357 7.5-7.5S16.143 4.5 12 4.5Zm0 13.5a6 6 0 1 1 0-12 6 6 0 0 1 0 12Zm-.75-9.75h1.5v4.5h-1.5v-4.5Zm0 6.75h1.5v1.5h-1.5v-1.5Z"/>
                                        </svg>
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-slate-500 dark:text-slate-300">
                                    Belum ada transaksi.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection