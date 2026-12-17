<div
    class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-slate-950">

    {{-- Header --}}
    <div
        class="border-b border-slate-200 bg-slate-50 px-4 py-4 dark:border-white/10 dark:bg-white/5">

        <div class="flex items-center justify-between gap-3">

            <div>
                <p
                    class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    Operation
                </p>

                <h2
                    class="mt-1 text-base font-bold text-slate-950 dark:text-white">
                    MONITORING REEFER
                </h2>
            </div>

            <span
                class="rounded-md bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-300">
                ACTIVE
            </span>

        </div>

    </div>


    {{-- Form --}}
    <form
        data-store-form
        enctype="multipart/form-data"
        class="space-y-5 p-4">


        {{-- No Container --}}
        <div>

            <label
                for="monitoringreefer-no-cont"
                class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                No Container
            </label>

            <input
                id="monitoringreefer-no-cont"
                type="text"
                name="nomerkon"
                value="{{ $nilai->NO_CONT ?? '' }}"
                readonly
                class="mt-2 h-11 w-full rounded-md border border-slate-200 bg-slate-100 px-3 text-sm font-bold text-slate-800 dark:border-white/10 dark:bg-white/5 dark:text-white">

        </div>


        {{-- Temperature Sebelumnya --}}
        <div>

            <label
                for="monitoringreefer-temp-before"
                class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                Temperature Sebelumnya
            </label>

            <input
                id="monitoringreefer-temp-before"
                type="text"
                value="{{ $temprev->TEMPERATURE_MONITOR ?? '-' }}"
                readonly
                class="mt-2 h-11 w-full rounded-md border border-slate-200 bg-slate-100 px-3 text-sm font-medium text-slate-700 dark:border-white/10 dark:bg-white/5 dark:text-slate-200">

        </div>


        {{-- Temperature Saat Ini --}}
        <div>

            <label
                for="monitoringreefer-temperature"
                class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                Temperature Saat Ini
            </label>

            <input
                id="monitoringreefer-temperature"
                type="text"
                name="temperature"
                required
                autocomplete="off"
                placeholder="Masukkan temperature"
                class="mt-2 h-11 w-full rounded-md border border-slate-200 bg-white px-3 text-sm font-medium text-slate-950 outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 dark:border-white/10 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-500">

        </div>


        {{-- Note --}}
        <div>

            <label
                for="monitoringreefer-note"
                class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                Note
            </label>

            <textarea
                id="monitoringreefer-note"
                name="note"
                rows="4"
                placeholder="Masukkan catatan jika diperlukan"
                class="mt-2 w-full resize-none rounded-md border border-slate-200 bg-white px-3 py-3 text-sm font-medium text-slate-950 outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 dark:border-white/10 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-500"></textarea>

        </div>


        {{-- Foto Validasi Monitoring (Wajib) --}}
        <div>

            <label
                for="monitoringreefer-image"
                class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                Foto Validasi Monitoring <span class="text-red-600">*</span>
            </label>

            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                Ambil foto display temperatur / container reefer untuk validasi (wajib, maks. 5 MB).
            </p>

            <input
                id="monitoringreefer-image"
                type="file"
                name="image"
                accept="image/*"
                capture="environment"
                required
                data-image-input
                class="mt-2 block w-full cursor-pointer rounded-md border border-dashed border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-700 file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-sky-700 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-sky-800 dark:border-white/15 dark:bg-slate-900 dark:text-slate-200">

            <div
                data-image-preview-wrapper
                class="mt-3 hidden rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-white/10 dark:bg-slate-900">
                <div class="mb-2 flex items-center justify-between text-xs font-semibold text-slate-600 dark:text-slate-300">
                    <span data-image-filename>Preview Foto</span>
                    <button
                        type="button"
                        data-image-clear
                        class="text-red-600 hover:underline dark:text-red-400">
                        Hapus Foto
                    </button>
                </div>
                <img
                    data-image-preview
                    src=""
                    alt="Preview Foto Monitoring Reefer"
                    class="max-h-64 w-full rounded-md object-contain">
            </div>

        </div>


        {{-- Hidden Waktu Plugin --}}
        <input
            type="hidden"
            name="w_plugin"
            value="{{ $nilai->WAKTU ?? '' }}">


        {{-- Action --}}
        <div
            class="border-t border-slate-200 pt-4 dark:border-white/10">

            <button
                type="submit"
                data-store-button
                class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-md bg-sky-700 px-5 py-2 text-sm font-bold text-white transition hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 disabled:cursor-not-allowed disabled:opacity-70">

                MONITORING

            </button>

        </div>

    </form>

</div>