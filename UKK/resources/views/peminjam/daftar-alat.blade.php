@extends('peminjam.layouts.app')

@section('title', 'Daftar Alat')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Daftar Alat</h1>
        <p class="text-gray-600 mt-1">Pilih alat yang ingin Anda pinjam</p>
    </div>

    <!-- Search and Filter Section -->
    <div class="mb-8">
        <form action="{{ url('/peminjam/daftar-alat') }}" method="GET" class="max-w-md">
            <div class="relative">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Cari nama alat atau kategori..." 
                    class="w-full px-4 py-2 pl-10 pr-10 text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                @if(request('search'))
                <a href="{{ url('/peminjam/daftar-alat') }}" 
                   class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tools Grid -->
    @if($alats->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($alats as $alat)
        <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
            <!-- Tool Image -->
            <div class="h-48 bg-gray-100 overflow-hidden">
                @if($alat->foto)
                <img src="{{ asset('storage/' . $alat->foto) }}" 
                     alt="{{ $alat->nama_alat }}"
                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                    <svg class="h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                @endif
            </div>

            <!-- Tool Info -->
            <div class="p-4">
                <h3 class="font-semibold text-gray-800 text-lg mb-1 line-clamp-1">{{ $alat->nama_alat }}</h3>
                <p class="text-sm text-gray-500 mb-3">{{ $alat->kategori->nama_kategori ?? 'Tanpa Kategori' }}</p>
                
                <!-- Stock and Action -->
                <div class="flex items-center justify-between mt-3">
                    <div class="flex items-center">
                        @if($alat->stok > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Stok: {{ $alat->stok }}
                        </span>
                        @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            Habis
                        </span>
                        @endif
                    </div>
                    
                    @if($alat->stok > 0)
                    <a href="{{ url('/peminjam/pinjam?alat_id=' . $alat->id) }}"
                       class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                        Pinjam
                        <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    @else
                    <button disabled class="inline-flex items-center px-3 py-1.5 bg-gray-300 text-gray-500 text-sm font-medium rounded-lg cursor-not-allowed">
                        Tidak Tersedia
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($alats->hasPages())
    <div class="mt-8 flex justify-center">
        {{ $alats->links() }}
    </div>
    @endif

    @else
    <!-- Empty State -->
    <div class="text-center py-12 bg-white rounded-lg shadow-sm">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada alat</h3>
        <p class="mt-1 text-sm text-gray-500">
            @if(request('search'))
            Tidak ditemukan alat dengan kata kunci "{{ request('search') }}"
            @else
            Belum ada alat yang tersedia saat ini.
            @endif
        </p>
        @if(request('search'))
        <div class="mt-6">
            <a href="{{ url('/peminjam/daftar-alat') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Lihat semua alat
            </a>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection