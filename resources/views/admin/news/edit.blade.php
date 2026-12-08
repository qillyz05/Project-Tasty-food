<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita | Tasty Food</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 p-4 text-gray-900 sm:p-8">
    <main class="mx-auto max-w-2xl rounded-lg bg-white p-6 shadow sm:p-8">
        <h1 class="mb-6 text-2xl font-bold">Edit Berita</h1>

        @if ($errors->any())
            <div class="mb-5 rounded bg-red-100 p-4 text-sm text-red-800" role="alert">
                <p class="mb-2 font-semibold">Perubahan belum dapat disimpan:</p>
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="title" class="mb-1 block text-sm font-medium">Judul</label>
                <input id="title" type="text" name="title" value="{{ old('title', $news->title) }}" maxlength="255" required class="w-full rounded border p-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">
            </div>
            <div>
                <label for="content" class="mb-1 block text-sm font-medium">Isi berita</label>
                <textarea id="content" name="content" rows="8" required class="w-full rounded border p-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200">{{ old('content', $news->content) }}</textarea>
            </div>
            <div>
                <span class="mb-1 block text-sm font-medium">Foto saat ini</span>
                <img src="{{ $news->image_url }}" class="mb-3 h-32 w-32 rounded object-cover" alt="{{ $news->title }}">
                <label for="image" class="mb-1 block text-sm font-medium">Ganti foto (opsional)</label>
                <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="w-full rounded border bg-gray-50 p-2 text-sm">
                <p class="mt-1 text-xs text-gray-500">Format JPG atau PNG, maksimal 2 MB.</p>
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_main" value="1" @checked(old('is_main', $news->is_main)) class="rounded border-gray-300 text-amber-500 focus:ring-amber-400">
                Jadikan berita utama (menggantikan berita utama saat ini)
            </label>
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.news.index') }}" class="rounded bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300">Batal</a>
                <button type="submit" class="rounded bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-amber-500">Simpan Perubahan</button>
            </div>
        </form>
    </main>
</body>
</html>
