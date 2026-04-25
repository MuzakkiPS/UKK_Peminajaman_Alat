@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')

<div class="mb-5">
    <h2 class="text-lg font-bold text-slate-800">Log Aktivitas</h2>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">

        <thead class="bg-slate-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">No</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">User</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Aktivitas</th>
                <th class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wide">Waktu</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
        @foreach($logs as $key => $log)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-5 py-3 text-slate-600">{{ $key+1 }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-sky-400 text-slate-900 font-bold text-xs flex items-center justify-center flex-shrink-0">
                            {{ strtoupper(substr($log->user->name, 0, 1)) }}
                        </div>
                        <span class="font-medium text-slate-800">{{ $log->user->name }}</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-slate-600">{{ $log->aktivitas }}</td>
                <td class="px-5 py-3 text-slate-500 text-xs">{{ $log->waktu }}</td>
            </tr>
        @endforeach
        </tbody>

    </table>
</div>

@endsection