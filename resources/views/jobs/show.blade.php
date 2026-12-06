<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Lowongan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="rounded-md bg-green-100 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Detail lowongan --}}
            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-2">
                @if($job->logo)
                    <img src="{{ str_starts_with($job->logo, 'http') ? $job->logo : asset('storage/' . $job->logo) }}"
                        alt="Logo {{ $job->company }}" class="h-20 w-20 rounded object-cover">
                @endif

                <h3 class="text-2xl font-bold text-gray-800">{{ $job->title }}</h3>
                <p class="text-gray-600">{{ $job->company }} - {{ $job->location }}</p>
                <p class="text-gray-600">
                    Gaji: {{ $job->salary ? 'Rp ' . number_format($job->salary, 0, ',', '.') : 'Tidak dicantumkan' }}
                </p>
                <p class="pt-4 text-gray-700 whitespace-pre-line">{{ $job->description }}</p>
            </div>

            {{-- Form upload CV --}}
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Lamar Pekerjaan Ini</h3>

                <form action="{{ route('apply.store', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="cv" value="Upload CV (PDF, maksimal 2 MB)" />
                        <input id="cv" name="cv" type="file" accept="application/pdf" required
                            class="mt-1 block w-full text-sm text-gray-500">
                        <x-input-error :messages="$errors->get('cv')" class="mt-2" />
                    </div>

                    <x-primary-button>Kirim Lamaran</x-primary-button>
                </form>
            </div>

            <a href="{{ route('jobs.index') }}" class="text-sm text-gray-600 underline">Kembali ke daftar lowongan</a>
        </div>
    </div>
</x-app-layout>
