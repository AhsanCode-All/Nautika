@extends('layouts.admin')

@section('title', 'Upload Data')

@section('content')

{{-- Header Halaman --}}
<div class="mb-8">
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#183B63] via-[#245B78] to-[#0F766E] px-6 py-6 shadow-sm sm:px-7">
        <div class="pointer-events-none absolute -right-10 -top-16 h-56 w-56 rounded-full border-[28px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-24 right-36 h-44 w-44 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-50">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-200"></span>
                    NAUTIKA · Impor Data
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Impor Data Harian</h2>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                    Impor data lingkungan harian untuk kebutuhan prediksi banjir rob.
                </p>
            </div>

            <div class="inline-flex w-fit shrink-0 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-semibold text-white shadow-sm backdrop-blur-sm">
                <svg class="h-5 w-5 text-teal-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>
                </svg>
                Dataset Lingkungan
            </div>
        </div>
    </div>
</div>

{{-- Informasi Import --}}
<div class="mb-6 overflow-hidden rounded-2xl border border-[#D9E8E5] bg-gradient-to-r from-[#E4F1EE] via-[#F3F8F7] to-[#E2EEEB]">

    <div class="grid grid-cols-1 divide-y divide-[#D3E5DF] md:grid-cols-2 md:divide-x md:divide-y-0">

        {{-- Informasi --}}
        <div class="flex items-start gap-3 p-4 sm:p-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/80 text-[#0F766E] ring-1 ring-[#CDE5DF]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M13 16h-1v-4h-1m1-4h.01M12 18a6 6 0 100-12 6 6 0 000 12z"/>
                </svg>
            </div>

            <div>
                <h3 class="text-sm font-bold text-[#183B63]">
                    Informasi Impor
                </h3>
                <p class="mt-1 text-xs leading-relaxed text-[#426B70]">
                    Gunakan file Excel dataset implementasi yang berisi data lingkungan harian dari seluruh kelurahan.
                </p>
            </div>
        </div>

        {{-- Perhatian --}}
        <div class="flex items-start gap-3 p-4 sm:p-5">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700 ring-1 ring-amber-200">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                </svg>
            </div>

            <div>
                <h3 class="text-sm font-bold text-amber-800">
                    Perhatian
                </h3>
                <p class="mt-1 text-xs leading-relaxed text-amber-800/80">
                    Pastikan struktur kolom dan format data sesuai dengan template dataset implementasi sebelum melakukan impor.
                </p>
            </div>
        </div>

    </div>
</div>

{{-- Pesan Error Validasi --}}
@if ($errors->any())
    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-600">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 4h.01M10.3 3.86L2.9 17.1A2 2 0 004.63 20h14.74a2 2 0 001.73-2.9L13.7 3.86a2 2 0 00-3.4 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-rose-800">Impor gagal divalidasi</h3>
                <ul class="mt-2 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm text-rose-700">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

