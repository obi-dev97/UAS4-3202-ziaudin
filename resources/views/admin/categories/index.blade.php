@extends('layouts.admin')
@section('title', 'Kelola Kategori - Admin')
@section('page_title', 'Kelola Kategori')
@section('page_subtitle', 'Tambahkan, ubah, dan hapus kategori acara di sini.')

@section('content')
<div class="mb-4 grid gap-4 md:grid-cols-[1fr_auto] items-center">
    <form method="GET" action="{{ route('admin.categories.index') }}" class="flex items-center gap-3">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari kategori..." class="w-full md:w-80 px-5 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium" />
        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-slate-900 text-white rounded-2xl font-bold hover:bg-slate-800 transition">Cari</button>
    </form>
    <button type="button" id="openAddCategoryModal" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 active:scale-95 transition">
        + Tambah Kategori Baru
    </button>
</div>

<div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="px-8 py-4 w-16">ID</th>
                    <th class="px-8 py-4">Nama Kategori</th>
                    <th class="px-8 py-4">Dibuat</th>
                    <th class="px-8 py-4">Terakhir Diubah</th>
                    <th class="px-8 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-8 py-6 font-bold text-slate-400">{{ $category->id }}</td>
                        <td class="px-8 py-6">
                            <p class="font-bold text-slate-800">{{ $category->name }}</p>
                        </td>
                        <td class="px-8 py-6 text-slate-500">{{ $category->created_at->format('d M Y H:i') }}</td>
                        <td class="px-8 py-6 text-slate-500">{{ $category->updated_at->format('d M Y H:i') }}</td>
                        <td class="px-8 py-6">
                            <div class="flex gap-2">
                                <button type="button" data-id="{{ $category->id }}" data-name="{{ $category->name }}" class="edit-category-button p-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition" title="Ubah kategori">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button type="button" data-id="{{ $category->id }}" data-name="{{ $category->name }}" class="delete-category-button p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition" title="Hapus kategori">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-slate-500">Belum ada kategori yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-8 py-6 bg-slate-50/50 border-t items-center">
        {{ $categories->links() }}
    </div>
</div>

