<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-300">🌀 Add New Nen Record</h2>
    </x-slot>

    <div class="py-12 bg-zinc-950">
        <div class="max-w-2xl mx-auto px-4">
            <div class="bg-zinc-900 border border-amber-500/30 rounded-2xl p-8">
                <form method="POST" action="{{ route('attendance.store') }}">
                    @csrf

                    <div class="mb-6">
                        <label class="block text-amber-300 mb-2">Date</label>
                        <input type="date" name="attendance_date" 
                               class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-3 text-black" 
                               value="{{ old('attendance_date') }}" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-amber-300 mb-2">Nen Status</label>
                        <select name="status" 
                                class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-3 text-black" required>
                            <option value="">-- Select Status --</option>
                            <option value="Present">✅ Present</option>
                            <option value="Late">⚠️ Late</option>
                            <option value="Absent">❌ Absent</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-amber-300 mb-2">Remarks / Notes</label>
                        <textarea name="remarks" rows="3"
                                  class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-4 py-3 text-black">{{ old('remarks') }}</textarea>
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('attendance.index') }}" 
                           class="flex-1 text-center py-3 bg-zinc-700 hover:bg-zinc-600 rounded-lg text-black">
                            Cancel
                        </a>
                        <button type="submit"
                                class="flex-1 py-3 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-500 hover:to-orange-500 rounded-lg text-black font-semibold">
                            Submit Nen Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>