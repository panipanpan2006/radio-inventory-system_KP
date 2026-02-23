@extends('app')

@section('title', session('locale') === 'en' ? 'My QR Code - Radio Inventory' : 'QR Code Saya - Radio Inventory')

@section('content')
@php
    $isEn = session('locale') === 'en';
    $instructionText = $isEn
        ? 'Show this QR code to the inventory officer when borrowing or returning equipment.'
        : 'Tunjukkan QR Code ini kepada Petugas Inventaris saat meminjam atau mengembalikan alat.';
    $createdLabel = $isEn ? 'Last Refreshed' : 'Refresh Terakhir';
    $createdAtText = optional($qrRefreshedAtDisplay ?? $user?->created_at)->format('d-m-Y H:i') ?? now()->format('d-m-Y H:i');
    $canRefreshQr = $canRefreshQr ?? false;
    $nextRefreshAtText = $nextRefreshAtText ?? optional($nextRefreshAt ?? null)->format('d-m-Y') ?? now()->startOfMonth()->addMonth()->format('d-m-Y');
    $nextRefreshNote = $nextRefreshNote ?? ($isEn
        ? "QR can be refreshed again on 1 ({$nextRefreshAtText})."
        : "QR akan bisa di refresh lagi pada tanggal 1 ({$nextRefreshAtText}).");
    $refreshConfirmText = $refreshConfirmText ?? ($isEn
        ? "Refresh QR now? {$nextRefreshNote}"
        : "Refresh QR sekarang? {$nextRefreshNote}");
    $logoPath = base_path('Logo_JICT.jpg');
    $logoDataUri = file_exists($logoPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath)) : null;
    $downloadBaseName = trim((string) ($user?->name ?? 'Worker'));
    $downloadBaseName = preg_replace('/[\\\\\/:"*?<>|]+/', '', $downloadBaseName);
    $downloadBaseName = $downloadBaseName !== '' ? $downloadBaseName : 'Worker';
    $downloadPngName = $downloadBaseName . ' - QR Code.png';
    $downloadPdfName = $downloadBaseName . ' - QR Code.pdf';
@endphp

