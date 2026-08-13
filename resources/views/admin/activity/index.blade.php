@extends('layouts.admin')
@section('title', 'Journal')
@section('heading', 'Journal d’activité')
@section('content')
<div class="overflow-x-auto rounded-xl border border-white/10">
<table class="w-full text-left text-sm">
<thead class="bg-white/5 text-white/50"><tr><th class="px-4 py-3">Action</th><th class="px-4 py-3">Utilisateur</th><th class="px-4 py-3">IP</th><th class="px-4 py-3">Date</th></tr></thead>
<tbody>
@foreach ($logs as $log)
<tr class="border-t border-white/10"><td class="px-4 py-3">{{ $log->action }}</td><td class="px-4 py-3">{{ $log->user?->name }}</td><td class="px-4 py-3">{{ $log->ip_address }}</td><td class="px-4 py-3">{{ $log->created_at }}</td></tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
