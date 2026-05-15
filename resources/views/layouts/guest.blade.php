{{-- ════════════════════════════════════════════════════
     resources/views/layouts/guest.blade.php
     ════════════════════════════════════════════════════ --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f1ec; color: #1a1a1a; margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .serif { font-family: 'Instrument Serif', Georgia, serif; }
        .auth-card {
            background: #fff; border: 1px solid #e8e3dc; border-radius: 16px;
            padding: 2.5rem; width: 100%; max-width: 400px; margin: 1.5rem;
        }
        .auth-logo { font-family: 'Instrument Serif', serif; font-size: 1.3rem; color: #1a1a1a; text-decoration: none; margin-bottom: 2rem; display: block; }
        .auth-logo span { color: #c0392b; }
        .form-label { display: block; font-size: 0.8rem; font-weight: 500; color: #52525b; margin-bottom: 0.4rem; }
        .form-input {
            width: 100%; border: 1px solid #e4e4e7; border-radius: 8px;
            padding: 0.6rem 0.9rem; font-size: 0.875rem; font-family: 'Inter',sans-serif;
            color: #1a1a1a; outline: none; transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input:focus { border-color: #a1a1aa; box-shadow: 0 0 0 3px rgba(0,0,0,0.05); }
        .form-error { font-size: 0.75rem; color: #dc2626; margin-top: 0.3rem; }
        .btn-submit {
            width: 100%; background: #1a1a1a; color: #f9f7f4; border: none;
            padding: 0.65rem; border-radius: 8px; font-size: 0.875rem;
            font-family: 'Inter',sans-serif; font-weight: 500; cursor: pointer; transition: background 0.15s;
        }
        .btn-submit:hover { background: #c0392b; }
    </style>
</head>
<body>
    {{ $slot }}
    @livewireScripts
</body>
</html>