<div id="addCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
    <div class="relative w-full max-w-2xl rounded-[2.5rem] bg-white shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between px-8 py-6 border-b border-slate-200">
            <div>
                <h2 class="text-2xl font-black text-slate-900">Tambah Kategori Baru</h2>
                <p class="text-slate-500 text-sm">Isi nama kategori baru lalu simpan.</p>
            </div>
            <button type="button" class="close-add-modal text-slate-400 hover:text-slate-900 transition" title="Tutup">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="addCategoryForm" action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6 px-8 py-8">
            @csrf

            <div>
                <label for="addCategoryName" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Kategori</label>
                <input id="addCategoryName" type="text" name="name" value="" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium" required>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end sm:items-center pt-4 border-t border-slate-100">
                <button type="button" class="close-add-modal inline-flex justify-center px-6 py-4 text-slate-500 font-bold hover:text-slate-800 transition rounded-2xl">Batal</button>
                <button type="submit" class="inline-flex justify-center px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<div id="editCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
    <div class="relative w-full max-w-2xl rounded-[2.5rem] bg-white shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between px-8 py-6 border-b border-slate-200">
            <div>
                <h2 id="editCategoryTitle" class="text-2xl font-black text-slate-900">Ubah Kategori</h2>
                <p class="text-slate-500 text-sm">Simpan perubahan nama kategori secara cepat.</p>
            </div>
            <button type="button" class="close-edit-modal text-slate-400 hover:text-slate-900 transition" title="Tutup">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="editCategoryForm" action="" method="POST" class="space-y-6 px-8 py-8">
            @csrf
            @method('PUT')

            <div>
                <label for="editCategoryName" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Kategori</label>
                <input id="editCategoryName" type="text" name="name" value="" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-600 outline-none transition font-medium" required>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end sm:items-center pt-4 border-t border-slate-100">
                <button type="button" class="close-edit-modal inline-flex justify-center px-6 py-4 text-slate-500 font-bold hover:text-slate-800 transition rounded-2xl">Batal</button>
                <button type="submit" class="inline-flex justify-center px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const addModal = document.getElementById('addCategoryModal');
        const editModal = document.getElementById('editCategoryModal');
        const deleteModal = document.getElementById('deleteCategoryModal');
        const editForm = document.getElementById('editCategoryForm');
        const deleteForm = document.getElementById('deleteCategoryForm');
        const editNameInput = document.getElementById('editCategoryName');
        const editTitle = document.getElementById('editCategoryTitle');
        const deleteCategoryText = document.getElementById('deleteCategoryText');
        const addButton = document.getElementById('openAddCategoryModal');
        const closeAddButtons = document.querySelectorAll('.close-add-modal');
        const closeEditButtons = document.querySelectorAll('.close-edit-modal');
        const closeDeleteButtons = document.querySelectorAll('.close-delete-modal');
        const editButtons = document.querySelectorAll('.edit-category-button');
        const deleteButtons = document.querySelectorAll('.delete-category-button');

        addButton.addEventListener('click', function () {
            addModal.classList.remove('hidden');
        });

        closeAddButtons.forEach(button => {
            button.addEventListener('click', function () {
                addModal.classList.add('hidden');
            });
        });

        closeEditButtons.forEach(button => {
            button.addEventListener('click', function () {
                editModal.classList.add('hidden');
            });
        });

        closeDeleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                deleteModal.classList.add('hidden');
            });
        });

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const categoryId = this.dataset.id;
                const categoryName = this.dataset.name;
                editForm.action = `/admin/categories/${categoryId}`;
                editNameInput.value = categoryName;
                editTitle.textContent = `Ubah Kategori #${categoryId}`;
                editModal.classList.remove('hidden');
            });
        });

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const categoryId = this.dataset.id;
                const categoryName = this.dataset.name;
                deleteForm.action = `/admin/categories/${categoryId}`;
                deleteCategoryText.textContent = `Yakin ingin menghapus kategori "${categoryName}"? Aksi ini tidak bisa dibatalkan.`;
                deleteModal.classList.remove('hidden');
            });
        });

        addModal.addEventListener('click', function (event) {
            if (event.target === addModal) {
                addModal.classList.add('hidden');
            }
        });

        editModal.addEventListener('click', function (event) {
            if (event.target === editModal) {
                editModal.classList.add('hidden');
            }
        });

        deleteModal.addEventListener('click', function (event) {
            if (event.target === deleteModal) {
                deleteModal.classList.add('hidden');
            }
        });
    });
</script>

<div id="deleteCategoryModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
    <div class="relative w-full max-w-lg rounded-[2.5rem] bg-white shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between px-8 py-6 border-b border-slate-200">
            <div>
                <h2 class="text-2xl font-black text-slate-900">Hapus Kategori</h2>
                <p id="deleteCategoryText" class="text-slate-500 text-sm">Apakah Anda yakin ingin menghapus kategori ini?</p>
            </div>
            <button type="button" class="close-delete-modal text-slate-400 hover:text-slate-900 transition" title="Tutup">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="deleteCategoryForm" action="" method="POST" class="space-y-6 px-8 py-8">
            @csrf
            @method('DELETE')

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end sm:items-center pt-4 border-t border-slate-100">
                <button type="button" class="close-delete-modal inline-flex justify-center px-6 py-4 text-slate-500 font-bold hover:text-slate-800 transition rounded-2xl">Batal</button>
                <button type="submit" class="inline-flex justify-center px-8 py-4 bg-rose-600 text-white rounded-2xl font-bold shadow-lg shadow-rose-100 hover:bg-rose-700 transition">Hapus Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection
