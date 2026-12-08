<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita | Tasty Food</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 p-4 text-gray-900 sm:p-8">
    <main class="mx-auto max-w-6xl rounded-lg bg-white p-5 shadow sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold">Kelola Berita Tasty Food</h1>
            <a href="{{ route('admin.news.create') }}" class="rounded bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-amber-500">+ Tambah Berita</a>
        </div>

        @if (session('success'))
            <p class="mb-4 rounded bg-green-100 p-3 text-sm text-green-800" role="status">{{ session('success') }}</p>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="border p-3">Foto</th>
                        <th class="border p-3">Judul</th>
                        <th class="border p-3">Tipe</th>
                        <th class="border p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($news as $item)
                        <tr>
                            <td class="w-24 border p-3">
                                <img src="{{ $item->image_url }}" class="h-16 w-16 rounded object-cover" alt="{{ $item->title }}">
                            </td>
                            <td class="min-w-56 border p-3">{{ $item->title }}</td>
                            <td class="border p-3">{{ $item->is_main ? 'Berita utama' : 'Berita lainnya' }}</td>
                            <td class="border p-3">
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('admin.news.edit', $item) }}" class="font-semibold text-blue-700 hover:underline">Edit</a>
                                    <form action="{{ route('admin.news.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border p-4 text-center text-gray-500">Belum ada berita di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('home') }}" class="mt-5 inline-block text-sm text-gray-600 hover:underline">&larr; Kembali ke Website</a>
    </main>
</body>
</html>
