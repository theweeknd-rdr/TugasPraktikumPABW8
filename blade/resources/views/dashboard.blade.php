<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- 1. Feedback / Alert Message (Dipindah ke atas agar terlihat) --}}
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm rounded-r"
                    role="alert">
                    <p class="font-bold">Berhasil</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            {{-- 2. Bagian Upload Berkas --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Upload Berkas Baru</h3>
                    </div>

                    <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data"
                        class="mt-2">
                        @csrf
                        <div class="flex flex-col sm:flex-row items-end gap-4">
                            <div class="w-full">
                                <label for="file" class="block text-sm font-medium text-gray-700 mb-1">Pilih
                                    Berkas</label>
                                <input type="file" name="file" id="file"
                                    class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100
                                    border border-gray-300 rounded-lg cursor-pointer focus:outline-none">
                            </div>
                            <div class="w-full sm:w-auto">
                                <button type="submit"
                                    class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 text-white font-medium text-xs leading-tight uppercase rounded shadow-md hover:bg-blue-700 hover:shadow-lg focus:bg-blue-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg transition duration-150 ease-in-out">
                                    Upload
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- 3. Bagian Daftar File --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Daftar File Tersedia</h3>

                    <div class="overflow-x-auto relative">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3 px-6">Nama File</th>
                                    <th scope="col" class="py-3 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (App\Models\Upload::all() as $file)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap">
                                            <div class="flex flex-col">
                                                <span>{{ $file->filename }}</span>
                                                <a href="{{ asset('storage/' . $file->filepath) }}" target="_blank"
                                                    class="text-blue-600 hover:text-blue-800 text-xs mt-1 inline-flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                                        </path>
                                                    </svg>
                                                    Lihat / Download
                                                </a>
                                            </div>
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            @if (auth()->user()->isAdmin() || $file->user_id === auth()->id())
                                                <form action="{{ route('upload.destroy', $file->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus berkas ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="font-medium text-red-600 hover:text-red-900 hover:underline">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 italic text-xs">Akses dibatasi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                @if (App\Models\Upload::count() == 0)
                                    <tr>
                                        <td colspan="2" class="py-4 px-6 text-center text-gray-400 italic">Belum ada
                                            file yang diupload.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- 4. Bagian Daftar User (Admin Only) --}}
            @if (auth()->user()->isAdmin())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex items-center mb-4">
                            <span
                                class="bg-yellow-100 text-yellow-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">ADMIN
                                AREA</span>
                            <h3 class="text-lg font-medium text-gray-900">Manajemen User</h3>
                        </div>

                        <div class="overflow-x-auto relative">
                            <table class="w-full text-sm text-left text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                    <tr>
                                        <th scope="col" class="py-3 px-6">Nama</th>
                                        <th scope="col" class="py-3 px-6">Email</th>
                                        <th scope="col" class="py-3 px-6 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach (\App\Models\User::all() as $user)
                                        <tr class="bg-white border-b hover:bg-gray-50">
                                            <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap">
                                                {{ $user->name }}</td>
                                            <td class="py-4 px-6">{{ $user->email }}</td>
                                            <td class="py-4 px-6 text-center">
                                                @if ($user->id !== auth()->id())
                                                    <form action="{{ route('users.destroy', $user->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-xs px-3 py-1.5 text-center">
                                                            Hapus User
                                                        </button>
                                                    </form>
                                                @else
                                                    <span
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Anda
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
