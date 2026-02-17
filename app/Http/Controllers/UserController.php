<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\BorrowingTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\ActivationApprovedMail;
use App\Mail\RegistrationRejectedMail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class UserController extends Controller{
    protected $userService;
    public function __construct(UserService $userService){
        $this->userService = $userService;
    }

    public function index(Request $request): JsonResponse{
        $users = $this->userService->getAllUsers($request->all());
        return response()->json([
            'success' => true,
            'data' => $users,
            'pending_count' => \App\Models\User::where('is_active', false)->count()
        ]);
    }

    public function activeActivity(): JsonResponse
    {
        $transactions = BorrowingTransaction::active()
            ->with(['borrower.role', 'officer.role', 'details.equipment'])
            ->latest('borrow_date')
            ->get();

        $activeWorkers = [];
        $activeOfficers = [];

        $activeTransactions = $transactions->map(function ($tx) use (&$activeWorkers, &$activeOfficers) {
            $borrower = $tx->borrower;
            $officer = $tx->officer;
            $hasLastActivity = Schema::hasColumn('users', 'last_activity');

            if ($borrower) {
                $activeWorkers[$borrower->id] = [
                    'id' => $borrower->id,
                    'name' => $borrower->name,
                    'role' => $borrower->role?->name,
                    'phone' => $borrower->phone,
                    'last_activity' => ($hasLastActivity && !empty($borrower->last_activity))
                        ? Carbon::createFromTimestamp((int) $borrower->last_activity)->toIso8601String()
                        : null
                ];
            }

            if ($officer) {
                $activeOfficers[$officer->id] = [
                    'id' => $officer->id,
                    'name' => $officer->name,
                    'role' => $officer->role?->name,
                    'phone' => $officer->phone,
                    'last_activity' => ($hasLastActivity && !empty($officer->last_activity))
                        ? Carbon::createFromTimestamp((int) $officer->last_activity)->toIso8601String()
                        : null
                ];
            }

            $equipmentCodes = ($tx->details ?? collect())
                ->map(fn($d) => $d->equipment?->code)
                ->filter()
                ->implode(', ');

            $equipmentNames = ($tx->details ?? collect())
                ->map(fn($d) => $d->equipment?->name)
                ->filter()
                ->implode(', ');

            return [
                'id' => $tx->id,
                'transaction_code' => $tx->transaction_code,
                'borrow_date' => $tx->borrow_date?->toIso8601String(),
                'expected_return_date' => $tx->expected_return_date?->toIso8601String(),
                'status' => $tx->status,
                'borrower' => $borrower ? [
                    'id' => $borrower->id,
                    'name' => $borrower->name,
                    'role' => $borrower->role?->name
                ] : null,
                'officer' => $officer ? [
                    'id' => $officer->id,
                    'name' => $officer->name,
                    'role' => $officer->role?->name
                ] : null,
                'equipment_codes' => $equipmentCodes,
                'equipment_names' => $equipmentNames
            ];
        })->toArray();

        return response()->json([
            'success' => true,
            'data' => [
                'active_transactions' => $activeTransactions,
                'active_workers' => array_values($activeWorkers),
                'active_officers' => array_values($activeOfficers),
                'updated_at' => now()->toIso8601String()
            ]
        ]);
    }

    public function activityUsers(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $role = trim((string) $request->query('role', ''));
        $perPage = $request->query('per_page', '10');

        $query = User::with('role')
            ->whereHas('role', function ($q) {
                $q->whereIn('name', ['Petugas', 'Pekerja']);
            });

        if ($role !== '' && in_array($role, ['Petugas', 'Pekerja'], true)) {
            $query->whereHas('role', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($perPage === 'all') {
            $users = $query->orderBy('name')->get();
            return response()->json([
                'success' => true,
                'data' => $users
            ]);
        }

        $perPageValue = (int) $perPage;
        if ($perPageValue <= 0) {
            $perPageValue = 10;
        }

        $users = $query->orderBy('name')->paginate($perPageValue);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    public function store(Request $request): JsonResponse{
        $result = $this->userService->createUser($request->all());
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 201 : 400);
    }

    public function show($id): JsonResponse{
        $user = $this->userService->getUserById($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function showByNik($nik): JsonResponse
    {
        $user = \App\Models\User::with('role')
            ->where('nik', $nik)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function quickCreateWorker(Request $request): JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:20', 'unique:users,nik'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20']
        ]);

        $password = Str::random(10);
        $result = $this->userService->createUser([
            'nik' => $request->input('nik'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $password,
            'role_id' => 4,
            'phone' => $request->input('phone'),
            'is_active' => true
        ]);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pekerja berhasil ditambahkan',
            'data' => $result['data']
        ], 201);
    }

    public function update(Request $request, $id): JsonResponse{
        $result = $this->userService->updateUser($id, $request->all());
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ], $result['success'] ? 200 : 400);
    }

    public function destroy($id): JsonResponse{
        $result = $this->userService->deleteUser($id);
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message']
        ], $result['success'] ? 200 : 400);
    }

    public function activate($id): JsonResponse{
        $result = $this->userService->activateUser($id);
        return response()->json([
            'success' => $result['success'],
            'message' => $result['message']
        ], $result['success'] ? 200 : 400);
    }

    // Web View Methods
    public function indexView()
    {
        $roles = \App\Models\Role::all();
        return view('users.index', compact('roles'));
    }

    public function workersIndexView()
    {
        return view('users.workers');
    }

    public function showWorker(Request $request, $id)
    {
        $user = \App\Models\User::with('role')->findOrFail($id);
        $roleName = $user->role?->name;
        if (!in_array($roleName, ['Pekerja', 'Petugas'], true)) {
            abort(404);
        }

        $backRoute = 'workers.index';
        $requestedBack = (string) $request->query('back', '');
        if (in_array($requestedBack, ['workers.index', 'users.activity'], true)) {
            $backRoute = $requestedBack;
        }
        return view('users.show', compact('user', 'backRoute'));
    }

    public function activityView()
    {
        return view('users.activity');
    }

    public function workerQrCode()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if ($user && empty($user->qr_code_path)) {
            $user->generateQRCode();
        }

        return view('worker.qr-code', [
            'user' => $user
        ]);
    }

    public function downloadWorkerQrPng()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if ($user && empty($user->qr_code_path)) {
            $user->generateQRCode();
        }

        if (!$user || !$user->qr_code_path) {
            return back()->withErrors(['error' => 'QR Code belum tersedia']);
        }

        $qrPath = Storage::disk('public')->path($user->qr_code_path);
        $logoPath = base_path('Logo_JICT.jpg');

        if (!file_exists($qrPath)) {
            return back()->withErrors(['error' => 'QR Code belum tersedia']);
        }

        $rendered = $this->renderWorkerQrCardCanvas($user, $qrPath, $logoPath);
        $canvas = $rendered['canvas'];

        $downloadBaseName = trim((string) ($user->name ?? 'Worker'));
        $downloadBaseName = preg_replace('/[\\\\\/:"*?<>|]+/', '', $downloadBaseName);
        $downloadBaseName = $downloadBaseName !== '' ? $downloadBaseName : 'Worker';
        $downloadFileName = $downloadBaseName . ' - QR Code.png';

        return response()->streamDownload(function () use ($canvas) {
            imagepng($canvas);
            imagedestroy($canvas);
        }, $downloadFileName, [
            'Content-Type' => 'image/png'
        ]);
    }

    public function downloadWorkerQrPdf()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if ($user && empty($user->qr_code_path)) {
            $user->generateQRCode();
        }

        if (!$user || !$user->qr_code_path) {
            return back()->withErrors(['error' => 'QR Code belum tersedia']);
        }

        $qrFullPath = Storage::disk('public')->path($user->qr_code_path);
        if (!file_exists($qrFullPath)) {
            return back()->withErrors(['error' => 'QR Code belum tersedia']);
        }

        $logoPath = base_path('Logo_JICT.jpg');
        $rendered = $this->renderWorkerQrCardCanvas($user, $qrFullPath, $logoPath);
        $canvas = $rendered['canvas'];
        $canvasWidth = $rendered['width'];
        $canvasHeight = $rendered['height'];

        ob_start();
        imagepng($canvas);
        $pngBinary = (string) ob_get_clean();
        imagedestroy($canvas);

        $cardImageDataUri = 'data:image/png;base64,' . base64_encode($pngBinary);

        $pdf = app('dompdf.wrapper')->loadView('worker.qr-code-pdf-image', [
            'cardImageDataUri' => $cardImageDataUri,
            'canvasWidth' => $canvasWidth,
            'canvasHeight' => $canvasHeight,
        ]);

        $paperWidthPt = (int) round($canvasWidth * 0.75);
        $paperHeightPt = (int) round($canvasHeight * 0.75);
        $pdf->setPaper([0, 0, $paperWidthPt, $paperHeightPt]);

        $downloadBaseName = trim((string) ($user->name ?? 'Worker'));
        $downloadBaseName = preg_replace('/[\\\\\/:"*?<>|]+/', '', $downloadBaseName);
        $downloadBaseName = $downloadBaseName !== '' ? $downloadBaseName : 'Worker';

        return $pdf->download($downloadBaseName . ' - QR Code.pdf');
    }

    private function renderWorkerQrCardCanvas(User $user, string $qrPath, string $logoPath): array
    {
        $scale = 2;
        $canvasWidth = 1800;
        $canvasHeight = 1120;
        $canvas = imagecreatetruecolor($canvasWidth, $canvasHeight);
        imagealphablending($canvas, true);
        imagesavealpha($canvas, true);

        $white = imagecolorallocate($canvas, 255, 255, 255);
        $muted = imagecolorallocate($canvas, 81, 98, 126);
        $dark = imagecolorallocate($canvas, 27, 42, 64);
        $idColor = imagecolorallocate($canvas, 51, 63, 82);
        $descColor = imagecolorallocate($canvas, 74, 85, 104);
        $cardBorder = imagecolorallocate($canvas, 197, 211, 230);
        $qrBorder = imagecolorallocate($canvas, 205, 216, 231);
        $badgeBorder = imagecolorallocate($canvas, 206, 218, 233);
        $footerBg = imagecolorallocate($canvas, 228, 236, 247);
        $shadowA = imagecolorallocate($canvas, 225, 232, 242);
        $shadowB = imagecolorallocate($canvas, 236, 242, 249);

        imagefilledrectangle($canvas, 0, 0, $canvasWidth, $canvasHeight, imagecolorallocate($canvas, 237, 242, 249));

        $timesPath = 'C:\\Windows\\Fonts\\times.ttf';
        $fallbackFontPath = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf');
        $fontPath = file_exists($timesPath) ? $timesPath : $fallbackFontPath;

        $instruction = app()->getLocale() === 'en'
            ? 'Show this QR code to the inventory officer when borrowing or returning equipment.'
            : 'Tunjukkan QR Code ini kepada Petugas Inventaris saat meminjam atau mengembalikan alat';
        $tips = [
            app()->getLocale() === 'en' ? '* Save a screenshot on your phone.' : '* Simpan screenshot di ponsel Anda.',
            app()->getLocale() === 'en' ? '* You may print or laminate it (optional).' : '* Anda dapat mencetak atau melaminasi kartu ini (opsional).',
            app()->getLocale() === 'en' ? '* Show this QR code to the officer when needed.' : '* Tunjukkan QR Code ini kepada petugas saat diperlukan.',
            app()->getLocale() === 'en' ? '* Do not share this code with others.' : '* Jangan bagikan kode ini kepada orang lain.',
        ];

        $cardX = 80;
        $cardY = 48;
        $cardW = 1640;
        $cardH = 1024;
        $cardRadius = 56;
        $this->drawRoundedRectangle($canvas, $cardX, $cardY + 16, $cardW, $cardH, $cardRadius, $shadowA, $shadowA);
        $this->drawRoundedRectangle($canvas, $cardX, $cardY + 8, $cardW, $cardH, $cardRadius, $shadowB, $shadowB);
        $this->drawRoundedRectangle($canvas, $cardX, $cardY, $cardW, $cardH, $cardRadius, $white, $cardBorder);

        $footerHeight = 192;
        $bodyHeight = $cardH - $footerHeight;
        $this->drawVerticalGradient($canvas, $cardX, $cardY, $cardW, $bodyHeight, [223, 233, 243], [255, 255, 255]);

        $highlightHeight = (int) floor($cardH * 0.2);
        for ($i = 0; $i < $highlightHeight; $i++) {
            $alpha = (int) (78 - (78 * ($i / max($highlightHeight - 1, 1))));
            $highlightColor = imagecolorallocatealpha($canvas, 255, 255, 255, max(min($alpha, 127), 0));
            imageline($canvas, $cardX, $cardY + $i, $cardX + $cardW, $cardY + $i, $highlightColor);
        }

        $footerY = $cardY + $cardH - $footerHeight;
        $this->drawRoundedRectangle($canvas, $cardX, $footerY, $cardW, $footerHeight, 48, $footerBg, $footerBg);

        $contentPad = 80;
        $columnGap = 80;
        $leftX = $cardX + $contentPad;
        $leftW = 640;
        $rightX = $leftX + $leftW + $columnGap;
        $rightW = ($cardX + $cardW - $contentPad) - $rightX;

        $badgeW = min(584, $rightW);
        $badgeH = 128;
        $badgeX = $cardX + $cardW - $contentPad - $badgeW;
        $badgeY = $cardY + $contentPad - 4;
        $this->drawRoundedRectangle($canvas, $badgeX, $badgeY, $badgeW, $badgeH, 32, $white, $badgeBorder);

        if (file_exists($logoPath)) {
            $logo = imagecreatefromjpeg($logoPath);
            $logoW = imagesx($logo);
            $logoH = imagesy($logo);
            $logoTargetH = 80;
            $logoTargetW = (int) round($logoW * ($logoTargetH / max($logoH, 1)));
            $maxLogoWidth = $badgeW - 64;
            if ($logoTargetW > $maxLogoWidth) {
                $logoTargetW = $maxLogoWidth;
                $logoTargetH = (int) round($logoH * ($logoTargetW / max($logoW, 1)));
            }
            $logoX = $badgeX + (int) floor(($badgeW - $logoTargetW) / 2);
            $logoY = $badgeY + (int) floor(($badgeH - $logoTargetH) / 2);
            imagecopyresampled($canvas, $logo, $logoX, $logoY, 0, 0, $logoTargetW, $logoTargetH, $logoW, $logoH);
            imagedestroy($logo);
        } else {
            imagettftext($canvas, 36, 0, $badgeX + 48, $badgeY + 76, $dark, $fontPath, 'JICT');
        }

        $qrBoxW = 640;
        $qrBoxH = 640;
        $qrBoxX = $leftX;
        $qrBoxY = $cardY + $contentPad;
        $this->drawRoundedRectangle($canvas, $qrBoxX, $qrBoxY, $qrBoxW, $qrBoxH, 44, $white, $qrBorder);

        $qr = imagecreatefrompng($qrPath);
        $qrTarget = 560;
        $qrX = $qrBoxX + (int) floor(($qrBoxW - $qrTarget) / 2);
        $qrY = $qrBoxY + (int) floor(($qrBoxH - $qrTarget) / 2);
        $this->copyRoundedImage($canvas, $qr, $qrX, $qrY, $qrTarget, $qrTarget, 32);
        imagedestroy($qr);

        $createdLabel = app()->getLocale() === 'en' ? 'Created' : 'Dibuat';
        $createdAt = $user->created_at ? $user->created_at->format('d-m-Y H:i') : now()->format('d-m-Y H:i');
        $createdText = "{$createdLabel} {$createdAt}";
        $createdSize = $this->fitSingleLineFontSize($createdText, $fontPath, 32, 24, $qrBoxW);
        $createdBox = imagettfbbox($createdSize, 0, $fontPath, $createdText);
        $createdWidth = $createdBox[2] - $createdBox[0];
        $createdX = $qrBoxX + (int) round(($qrBoxW - $createdWidth) / 2);
        $createdY = min($qrBoxY + $qrBoxH + 32, $footerY - 32);
        imagettftext($canvas, $createdSize, 0, $createdX, $createdY, $muted, $fontPath, $createdText);

        $textX = $rightX;
        $textY = $cardY + $contentPad + 88;
        $nameFit = $this->fitWrappedText((string) ($user->name ?? '-'), $fontPath, $rightW, 2, 72, 56);
        $nameLines = $nameFit['lines'];
        $nameSize = $nameFit['size'];
        $nameLineStep = 88;
        foreach ($nameLines as $idx => $line) {
            imagettftext($canvas, $nameSize, 0, $textX, $textY + ($idx * $nameLineStep), $dark, $fontPath, $line);
        }

        $nikText = (string) ($user->nik ?? '-');
        $nikY = $textY + (max(count($nameLines), 1) * $nameLineStep) + 24;
        $nikSize = $this->fitSingleLineFontSize($nikText, $fontPath, 40, 32, $rightW);
        imagettftext($canvas, $nikSize, 0, $textX, $nikY, $idColor, $fontPath, $nikText);

        $instructionStartY = $nikY + 40;
        $maxInstructionBottom = $footerY - 40;
        $maxInstructionHeight = max(120, $maxInstructionBottom - $instructionStartY);
        $instructionSize = 40;
        $instructionLines = $this->wrapText($instruction, $fontPath, $instructionSize, $rightW);
        while ($instructionSize > 28) {
            $instructionLineStep = 64;
            if ((count($instructionLines) * $instructionLineStep) <= $maxInstructionHeight && count($instructionLines) <= 5) {
                break;
            }
            $instructionSize -= 1;
            $instructionLines = $this->wrapText($instruction, $fontPath, $instructionSize, $rightW);
        }

        $lineY = $instructionStartY;
        $instructionLineStep = 64;
        foreach ($instructionLines as $line) {
            imagettftext($canvas, $instructionSize, 0, $textX, $lineY, $descColor, $fontPath, $line);
            $lineY += $instructionLineStep;
        }

        $tipSize = 28;
        $tipY = $footerY + 52;
        foreach ($tips as $tip) {
            $tipSize = min($tipSize, $this->fitSingleLineFontSize($tip, $fontPath, 28, 20, $cardW - 160));
        }
        $tipLineStep = (int) round($tipSize * 1.5);
        foreach ($tips as $tip) {
            imagettftext($canvas, $tipSize, 0, $cardX + 80, $tipY, $dark, $fontPath, $tip);
            $tipY += $tipLineStep;
        }

        return [
            'canvas' => $canvas,
            'width' => $canvasWidth,
            'height' => $canvasHeight,
        ];
    }

    private function wrapText(string $text, string $fontPath, int $fontSize, int $maxWidth): array
    {
        if (!file_exists($fontPath)) {
            return [$text];
        }

        $words = preg_split('/\s+/', $text);
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $testLine = $current === '' ? $word : $current . ' ' . $word;
            $box = imagettfbbox($fontSize, 0, $fontPath, $testLine);
            $lineWidth = $box[2] - $box[0];
            if ($lineWidth > $maxWidth && $current !== '') {
                $lines[] = $current;
                $current = $word;
            } else {
                $current = $testLine;
            }
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }

    private function fitWrappedText(string $text, string $fontPath, int $maxWidth, int $maxLines, int $startFontSize, int $minFontSize): array
    {
        $fontSize = $startFontSize;
        $lines = $this->wrapText($text, $fontPath, $fontSize, $maxWidth);

        while ($fontSize > $minFontSize && count($lines) > $maxLines) {
            $fontSize -= 2;
            $lines = $this->wrapText($text, $fontPath, $fontSize, $maxWidth);
        }

        return [
            'size' => $fontSize,
            'lines' => array_slice($lines, 0, max($maxLines, 1)),
        ];
    }

    private function fitSingleLineFontSize(string $text, string $fontPath, int $startFontSize, int $minFontSize, int $maxWidth): int
    {
        if (!file_exists($fontPath)) {
            return $startFontSize;
        }

        $fontSize = $startFontSize;
        while ($fontSize > $minFontSize) {
            $box = imagettfbbox($fontSize, 0, $fontPath, $text);
            $lineWidth = $box[2] - $box[0];
            if ($lineWidth <= $maxWidth) {
                break;
            }
            $fontSize -= 1;
        }

        return $fontSize;
    }

    private function wrapTextByCharacterLimit(string $text, int $maxCharsPerLine): array
    {
        $text = trim($text);
        if ($text === '') {
            return ['-'];
        }

        $words = preg_split('/\s+/u', $text) ?: [];
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = $current === '' ? $word : $current . ' ' . $word;
            if (mb_strlen($candidate) > $maxCharsPerLine && $current !== '') {
                $lines[] = $current;
                $current = $word;
            } else {
                $current = $candidate;
            }
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }

    private function doesTextFitByCharacterEstimate(string $text, int $fontSize, int $maxWidth): bool
    {
        $avgCharWidth = $fontSize * 0.56;
        return (mb_strlen($text) * $avgCharWidth) <= $maxWidth;
    }

    public function showCreate()
    {
        $roles = \App\Models\Role::all();
        return view('users.create', compact('roles'));
    }

    public function showDetail($id)
    {
        $user = \App\Models\User::with('role')->findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function showEdit($id)
    {
        $user = \App\Models\User::with('role')->findOrFail($id);
        $roles = \App\Models\Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function storeWeb(Request $request)
    {
        $result = $this->userService->createUser($request->all());

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function updateWeb(Request $request, $id)
    {
        $data = $request->only(['name', 'nik', 'phone', 'role_id']);
        $data['is_active'] = $request->has('is_active');

        $result = $this->userService->updateUser($id, $data);

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate');
    }

    public function activateUser(Request $request, $id)
    {
        $action = $request->input('action');
        $roleId = $request->input('role_id');
        $reason = trim((string) $request->input('reason'));

        $user = \App\Models\User::find($id);
        if (!$user) {
            $message = 'User tidak ditemukan';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 404);
            }
            return back()->with('error', $message);
        }

        if ($action === 'approve') {
            if (empty($roleId)) {
                $message = 'Role wajib dipilih sebelum aktivasi.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $message], 422)
                    : back()->with('error', $message);
            }

            $result = $this->userService->updateUser($id, [
                'role_id' => $roleId,
                'is_active' => true
            ]);

            if (!$result['success']) {
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $result['message']], 400)
                    : back()->with('error', $result['message']);
            }

            try {
                Mail::to($user->email)->send(new ActivationApprovedMail($user));
            } catch (\Exception $e) {
                Log::warning('Failed to send activation email: ' . $e->getMessage());
            }

            $successMessage = 'Akun berhasil diaktifkan';
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $successMessage])
                : back()->with('success', $successMessage);
        }

        if ($action === 'reject') {
            if ($reason === '') {
                $message = 'Alasan wajib diisi.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $message], 422)
                    : back()->with('error', $message);
            }

            $this->userService->updateUser($id, ['is_active' => false]);

            try {
                Mail::to($user->email)->send(new RegistrationRejectedMail($user, $reason));
            } catch (\Exception $e) {
                Log::warning('Failed to send rejection email: ' . $e->getMessage());
            }

            $message = 'Pendaftaran ditolak dan akun tetap nonaktif.';
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $message])
                : back()->with('success', $message);
        }

        if ($action === 'delete') {
            if ($user->is_active) {
                $message = 'Akun aktif tidak dapat dihapus.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $message], 422)
                    : back()->with('error', $message);
            }
            if ($reason === '') {
                $message = 'Alasan wajib diisi.';
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $message], 422)
                    : back()->with('error', $message);
            }

            $result = $this->userService->deleteUser($id);
            if (!$result['success']) {
                return $request->expectsJson()
                    ? response()->json(['success' => false, 'message' => $result['message']], 400)
                    : back()->with('error', $result['message']);
            }

            $message = 'Akun berhasil dihapus.';
            return $request->expectsJson()
                ? response()->json(['success' => true, 'message' => $message])
                : back()->with('success', $message);
        }

        $message = 'Aksi tidak valid.';
        return $request->expectsJson()
            ? response()->json(['success' => false, 'message' => $message], 422)
            : back()->with('error', $message);
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function showProfile()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $userId = Auth::id();
        $request->validate([
            'phone' => ['nullable', 'string', 'max:20'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120']
        ]);

        $data = $request->only(['phone']);

        if ($request->hasFile('profile_photo')) {
            $user = Auth::user();
            if ($user && $user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $data['profile_photo_path'] = $path;
        }

        $result = $this->userService->updateUser($userId, $data);

        if (!$result['success']) {
            return back()->withErrors($result['errors'] ?? ['error' => $result['message']]);
        }

        $message = session('locale') === 'en' ? 'Profile updated successfully' : 'Profil berhasil diperbarui';
        return back()->with('success', $message);
    }

    public function showChangePassword()
    {
        return view('profile.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();

        if (!$user || !Hash::check($request->current_password, $user->password)) {
            $errorMessage = session('locale') === 'en' ? 'Current password is incorrect.' : 'Password lama tidak sesuai.';
            return back()->withErrors([
                'current_password' => $errorMessage
            ]);
        }

        User::where('id', $user->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        $successMessage = session('locale') === 'en' ? 'Password updated successfully' : 'Password berhasil diubah';
        return back()->with('success', $successMessage);
    }

    private function drawVerticalGradient($image, int $x, int $y, int $width, int $height, array $topRgb, array $bottomRgb): void
    {
        $r1 = $topRgb[0];
        $g1 = $topRgb[1];
        $b1 = $topRgb[2];
        $r2 = $bottomRgb[0];
        $g2 = $bottomRgb[1];
        $b2 = $bottomRgb[2];

        for ($i = 0; $i < $height; $i++) {
            $ratio = $i / max($height - 1, 1);
            $r = (int) ($r1 + ($r2 - $r1) * $ratio);
            $g = (int) ($g1 + ($g2 - $g1) * $ratio);
            $b = (int) ($b1 + ($b2 - $b1) * $ratio);
            $color = imagecolorallocate($image, $r, $g, $b);
            imageline($image, $x, $y + $i, $x + $width, $y + $i, $color);
        }
    }

    private function drawRoundedRectangle($image, int $x, int $y, int $width, int $height, int $radius, $fillColor, $borderColor): void
    {
        imagefilledrectangle($image, $x + $radius, $y, $x + $width - $radius, $y + $height, $fillColor);
        imagefilledrectangle($image, $x, $y + $radius, $x + $width, $y + $height - $radius, $fillColor);

        imagefilledellipse($image, $x + $radius, $y + $radius, $radius * 2, $radius * 2, $fillColor);
        imagefilledellipse($image, $x + $width - $radius, $y + $radius, $radius * 2, $radius * 2, $fillColor);
        imagefilledellipse($image, $x + $radius, $y + $height - $radius, $radius * 2, $radius * 2, $fillColor);
        imagefilledellipse($image, $x + $width - $radius, $y + $height - $radius, $radius * 2, $radius * 2, $fillColor);

        imagerectangle($image, $x + $radius, $y, $x + $width - $radius, $y + $height, $borderColor);
        imagerectangle($image, $x, $y + $radius, $x + $width, $y + $height - $radius, $borderColor);
    }

    private function copyRoundedImage($destination, $source, int $x, int $y, int $targetWidth, int $targetHeight, int $radius): void
    {
        $temp = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($temp, false);
        imagesavealpha($temp, true);
        $transparent = imagecolorallocatealpha($temp, 0, 0, 0, 127);
        imagefilledrectangle($temp, 0, 0, $targetWidth, $targetHeight, $transparent);

        imagecopyresampled($temp, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, imagesx($source), imagesy($source));

        $maxX = $targetWidth - 1;
        $maxY = $targetHeight - 1;
        for ($py = 0; $py <= $maxY; $py++) {
            for ($px = 0; $px <= $maxX; $px++) {
                $inTopLeft = ($px < $radius && $py < $radius);
                $inTopRight = ($px > $maxX - $radius && $py < $radius);
                $inBottomLeft = ($px < $radius && $py > $maxY - $radius);
                $inBottomRight = ($px > $maxX - $radius && $py > $maxY - $radius);

                if ($inTopLeft) {
                    $dx = $radius - $px;
                    $dy = $radius - $py;
                    if (($dx * $dx + $dy * $dy) > ($radius * $radius)) {
                        imagesetpixel($temp, $px, $py, $transparent);
                    }
                } elseif ($inTopRight) {
                    $dx = $px - ($maxX - $radius);
                    $dy = $radius - $py;
                    if (($dx * $dx + $dy * $dy) > ($radius * $radius)) {
                        imagesetpixel($temp, $px, $py, $transparent);
                    }
                } elseif ($inBottomLeft) {
                    $dx = $radius - $px;
                    $dy = $py - ($maxY - $radius);
                    if (($dx * $dx + $dy * $dy) > ($radius * $radius)) {
                        imagesetpixel($temp, $px, $py, $transparent);
                    }
                } elseif ($inBottomRight) {
                    $dx = $px - ($maxX - $radius);
                    $dy = $py - ($maxY - $radius);
                    if (($dx * $dx + $dy * $dy) > ($radius * $radius)) {
                        imagesetpixel($temp, $px, $py, $transparent);
                    }
                }
            }
        }

        imagealphablending($destination, true);
        imagecopy($destination, $temp, $x, $y, 0, 0, $targetWidth, $targetHeight);
        imagedestroy($temp);
    }
}
