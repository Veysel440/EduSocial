@props(['title' => null])
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? $title.' · ' : '' }}EduSocial</title>
<meta name="theme-color" content="#20483e">
{{-- Tema, ilk boyamadan önce seçilir: kayıtlı tercih yoksa sistem tercihi (Kara Tahta) --}}
<script>
    (() => {
        const saved = localStorage.getItem('theme');
        const dark = saved ? saved === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.dataset.theme = dark ? 'dark' : 'light';
    })();
</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