<style>
    .worker-qr-page,
    .worker-qr-page * {
        font-family: "Times New Roman", Times, serif;
    }

    .worker-qr-wrapper {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 16px;
    }

    .worker-qr-card {
        position: relative;
        overflow: hidden;
        width: 100%;
        border-radius: 28px;
        background: linear-gradient(135deg, #dfe9f3 0%, #eef5fc 48%, #ffffff 100%);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(180, 198, 220, 0.5);
    }

    .worker-qr-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 20%;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.58) 0%, rgba(255, 255, 255, 0) 100%);
        pointer-events: none;
        z-index: 0;
    }

    .worker-qr-main {
        position: relative;
        z-index: 1;
        padding: 40px;
        display: flex;
        align-items: flex-start;
        gap: 40px;
    }

    .worker-qr-left {
        flex: 0 0 320px;
        width: 320px;
    }

    .worker-qr-box {
        background: #ffffff;
        border-radius: 22px;
        padding: 20px;
        min-height: 320px;
        width: 320px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(196, 207, 223, 0.65);
        box-shadow: 0 12px 32px rgba(40, 61, 96, 0.1);
    }

    .worker-qr-image {
        width: 280px;
        height: 280px;
        object-fit: cover;
        display: block;
        image-rendering: auto;
    }

    .worker-qr-empty {
        color: #5f6d85;
        text-align: center;
        font-size: 20px;
        line-height: 1.35;
    }

    .worker-qr-created {
        margin-top: 16px;
        text-align: center;
        color: #51627e;
        font-size: 16px;
    }

    .worker-qr-right {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .worker-qr-brand {
        align-self: flex-end;
        background: #ffffff;
        border-radius: 16px;
        min-height: 64px;
        padding: 12px 16px;
        border: 1px solid rgba(199, 210, 226, 0.68);
        box-shadow: 0 10px 26px rgba(58, 82, 121, 0.11);
        text-align: center;
        color: #243651;
        margin-bottom: 20px;
        max-width: 292px;
        margin-right: 0;
        transform: translateY(-2px);
    }

    .worker-qr-brand-title {
        display: block;
        font-size: 20px;
        line-height: 1.15;
        font-weight: 700;
    }

    .worker-qr-brand-logo {
        display: block;
        height: 40px;
        width: auto;
        max-width: 260px;
        margin: 0 auto;
        object-fit: contain;
    }

    .worker-qr-brand-sub {
        display: block;
        margin-top: 2px;
        font-size: 14px;
        color: #4a5e7e;
    }

    .worker-qr-name {
        font-size: 36px;
        line-height: 44px;
        font-weight: 600;
        color: #1b2a40;
        margin-bottom: 8px;
        word-break: break-word;
    }

    .worker-qr-id {
        font-size: 20px;
        color: #333f52;
        margin-bottom: 16px;
        font-weight: 700;
        letter-spacing: 0.4px;
        line-height: 28px;
    }

    .worker-qr-desc {
        font-size: 20px;
        line-height: 32px;
        color: #4a5568;
        max-width: 95%;
    }

    .worker-qr-footer {
        position: relative;
        z-index: 1;
        background: rgba(86, 118, 168, 0.1);
        border-top: 1px solid rgba(167, 187, 217, 0.45);
        padding: 20px 40px;
    }

    .worker-qr-footer ul {
        margin: 0;
        padding-left: 0;
        list-style: none;
        color: #2f405a;
        font-size: 14px;
        line-height: 1.5;
    }

    .worker-qr-footer li {
        position: relative;
        padding-left: 14px;
        margin-bottom: 4px;
    }

    .worker-qr-footer li::before {
        content: "*";
        position: absolute;
        left: 0;
        top: 0;
        color: #2f405a;
    }

    .worker-qr-footer li:last-child {
        margin-bottom: 0;
    }

    @media (max-width: 980px) {
        .worker-qr-main {
            gap: 32px;
            padding: 36px;
        }

        .worker-qr-left {
            flex-basis: 300px;
            width: 300px;
        }

        .worker-qr-box {
            width: 300px;
            min-height: 300px;
            padding: 16px;
        }

        .worker-qr-image {
            width: 268px;
            height: 268px;
        }

        .worker-qr-name {
            font-size: 34px;
            line-height: 40px;
        }

        .worker-qr-desc {
            font-size: 18px;
            line-height: 28px;
        }
    }

    @media (max-width: 768px) {
        .worker-qr-main {
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 32px;
        }

        .worker-qr-left {
            width: 100%;
            flex-basis: auto;
            max-width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .worker-qr-box {
            min-height: 320px;
            width: 320px;
        }

        .worker-qr-right {
            width: 100%;
            max-width: 100%;
            align-items: center;
        }

        .worker-qr-brand {
            align-self: center;
            margin-bottom: 20px;
            margin-right: 0;
        }

        .worker-qr-name {
            font-size: 32px;
            line-height: 40px;
            margin-bottom: 12px;
        }

        .worker-qr-id {
            font-size: 20px;
            margin-bottom: 16px;
            line-height: 28px;
        }

        .worker-qr-desc {
            font-size: 18px;
            line-height: 28px;
            max-width: 100%;
        }

        .worker-qr-footer {
            padding: 20px 32px;
        }

        .worker-qr-footer ul {
            font-size: 14px;
            text-align: left;
        }
    }

    @media (max-width: 420px) {
        .worker-qr-main {
            padding: 24px;
            gap: 24px;
        }

        .worker-qr-box {
            width: 280px;
            min-height: 280px;
            padding: 12px;
        }

        .worker-qr-image {
            width: 256px;
            height: 256px;
        }

        .worker-qr-name {
            font-size: 28px;
            line-height: 36px;
        }

        .worker-qr-id {
            font-size: 18px;
            line-height: 24px;
        }

        .worker-qr-desc {
            font-size: 16px;
            line-height: 24px;
        }

        .worker-qr-footer {
            padding: 16px 24px;
        }
    }
</style>

<div class="worker-qr-page py-8">
    <div class="worker-qr-wrapper">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                <span class="inline-flex items-center justify-center mr-3 text-blue-600" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="6" height="6"></rect>
                        <rect x="15" y="3" width="6" height="6"></rect>
                        <rect x="3" y="15" width="6" height="6"></rect>
                        <path d="M15 15h3v3h-3z"></path>
                        <path d="M18 18h3v3h-3z"></path>
                    </svg>
                </span>{{ $isEn ? 'My QR Code' : 'QR Code Saya' }}
            </h1>
        </div>

        <div class="worker-qr-card" id="workerQrCard">
            <div class="worker-qr-main">
                <div class="worker-qr-left">
                    <div class="worker-qr-box">
                        @if($user && $user->qr_code_url)
                            <img src="{{ $user->qr_code_url }}" alt="QR Code" class="worker-qr-image" width="280" height="280" crossorigin="anonymous">
                        @else
                            <div class="worker-qr-empty">
                                {{ $isEn ? 'QR Code not available' : 'QR Code belum tersedia' }}
                            </div>
                        @endif
                    </div>
                    <div class="worker-qr-created">{{ $createdLabel }} {{ $createdAtText }}</div>
                </div>

                <div class="worker-qr-right">
                    <div class="worker-qr-brand">
                        @if($logoDataUri)
                            <img src="{{ $logoDataUri }}" alt="JICT Logo" class="worker-qr-brand-logo">
                        @else
                            <span class="worker-qr-brand-title">JICT</span>
                            <span class="worker-qr-brand-sub">Internal Worker System</span>
                        @endif
                    </div>

                    <div class="worker-qr-name">{{ $user->name ?? '-' }}</div>
                    <div class="worker-qr-id">{{ $user->nik ?? '-' }}</div>
                    <div class="worker-qr-desc">{{ $instructionText }}</div>
                </div>
            </div>

            <div class="worker-qr-footer">
                <ul>
                    <li>{{ $isEn ? 'Save a screenshot on your phone.' : 'Simpan screenshot di ponsel Anda.' }}</li>
                    <li>{{ $isEn ? 'You may print or laminate it (optional).' : 'Anda dapat mencetak atau melaminasi kartu ini (opsional).' }}</li>
                    <li>{{ $isEn ? 'Show this QR code to the officer when needed.' : 'Tunjukkan QR Code ini kepada petugas saat diperlukan.' }}</li>
                    <li>{{ $isEn ? 'Do not share this code with others.' : 'Jangan bagikan kode ini kepada orang lain.' }}</li>
                </ul>
            </div>
        </div>

        <div class="mt-6 flex flex-col sm:flex-row gap-3 w-full sm:justify-center">
            <form method="POST" action="{{ route('worker.qr.refresh') }}" id="workerQrRefreshForm" data-confirm-text="{{ $refreshConfirmText }}" class="inline-flex">
                @csrf
                <button type="submit" id="workerQrRefreshButton" @if(!$canRefreshQr) disabled @endif class="inline-flex items-center justify-center px-5 py-2 rounded-lg transition font-medium {{ $canRefreshQr ? 'bg-amber-600 text-white hover:bg-amber-700' : 'bg-amber-100 text-amber-700 cursor-not-allowed' }}">
                    <span class="inline-flex items-center justify-center mr-2" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 2v6h-6"></path>
                            <path d="M3 12a9 9 0 0 1 15.55-6.36L21 8"></path>
                            <path d="M3 22v-6h6"></path>
                            <path d="M21 12a9 9 0 0 1-15.55 6.36L3 16"></path>
                        </svg>
                    </span>{{ $isEn ? 'Refresh QR' : 'Refresh QR' }}
                </button>
            </form>
            <button type="button" id="workerQrExportPng" data-fallback-url="{{ route('worker.qr.png') }}" data-download-name="{{ $downloadPngName }}" class="inline-flex items-center justify-center bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                <span class="inline-flex items-center justify-center mr-2" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v12"></path>
                        <path d="M7 10l5 5 5-5"></path>
                        <path d="M5 21h14"></path>
                    </svg>
                </span>{{ $isEn ? 'Download PNG' : 'Unduh PNG' }}
            </button>
            <button type="button" id="workerQrExportPdf" data-fallback-url="{{ route('worker.qr.pdf') }}" data-download-name="{{ $downloadPdfName }}" class="inline-flex items-center justify-center bg-gray-700 text-white px-5 py-2 rounded-lg hover:bg-gray-800 transition font-medium">
                <span class="inline-flex items-center justify-center mr-2" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 3v5a2 2 0 0 0 2 2h5"></path>
                        <path d="M5 12V5a2 2 0 0 1 2-2h7l7 7v9a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2z"></path>
                    </svg>
                </span>{{ $isEn ? 'Download PDF' : 'Unduh PDF' }}
            </button>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center bg-white text-gray-700 px-5 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition font-medium">
                <span class="inline-flex items-center justify-center mr-2" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>
                </span>{{ $isEn ? 'Back to Dashboard' : 'Kembali ke Dasbor' }}
            </a>
        </div>
        <div class="mt-3 text-sm text-center {{ $canRefreshQr ? 'text-amber-700' : 'text-red-600' }}">
            @if($canRefreshQr)
                {{ $isEn ? 'Note:' : 'Catatan:' }} <strong>{{ $nextRefreshNote }}</strong>
            @else
                {{ $isEn ? 'You already refreshed this month.' : 'Anda sudah melakukan refresh bulan ini.' }} <strong>{{ $nextRefreshNote }}</strong>
            @endif
        </div>
    </div>
</div>

<div id="workerQrConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" aria-hidden="true">
    <div id="workerQrConfirmBackdrop" class="absolute inset-0 bg-black/40"></div>
    <div class="relative w-full max-w-md rounded-xl bg-white shadow-xl border border-gray-200 p-5">
        <div class="text-base text-gray-800 leading-relaxed" id="workerQrConfirmMessage">
            {{ $refreshConfirmText }}
        </div>
        <div class="mt-5 flex items-center justify-end gap-2">
            <button type="button" id="workerQrConfirmCancel" class="inline-flex items-center justify-center bg-white text-gray-700 px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition font-medium">
                {{ $isEn ? 'Cancel' : 'Batal' }}
            </button>
            <button type="button" id="workerQrConfirmSubmit" class="inline-flex items-center justify-center bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700 transition font-medium">
                {{ $isEn ? 'Confirm' : 'Konfirmasi' }}
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js" crossorigin="anonymous"></script>
<script>
    (function () {
        var exportButton = document.getElementById('workerQrExportPng');
        var exportPdfButton = document.getElementById('workerQrExportPdf');
        var card = document.getElementById('workerQrCard');
        var refreshForm = document.getElementById('workerQrRefreshForm');
        var refreshButton = document.getElementById('workerQrRefreshButton');
        var confirmModal = document.getElementById('workerQrConfirmModal');
        var confirmBackdrop = document.getElementById('workerQrConfirmBackdrop');
        var confirmCancel = document.getElementById('workerQrConfirmCancel');
        var confirmSubmit = document.getElementById('workerQrConfirmSubmit');
        var confirmMessage = document.getElementById('workerQrConfirmMessage');
        var isConfirmedSubmit = false;
        if (!card || (!exportButton && !exportPdfButton)) {
            return;
        }

        function openConfirmModal(message) {
            if (!confirmModal) {
                return;
            }
            if (confirmMessage) {
                confirmMessage.textContent = message;
            }
            confirmModal.classList.remove('hidden');
            confirmModal.classList.add('flex');
            confirmModal.setAttribute('aria-hidden', 'false');
        }

        function closeConfirmModal() {
            if (!confirmModal) {
                return;
            }
            confirmModal.classList.add('hidden');
            confirmModal.classList.remove('flex');
            confirmModal.setAttribute('aria-hidden', 'true');
        }

        if (refreshForm) {
            refreshForm.addEventListener('submit', function (event) {
                if (isConfirmedSubmit) {
                    return;
                }

                if (refreshButton && refreshButton.disabled) {
                    event.preventDefault();
                    return;
                }

                event.preventDefault();
                var confirmText = refreshForm.getAttribute('data-confirm-text') || '{{ $refreshConfirmText }}';
                openConfirmModal(confirmText);
            });
        }

        if (confirmBackdrop) {
            confirmBackdrop.addEventListener('click', closeConfirmModal);
        }

        if (confirmCancel) {
            confirmCancel.addEventListener('click', closeConfirmModal);
        }

        if (confirmSubmit) {
            confirmSubmit.addEventListener('click', function () {
                isConfirmedSubmit = true;
                closeConfirmModal();
                if (refreshForm) {
                    refreshForm.submit();
                }
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeConfirmModal();
            }
        });

        function waitForImages(root) {
            var images = Array.prototype.slice.call(root.querySelectorAll('img'));
            if (!images.length) {
                return Promise.resolve();
            }
            return Promise.all(images.map(function (img) {
                if (img.complete && img.naturalWidth > 0) {
                    return Promise.resolve();
                }
                return new Promise(function (resolve) {
                    img.addEventListener('load', resolve, { once: true });
                    img.addEventListener('error', resolve, { once: true });
                });
            }));
        }

        function renderOffscreenNode(node) {
            var offscreen = document.createElement('div');
            offscreen.style.position = 'fixed';
            offscreen.style.left = '-10000px';
            offscreen.style.top = '0';
            offscreen.style.width = '1000px';
            offscreen.style.padding = '0';
            offscreen.style.margin = '0';
            offscreen.style.background = 'transparent';

            var clone = node.cloneNode(true);
            clone.style.width = '900px';
            clone.style.maxWidth = '900px';
            clone.style.margin = '0';
            clone.style.transform = 'none';

            offscreen.appendChild(clone);
            document.body.appendChild(offscreen);
            return { offscreen: offscreen, clone: clone };
        }

        function triggerDownload(dataUrl, fileName) {
            var link = document.createElement('a');
            link.href = dataUrl;
            link.download = fileName || 'worker-qr-card.png';
            document.body.appendChild(link);
            link.click();
            link.remove();
        }

        async function renderCardCanvas() {
            if (document.fonts && document.fonts.ready) {
                await document.fonts.ready;
            }

            var prepared = renderOffscreenNode(card);
            try {
                await waitForImages(prepared.clone);

                var scale = Math.max(2, Math.min(3, Math.ceil(window.devicePixelRatio || 2)));
                var width = 900;
                var height = Math.round(prepared.clone.getBoundingClientRect().height);

                return await html2canvas(prepared.clone, {
                    backgroundColor: null,
                    scale: scale,
                    useCORS: true,
                    allowTaint: false,
                    width: width,
                    height: height,
                    windowWidth: width,
                    windowHeight: height,
                    logging: false
                });
            } finally {
                prepared.offscreen.remove();
            }
        }

        if (exportButton) {
            exportButton.addEventListener('click', async function () {
                exportButton.disabled = true;
                var previousLabel = exportButton.innerHTML;
                exportButton.textContent = '{{ $isEn ? 'Rendering...' : 'Memproses...' }}';

                var fallbackUrl = exportButton.getAttribute('data-fallback-url');
                var downloadName = exportButton.getAttribute('data-download-name') || 'worker-qr-card.png';

                try {
                    var canvas = await renderCardCanvas();
                    triggerDownload(canvas.toDataURL('image/png', 1), downloadName);
                } catch (error) {
                    if (fallbackUrl) {
                        window.location.href = fallbackUrl;
                    }
                } finally {
                    exportButton.disabled = false;
                    exportButton.innerHTML = previousLabel;
                }
            });
        }

        if (exportPdfButton) {
            exportPdfButton.addEventListener('click', async function () {
                exportPdfButton.disabled = true;
                var previousLabel = exportPdfButton.innerHTML;
                exportPdfButton.textContent = '{{ $isEn ? 'Rendering...' : 'Memproses...' }}';

                var fallbackUrl = exportPdfButton.getAttribute('data-fallback-url');
                var downloadName = exportPdfButton.getAttribute('data-download-name') || 'worker-qr-card.pdf';

                try {
                    if (!window.jspdf || !window.jspdf.jsPDF) {
                        throw new Error('jsPDF not loaded');
                    }

                    var canvas = await renderCardCanvas();
                    var imageData = canvas.toDataURL('image/png', 1);
                    var widthPt = canvas.width * 0.75;
                    var heightPt = canvas.height * 0.75;
                    var orientation = widthPt >= heightPt ? 'landscape' : 'portrait';
                    var jsPDFCtor = window.jspdf.jsPDF;
                    var pdf = new jsPDFCtor({
                        orientation: orientation,
                        unit: 'pt',
                        format: [widthPt, heightPt],
                        compress: true
                    });

                    pdf.addImage(imageData, 'PNG', 0, 0, widthPt, heightPt, undefined, 'FAST');
                    pdf.save(downloadName);
                } catch (error) {
                    if (fallbackUrl) {
                        window.location.href = fallbackUrl;
                    }
                } finally {
                    exportPdfButton.disabled = false;
                    exportPdfButton.innerHTML = previousLabel;
                }
            });
        }
    })();
</script>
@endsection
