@extends('layouts.app')

@section('title', 'Dashboard - AMEDA POS')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
        <p class="text-gray-500 text-sm">Ringkasan penjualan hari ini</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Pendapatan Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($todayRevenue) }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Transaksi Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $todayTransactions }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Grafik Penjualan 7 Hari</h3>
            <div class="flex items-end gap-3 h-48">
                @foreach($chartData as $item)
                <div class="flex-1 flex flex-col items-center gap-2">
                    <span class="text-xs text-gray-500">{{ number_format($item['total']) }}</span>
                    <div class="w-full bg-gray-100 rounded-t-lg relative" style="height: 120px;">
                        <div class="absolute bottom-0 w-full rounded-t-lg transition-all duration-500 {{ $item['is_today'] ? 'bg-blue-600' : 'bg-blue-400' }}"
                             style="height: {{ $item['total'] > 0 ? max(($item['total'] / collect($chartData)->max('total')) * 100, 5) : 0 }}%">
                        </div>
                    </div>
                    <span class="text-xs text-gray-500 {{ $item['is_today'] ? 'font-semibold text-blue-600' : '' }}">{{ $item['date'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Produk Terlaris</h3>
            <div class="space-y-3">
                @forelse($topProducts as $product)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-700 truncate mr-2">{{ $product['name'] }}</span>
                    <span class="text-sm font-semibold text-gray-800 flex-shrink-0">{{ $product['total_sold'] }} terjual</span>
                </div>
                @empty
                <p class="text-sm text-gray-400">Belum ada data</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
