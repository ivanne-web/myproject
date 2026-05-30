<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-amber-300">🌟 My Nen Hunter Profile</h2>
    </x-slot>

    <div class="py-12 bg-zinc-950">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-zinc-900 border border-amber-500/40 rounded-3xl p-10 shadow-2xl">

                <!-- Profile Header with Big Picture -->
                <div class="flex flex-col items-center mb-10">
                    <div class="relative">
                        <!-- Glow Effect -->
                        <div class="absolute -inset-8 bg-gradient-to-r from-amber-400 via-yellow-400 to-orange-500 rounded-full opacity-30 blur-3xl"></div>
                        
                        @if (Auth::user()->profile_picture)
                            <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" 
                                 id="previewImg"
                                 class="w-48 h-48 rounded-2xl object-cover border-[6px] border-amber-400 shadow-2xl relative z-10">
                        @else
                            <div id="previewImg" 
                                 class="w-48 h-48 bg-gradient-to-br from-zinc-800 to-black rounded-2xl border-[6px] border-amber-400 flex items-center justify-center text-8xl shadow-2xl relative z-10">
                                
                            </div>
                        @endif>
                    </div>
                    <h3 class="text-black mt-4 mb-1">{{ Auth::user()->name }}</h3>
                    <p class="text-amber-400">Nen Survivor • Attendance Tracker</p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-amber-300 mb-2 font-medium">Hunter Name</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" 
                                   class="w-full bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-4 text-black focus:border-amber-400">
                        </div>

                        <div>
                            <label class="block text-amber-300 mb-2 font-medium">Nen Email</label>
                            <input type="email" value="{{ Auth::user()->email }}" readonly
                                   class="w-full bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-4 text-zinc-400">
                        </div>
                    </div>

                    <div>
                        <label class="block text-amber-300 mb-2 font-medium">Upload New Nen Portrait</label>
                        <input type="file" name="profile_picture" id="profilePhoto" accept="image/*"
                               class="w-full bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-4 text-black cursor-pointer">
                    </div>

                    <div class="flex gap-4 pt-6">
                        <a href="{{ route('dashboard') }}" 
                           class="flex-1 text-center py-4 bg-zinc-700 hover:bg-zinc-600 rounded-2xl text-black font-medium">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="flex-1 py-4 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-500 hover:to-orange-500 rounded-2xl text-black font-semibold">
                            Save Nen Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Live Preview -->
    <script>
        document.getElementById('profilePhoto').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    </script>
</x-app-layout>