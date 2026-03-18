<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    {{-- <script src="
    https://cdn.jsdelivr.net/npm/iconsax-font-icon@1.1.0/fantasticonrc.min.js
    "></script>
    <link href="
https://cdn.jsdelivr.net/npm/iconsax-font-icon@1.1.0/dist/icons.min.css
" rel="stylesheet"> --}}
    <title>{{ $title }}</title>
</head>

<body>
    {{ $slot }}
</body>

</html>
