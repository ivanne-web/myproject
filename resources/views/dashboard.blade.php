<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-amber-300">📊 Nen Survivor Dashboard</h2>
    </x-slot>

    <div class="py-12 bg-zinc-950">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-zinc-900 border border-amber-500/30 rounded-3xl p-7 text-center">
                    <div class="text-amber-400 text-sm">TOTAL RECORDS</div>
                    <div class="text-6xl font-bold text-black mt-2">{{ $total }}</div>
                    <div class="text-zinc-400">Nen Logs</div>
                </div>

                <div class="bg-zinc-900 border border-green-500/30 rounded-3xl p-7 text-center">
                    <div class="text-green-400 text-sm">PRESENT</div>
                    <div class="text-6xl font-bold text-black mt-2">{{ $present }}</div>
                    <div class="text-zinc-400">Aura Stable</div>
                </div>

                <div class="bg-zinc-900 border border-red-500/30 rounded-3xl p-7 text-center">
                    <div class="text-red-400 text-sm">ABSENT / LATE</div>
                    <div class="text-6xl font-bold text-black mt-2">{{ $absent + $late }}</div>
                    <div class="text-zinc-400">Nen Depleted</div>
                </div>
            </div>

            <!-- Chart -->
            <div class="bg-zinc-900 border border-amber-500/30 rounded-3xl p-8">
                <h3 class="text-black text-xl mb-6">Attendance Overview</h3>
                <canvas id="attendanceChart" height="110"></canvas>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('attendanceChart'), {
            type: 'bar',
            data: {
                labels: ['Present', 'Late', 'Absent'],
                datasets: [{
                    label: 'Records',
                    data: [{{ $present }}, {{ $late }}, {{ $absent }}],
                    backgroundColor: ['#10b981', '#eab308', '#ef4444'],
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#3f3f46' }, ticks: { color: '#9ca3af' }},
                    x: { grid: { color: '#3f3f46' }, ticks: { color: '#9ca3af' }}
                }
            }
        });
    </script>
</x-app-layout>