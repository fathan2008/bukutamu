<x-public-layout title="Registrasi Tamu">
    <div slot="styles">
        <style>
            #signature-canvas { width: 100%; max-width: 400px; height: 160px; background: #fff; border: 2px dashed #CBD5E1; border-radius: 8px; cursor: crosshair; touch-action: none; }
        </style>
    </div>

    <div slot="content">
        <div class="max-w-4xl mx-auto px-6 py-8">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-8 md:p-12">
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-[#0F172A] mb-2 flex items-center gap-2">
                        <i data-lucide="user-plus" class="w-6 h-6 text-blue-600"></i>
                        Pendaftaran Kunjungan Tamu
                    </h1>
                    <p class="text-[#64748B]">Silakan isi semua data dengan benar. Tanda tangan wajib diisi.</p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6">
                        <ul class="list-disc list-inside sm:list-outside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('registrasi.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                        <!-- Data Pribadi -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-[#64748B] mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                       class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                       placeholder="Contoh: Budi Santoso" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-[#64748B] mb-1">Lembaga / Instansi</label>
                                <input type="text" name="organization" value="{{ old('organization') }}"
                                       class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                       placeholder="Contoh: PT Contoh">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-[#64748B] mb-1">Nomor Telepon <span class="text-red-500">*</span></label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                       class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                       placeholder="Contoh: 081234567890" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-[#64748B] mb-1">Kategori Kunjungan <span class="text-red-500">*</span></label>
                                <select name="visit_category_id" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                    <option value="">Pilih kategori...</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('visit_category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-[#64748B] mb-1">Yang Diunjungi <span class="text-red-500">*</span></label>
                                <select name="staff_id" class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                                    <option value="">Pilih guru/staf...</option>
                                    @foreach ($staffs as $staff)
                                        <option value="{{ $staff->id }}" {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                            {{ $staff->name }} ({{ $staff->position }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-[#64748B] mb-1">Tujuan Kunjungan <span class="text-red-500">*</span></label>
                                <textarea name="purpose" rows="3"
                                          class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                          placeholder="Contoh: Rapat orang tua...">{{ old('purpose') }}</textarea>
                            </div>
                        </div>

                        <!-- Tanda Tangan -->
                        <div class="lg:col-span-2 space-y-6">
                            <div class="bg-[#F8FAFC] rounded-xl p-6 border border-[#E2E8F0]">
                                <h3 class="font-semibold text-[#0F172A] mb-4 flex items-center gap-2">
                                    <i data-lucide="signature" class="w-5 h-5 text-blue-600"></i> Tanda Tangan Digital
                                </h3>
                                <p class="text-sm text-[#64748B] mb-4">Buat tanda tangan Anda dengan mouse atau layar sentuh.</p>

                                <canvas id="signature-canvas"></canvas>
                                <div class="flex gap-3 mt-4">
                                    <button type="button" id="btn-clear-signature"
                                            class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-300 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                                    </button>
                                    <button type="button" id="btn-redo-signature"
                                            class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-300 transition opacity-50 pointer-events-none" disabled>
                                        <i data-lucide="rotate-cw" class="w-4 h-4"></i> Ulangi
                                    </button>
                                </div>

                                <input type="hidden" name="signature" id="signature-input">
                                <p class="text-xs text-[#64748B] mt-2" id="signature-status">Belum ada tanda tangan</p>
                            </div>

                            <div class="flex items-start gap-3">
                                <input type="checkbox" name="privacy_consent" id="privacy_consent" class="mt-1 rounded text-blue-600 focus:ring-blue-500" required>
                                <label for="privacy_consent" class="text-sm text-[#64748B] leading-relaxed">
                                    Saya menyetujui <a href="#" class="text-blue-600 hover:underline font-medium">Kebijakan Privasi</a> dan menyetujui data saya diproses untuk keperluan kunjungan ini.
                                </label>
                            </div>
                        </div>

                    </div>

                    <div class="lg:col-span-2 mt-8 pt-6 border-t border-[#E2E8F0]">
                        <button type="submit"
                                class="w-full lg:w-auto px-8 py-4 bg-blue-600 text-white text-lg font-semibold rounded-xl hover:bg-blue-700 transition shadow-lg flex justify-center items-center gap-2">
                            <i data-lucide="save" class="w-5 h-5"></i> Daftar Kunjungan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div slot="scripts">
        <script>
            lucide.createIcons();

            // Signature
            const canvas = document.getElementById('signature-canvas');
            const ctx = canvas.getContext('2d');
            const btnClear = document.getElementById('btn-clear-signature');
            const btnRedo = document.getElementById('btn-redo-signature');
            const signatureInput = document.getElementById('signature-input');
            const signatureStatus = document.getElementById('signature-status');
            let drawing = false;
            let steps = [];
            let step = -1;

            function resizeCanvas() {
                canvas.width = canvas.offsetWidth;
                canvas.height = canvas.offsetHeight;
                ctx.strokeStyle = '#000';
                ctx.lineWidth = 2.5;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                redraw();
            }

            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();

            function redraw() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                if (steps.length) {
                    const img = new Image();
                    img.src = steps[step];
                    img.onload = () => ctx.drawImage(img, 0, 0);
                }
            }

            function startPosition(e) {
                drawing = true;
                const pos = getPosition(e);
                ctx.beginPath();
                ctx.moveTo(pos.x, pos.y);
            }

            function draw(e) {
                if (!drawing) return;
                const pos = getPosition(e);
                ctx.lineTo(pos.x, pos.y);
                ctx.stroke();
            }

            function finished() {
                if (!drawing) return;
                drawing = false;
                steps.push(canvas.toDataURL());
                step++;
                btnRedo.disabled = false;
                updateSignatureStatus();
            }

            function getPosition(e) {
                const rect = canvas.getBoundingClientRect();
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                return { x: clientX - rect.left, y: clientY - rect.top };
            }

            canvas.addEventListener('mousedown', startPosition);
            canvas.addEventListener('mousemove', draw);
            canvas.addEventListener('mouseup', finished);
            canvas.addEventListener('mouseout', finished);
            canvas.addEventListener('touchstart', startPosition);
            canvas.addEventListener('touchmove', draw);
            canvas.addEventListener('touchend', finished);

            btnClear.addEventListener('click', () => {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                steps = [];
                step = -1;
                signatureInput.value = '';
                btnRedo.disabled = true;
                updateSignatureStatus();
            });

            btnRedo.addEventListener('click', () => {
                if (step <= 0) {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    steps = [];
                    step = -1;
                } else {
                    step--;
                    const img = new Image();
                    img.src = steps[step];
                    img.onload = () => ctx.drawImage(img, 0, 0);
                }
                btnRedo.disabled = step <= 0;
                signatureInput.value = step < 0 ? '' : canvas.toDataURL();
                updateSignatureStatus();
            });

            function updateSignatureStatus() {
                const hasSignature = step >= 0;
                signatureStatus.textContent = hasSignature ? 'Tanda tangan telah dibuat.' : 'Belum ada tanda tangan.';
                signatureStatus.className = 'text-xs mt-2 ' + (hasSignature ? 'text-green-600' : 'text-gray-500');
                signatureInput.value = hasSignature ? canvas.toDataURL() : '';
            }

            function validateForm() {
                if (!signatureInput.value) {
                    alert('Tanda tangan digital wajib dibuat.');
                    return false;
                }
                return true;
            }
        </script>
    </div>
</x-public-layout>
