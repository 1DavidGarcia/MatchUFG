@extends('layouts.admin')

@section('title', 'Auditoría Global')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white">Auditoría Global</h1>
    <p class="text-slate-500 mt-1">Registro centralizado de eventos críticos, transacciones e IA.</p>
</div>

<div class="stat-card p-0 overflow-hidden bg-slate-800/50 border-slate-700">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-300">
            <thead class="bg-slate-900/50 text-slate-500 uppercase text-xs font-bold">
                <tr>
                    <th class="px-6 py-4">Evento</th>
                    <th class="px-6 py-4">Usuario</th>
                    <th class="px-6 py-4">Acción</th>
                    <th class="px-6 py-4">Descripción</th>
                    <th class="px-6 py-4">Metadata</th>
                    <th class="px-6 py-4 text-right">Fecha</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50">
                @foreach($logs as $log)
                <tr class="hover:bg-slate-700/20 transition-colors">
                    <td class="px-6 py-4">
                        @php
                            $badgeClasses = [
                                'transaction'   => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                                'ai_generation' => 'bg-purple-500/20 text-purple-400 border-purple-500/30',
                                'inventory'     => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
                                'system_log'    => 'bg-rose-500/20 text-rose-400 border-rose-500/30',
                                'security'      => 'bg-amber-500/20 text-amber-400 border-amber-500/30',
                            ];
                            $class = $badgeClasses[$log->event_type] ?? 'bg-slate-500/20 text-slate-400 border-slate-500/30';
                        @endphp
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black border uppercase tracking-tighter {{ $class }}">
                            {{ $log->event_type }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($log->user)
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-full bg-slate-700 flex items-center justify-center text-[10px] font-bold text-indigo-400 border border-slate-600">
                                    {{ substr($log->user->name, 0, 1) }}
                                </div>
                                <span class="font-medium text-slate-200">{{ $log->user->name }}</span>
                            </div>
                        @else
                            <span class="text-slate-600 italic">Sistema</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <code class="text-xs text-indigo-300 bg-indigo-500/5 px-1.5 py-0.5 rounded">{{ $log->action }}</code>
                    </td>
                    <td class="px-6 py-4 text-slate-400">
                        {{ $log->description }}
                    </td>
                    <td class="px-6 py-4">
                        @if($log->metadata)
                            <button onclick="toggleMetadata({{ $log->id }})" class="text-[10px] text-slate-500 hover:text-slate-300 flex items-center gap-1 group">
                                <span class="group-hover:rotate-90 transition-transform">▶</span> Ver detalles
                            </button>
                            <div id="meta-{{ $log->id }}" class="hidden mt-2">
                                <pre class="p-3 bg-slate-900 rounded-lg text-[10px] text-emerald-500 font-mono overflow-auto max-w-[250px] max-h-[150px] border border-slate-700 shadow-inner">{{ json_encode($log->metadata, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        @else
                            <span class="text-slate-700">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="text-xs text-slate-300 font-mono">{{ $log->created_at->format('H:i:s') }}</div>
                        <div class="text-[10px] text-slate-600 font-medium">{{ $log->created_at->format('d/m/Y') }}</div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8">
    {{ $logs->links() }}
</div>

<script>
    function toggleMetadata(id) {
        const el = document.getElementById('meta-' + id);
        el.classList.toggle('hidden');
    }
</script>
@endsection