{{-- Form Upload --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 bg-gradient-to-r from-[#183B63] to-[#0F766E] px-6 py-5">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/20">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3M12 16V4m0 0L8 8m4-4l4 4"/>
                </svg>
            </div>

            <div>
                <h3 class="font-semibold text-white">Pilih File Dataset</h3>
                <p class="mt-1 text-sm text-blue-50/90">
                    Unggah file Excel untuk memasukkan data ke dalam sistem.
                </p>
            </div>
        </div>
    </div>
    
        <form action="{{ route('admin.impor.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-6">

            @csrf

            <label for="file" class="mb-3 block text-sm font-semibold text-slate-700">
                File Excel
            </label>

            {{-- Area Upload --}}
            <div id="dropZone"
                class="rounded-2xl border-2 border-dashed border-[#B8DED5] bg-[#E1F4EF]/55 p-6 text-center transition duration-200 hover:border-[#0F766E] hover:bg-[#E1F4EF]/80 sm:p-10">

                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-[#0F766E] shadow-sm ring-1 ring-[#CDE5DF]">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>
                    </svg>
                </div>

                <p class="mb-2 font-semibold text-slate-800">
                    Pilih file Excel dari komputer
                </p>

                <p class="mb-5 text-xs text-slate-500">
                    atau seret dan letakkan file di area ini
                </p>

                {{-- Tombol Pilih File Custom --}}
                <label for="file"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#BFDAD5] bg-white px-5 py-3 text-sm font-semibold text-[#0F766E] shadow-sm transition hover:border-[#0F766E] hover:bg-[#F3F8F7]">

                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>
                    </svg>

                    Pilih File
                </label>

                <input
                    type="file"
                    name="file"
                    id="file"
                    accept=".xlsx,.xls"
                    required
                    class="sr-only"
                >

                <p class="mt-4 text-xs text-slate-500">
                    Format yang didukung: .xlsx dan .xls
                </p>

                {{-- Informasi File Terpilih --}}
                <div id="filePreview"
                    class="mx-auto mt-5 hidden max-w-xl rounded-xl border border-[#CDE5DF] bg-white p-4 text-left shadow-sm">

                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#E1F4EF] text-[#0F766E]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 3h6l5 5v12a1 1 0 01-1 1H6a1 1 0 01-1-1V4a1 1 0 011-1h2zm6 0v5h5M8 13h8M8 17h8"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p id="fileName"
                            class="truncate text-sm font-semibold text-slate-800">
                            </p>

                            <p id="fileSize"
                            class="mt-1 text-xs text-slate-500">
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-1 text-xs font-semibold text-[#0F766E]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"/>
                            </svg>
                            Terpilih
                        </div>

                    </div>
                </div>

                {{-- Pesan Format Tidak Sesuai --}}
                <p id="fileError" class="mt-3 hidden text-xs font-medium text-red-600">
                    Format file tidak sesuai. Silakan pilih file .xlsx atau .xls.
                </p>

            </div>

            {{-- Footer Form --}}
            <div class="mt-6 flex flex-col justify-between gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center">

                <div class="flex items-start gap-2 text-xs text-slate-500">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#0F766E]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7"/>
                    </svg>

                    <p>Pastikan file yang dipilih merupakan dataset implementasi.</p>
                </div>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0F766E] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#B8DED5] focus:ring-offset-2">

                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 16V4m0 0L8 8m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/>
                    </svg>

                    Impor Data
                </button>

            </div>
        </form>

        {{-- JavaScript Upload File --}}
        <script>
        document.addEventListener('DOMContentLoaded', function () {

            const fileInput = document.getElementById('file');
            const dropZone = document.getElementById('dropZone');
            const filePreview = document.getElementById('filePreview');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const fileError = document.getElementById('fileError');

            if (!fileInput || !dropZone) return;

            function tampilkanFile(file) {

                fileError.classList.add('hidden');
                filePreview.classList.add('hidden');

                if (!file) return;

                const ekstensi = file.name.split('.').pop().toLowerCase();

                if (!['xlsx', 'xls'].includes(ekstensi)) {
                    fileInput.value = '';
                    fileError.classList.remove('hidden');
                    return;
                }

                fileName.textContent = file.name;

                const ukuran = file.size < 1024 * 1024
                    ? (file.size / 1024).toFixed(1) + ' KB'
                    : (file.size / (1024 * 1024)).toFixed(2) + ' MB';

                fileSize.textContent = 'File Excel · ' + ukuran;

                filePreview.classList.remove('hidden');
            }

            fileInput.addEventListener('change', function () {
                tampilkanFile(this.files[0]);
            });

            // Drag and Drop
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    dropZone.classList.add('border-[#0F766E]', 'bg-[#DDF5EF]');
                });
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    dropZone.classList.remove('border-[#0F766E]', 'bg-[#DDF5EF]');
                });
            });

            dropZone.addEventListener('drop', function (event) {

                const files = event.dataTransfer.files;

                if (!files.length) return;

                const transfer = new DataTransfer();
                transfer.items.add(files[0]);

                fileInput.files = transfer.files;

                tampilkanFile(files[0]);
            });

        });
        </script>

@endsection
