<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 0;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background: #edf2f8;
        }

        .pdf-canvas {
            width: {{ $canvasWidth }}px;
            height: {{ $canvasHeight }}px;
            line-height: 0;
        }

        .pdf-canvas img {
            width: 100%;
            height: 100%;
            display: block;
        }
    </style>
</head>
<body>
    <div class="pdf-canvas">
        <img src="{{ $cardImageDataUri }}" alt="Worker QR Card">
    </div>
</body>
</html>
