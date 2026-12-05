@props(['title' => null])
<!DOCTYPE html>
<html lang="tr">
<head>
    <x-layouts.head :title="$title" />
</head>
<body class="min-h-dvh">
    <div class="grid min-h-dvh lg:grid-cols-[1.05fr_1fr]">
        {{-- Sol: çivit paneli — marka renginin geniş alana sahip olduğu tek yer --}}
        <aside class="relative hidden overflow-hidden bg-[#2e2394] p-12 text-white lg:flex lg:flex-col" aria-hidden="true">
            <div class="absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(#ffffff 0.6px, transparent 0.6px); background-size: 6px 6px;"></div>
            <a href="{{ url('/') }}" class="relative font-display text-[30px] font-bold">EduSocial<span class="text-[#ff8a70]">.</span></a>
            <div class="relative mt-auto max-w-md">
                <p class="font-display text-[44px] leading-[1.08] font-semibold">Anlatabiliyorsan,<br><span class="relative inline-block">öğreniyorsun.<svg class="absolute -bottom-2 left-0 w-full" height="12" viewBox="0 0 300 12" preserveAspectRatio="none"><path d="M3 8c60-5 140-6 294-2" stroke="#ff8a70" stroke-width="4" fill="none" stroke-linecap="round"/></svg></span></p>
                <p class="mt-6 text-[16px] leading-relaxed text-[#d9d3ff]">Öğrenciler, mezunlar, veliler ve eğitimciler için; soruların, notların ve duyuruların aynı defterde buluştuğu güvenli bir öğrenme ağı.</p>
                <div class="mt-10 flex gap-6 border-t border-white/15 pt-6 text-[13px] text-[#d9d3ff]">
                    <span class="flex items-center gap-2"><span class="h-4 w-[3px] rounded bg-[#d9d3ff]"></span>Not</span>
                    <span class="flex items-center gap-2"><span class="h-4 w-[3px] rounded bg-[#ff8a70]"></span>Soru</span>
                    <span class="flex items-center gap-2"><span class="h-4 w-[3px] rounded bg-[#f2c14e]"></span>Duyuru</span>
                </div>
            </div>
        </aside>

        <main class="flex items-center justify-center px-5 py-12">
            <div class="w-full max-w-[400px]">
                <a href="{{ url('/') }}" class="mb-10 block font-display text-[26px] font-bold text-brand lg:hidden dark:text-ink">EduSocial<span class="text-highlight">.</span></a>
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
