<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-amber-300">📜 Nen Survivor - Attendance Log</h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-zinc-950 to-black min-h-screen">
        <div class="max-w-6xl mx-auto px-4">
            <div class="bg-zinc-900/90 border border-amber-500/50 rounded-3xl overflow-hidden shadow-2xl backdrop-blur-md">

                <!-- Header with Gradient -->
                <div class="bg-gradient-to-r from-amber-600 via-orange-600 to-red-600 px-8 py-7 flex justify-between items-center">
                    <div>
                        <h4 class="text-black text-2xl font-bold">My Attendance Records</h4>
                        <p class="text-amber-100 text-sm">Track your daily Nen usage and survival status</p>
                    </div>
                    <a href="{{ route('attendance.create') }}" 
                       class="bg- text-black px-7 py-3.5 rounded-2xl font-semibold hover:bg-amber-100 transition-all flex items-center gap-2 shadow-lg">
                        <span class="teblackxt-xl">+</span> New Record
                    </a>
                </div>

                <!-- Table Area -->
                <div class="p-8">
                    @if (session('success'))
                        <div class="alert alert-success mb-6">{{ session('success') }}</div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="table table-dark table-hover w-full text-black">
                            <thead>
                                <tr class="border-b border-amber-500/30">
                                    <th class="py-5 text-left text-amber-300 font-medium">Date</th>
                                    <th class="py-5 text-left text-amber-300 font-medium">Nen Status</th>
                                    <th class="py-5 text-left text-amber-300 font-medium">Remarks</th>
                                    <th class="py-5 text-end text-amber-300 font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-700">
                                @forelse ($attendances as $attendance)
                                <tr class="hover:bg-zinc-800/70 transition">
                                    <td class="py-5 font-medium">{{ $attendance->attendance_date }}</td>
                                    <td class="py-5">
                                        <span class="inline-block px-5 py-2 rounded-full text-sm font-semibold
                                            @if($attendance->status == 'Present') bg-green-500/20 text-green-400 border border-green-500/30
                                            @elseif($attendance->status == 'Late') bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                                            @else bg-red-500/20 text-red-400 border border-red-500/30 @endif">
                                            {{ $attendance->status }}
                                        </span>
                                    </td>
                                    <td class="py-5 text-zinc-300">{{ $attendance->remarks ?? 'No remarks' }}</td>
                                    <td class="py-5 text-end space-x-2">
                                        <a href="{{ route('attendance.edit', $attendance) }}" 
                                           class="btn btn-sm btn-warning px-4">Edit</a>
                                        <form action="{{ route('attendance.destroy', $attendance) }}" method="POST" class="d-inline" 
                                              onsubmit="return confirm('Delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger px-4">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-16">
                                        <div class="text-6xl mb-4 opacity-30">🌀</div>
                                        <p class="text-zinc-400 text-lg">No records yet</p>
                                        <p class="text-zinc-500 text-sm">Start logging your daily Nen survival</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>