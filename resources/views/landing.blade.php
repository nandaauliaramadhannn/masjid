<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $mosque->name }} - Website Resmi</title>
<meta name="description" content="Website resmi {{ $mosque->name }}. Jadwal sholat, informasi keuangan, pengumuman, dan kegiatan masjid.">
@if($mosque->logo)<link rel="icon" href="{{ asset('storage/'.$mosque->logo) }}" type="image/png">@endif
@vite(['resources/css/app.css'])
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Noto+Naskh+Arabic:wght@400;700&display=swap" rel="stylesheet">
<style>
*{font-family:'Inter',sans-serif}
html{scroll-behavior:smooth}
</style>
</head>
<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50 bg-white/95 backdrop-blur shadow-sm" id="navbar">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="#" class="flex items-center gap-3">
      @if($mosque->logo)<img src="{{ asset('storage/'.$mosque->logo) }}" class="h-10 rounded">@endif
      <div>
        <div class="font-extrabold text-teal-700 text-lg leading-tight">{{ $mosque->name }}</div>
        <div class="text-[0.65rem] text-gray-400 font-medium">{{ $mosque->city ?? '' }}</div>
      </div>
    </a>
    <div class="hidden md:flex items-center gap-6 text-sm font-semibold text-gray-600">
      <a href="#beranda" class="hover:text-teal-600 transition">Beranda</a>
      <a href="#jadwal" class="hover:text-teal-600 transition">Jadwal Sholat</a>
      <a href="#keuangan" class="hover:text-teal-600 transition">Keuangan</a>
      <a href="#donasi" class="hover:text-teal-600 transition">Donasi</a>
      <a href="#pengumuman" class="hover:text-teal-600 transition">Pengumuman</a>
      <a href="#pengurus" class="hover:text-teal-600 transition">Pengurus</a>
      <a href="#kontak" class="hover:text-teal-600 transition">Kontak</a>
    </div>
    <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
  </div>
  <div id="mobileMenu" class="hidden md:hidden px-4 pb-4 space-y-2 text-sm font-semibold text-gray-600 border-t">
    <a href="#beranda" class="block py-2 hover:text-teal-600">Beranda</a>
    <a href="#jadwal" class="block py-2 hover:text-teal-600">Jadwal Sholat</a>
    <a href="#keuangan" class="block py-2 hover:text-teal-600">Keuangan</a>
    <a href="#donasi" class="block py-2 hover:text-teal-600">Donasi</a>
    <a href="#pengumuman" class="block py-2 hover:text-teal-600">Pengumuman</a>
    <a href="#pengurus" class="block py-2 hover:text-teal-600">Pengurus</a>
    <a href="#kontak" class="block py-2 hover:text-teal-600">Kontak</a>
  </div>
</nav>

<!-- HERO SLIDER -->
<section id="beranda" class="relative pt-16 overflow-hidden">
  <div class="relative h-[420px] md:h-[480px]">
    <!-- Slide 1: Welcome -->
    <div class="hero-slide absolute inset-0 flex items-center justify-center bg-gradient-to-br from-teal-700 via-teal-800 to-teal-900 text-white opacity-0 transition-opacity duration-1000">
      <div class="absolute inset-0 opacity-5" style="background-image:url('data:image/svg+xml,%3Csvg width=60 height=60 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cpath d=%22M30 0L60 30L30 60L0 30Z%22 fill=%22none%22 stroke=%22%23fff%22 stroke-width=%220.5%22/%3E%3C/svg%3E')"></div>
      <div class="text-center relative z-10 px-4">
        @if($mosque->logo)<img src="{{ asset('storage/'.$mosque->logo) }}" class="h-20 mx-auto mb-5 rounded-xl shadow-lg">@endif
        <p class="text-teal-200 text-base font-semibold tracking-widest mb-2" style="font-family:'Noto Naskh Arabic',serif">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ</p>
        <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-3">{{ $mosque->name }}</h1>
        <p class="text-teal-100 max-w-xl mx-auto text-sm font-medium">{{ $mosque->address }}</p>
      </div>
    </div>
    <!-- Slide 2: Jadwal Sholat -->
    <div class="hero-slide absolute inset-0 flex items-center justify-center bg-gradient-to-br from-emerald-700 via-emerald-800 to-teal-900 text-white opacity-0 transition-opacity duration-1000">
      <div class="text-center relative z-10 px-4">
        <p class="text-emerald-200 text-sm font-bold tracking-widest mb-2">JADWAL SHOLAT HARI INI</p>
        <h2 class="text-3xl md:text-4xl font-black mb-6">🕌 Waktu Sholat</h2>
        @if($prayerTime)
        <div class="flex flex-wrap justify-center gap-4">
          @foreach([['Subuh','subuh'],['Dzuhur','dzuhur'],['Ashar','ashar'],['Maghrib','maghrib'],['Isya','isya']] as $p)
          <div class="bg-white/10 rounded-xl px-5 py-3 backdrop-blur-sm min-w-[90px]">
            <div class="text-xs font-bold text-emerald-200">{{ $p[0] }}</div>
            <div class="text-2xl font-black mt-1">{{ $prayerTime->{$p[1]} ? \Carbon\Carbon::parse($prayerTime->{$p[1]})->format('H:i') : '--' }}</div>
          </div>
          @endforeach
        </div>
        @endif
      </div>
    </div>
    <!-- Slide 3: Donasi CTA -->
    <div class="hero-slide absolute inset-0 flex items-center justify-center bg-gradient-to-br from-amber-700 via-amber-800 to-yellow-900 text-white opacity-0 transition-opacity duration-1000">
      <div class="text-center relative z-10 px-4">
        <p class="text-amber-200 text-sm font-bold tracking-widest mb-2">DONASI & INFAQ</p>
        <h2 class="text-3xl md:text-4xl font-black mb-3">❤️ Mari Berdonasi</h2>
        <p class="text-amber-100 text-sm max-w-md mx-auto mb-6">Salurkan infaq, sedekah, zakat, dan wakaf untuk kemakmuran masjid.</p>
        <a href="#donasi" class="inline-block px-8 py-3 bg-white text-amber-800 font-bold rounded-xl hover:bg-amber-50 transition shadow-lg text-sm">Lihat Donasi</a>
      </div>
    </div>
    <!-- Dots -->
    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2 z-20">
      <button onclick="goSlide(0)" class="hero-dot w-3 h-3 rounded-full bg-white/40 transition hover:bg-white"></button>
      <button onclick="goSlide(1)" class="hero-dot w-3 h-3 rounded-full bg-white/40 transition hover:bg-white"></button>
      <button onclick="goSlide(2)" class="hero-dot w-3 h-3 rounded-full bg-white/40 transition hover:bg-white"></button>
    </div>
  </div>
</section>

<!-- JADWAL SHOLAT -->
<section id="jadwal" class="py-16 md:py-20 bg-gray-50">
  <div class="max-w-5xl mx-auto px-4">
    <div class="text-center mb-10">
      <p class="text-teal-600 font-bold text-sm tracking-widest mb-1">JADWAL SHOLAT HARI INI</p>
      <h2 class="text-2xl md:text-3xl font-black text-gray-800">Waktu Sholat</h2>
      @if($prayerTime)<p class="text-gray-400 text-sm mt-1">{{ $prayerTime->date->translatedFormat('l, d F Y') }}</p>@endif
    </div>
    @if($prayerTime)
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
      @foreach([['Subuh','subuh','🌙'],['Dzuhur','dzuhur','☀️'],['Ashar','ashar','🌤️'],['Maghrib','maghrib','🌅'],['Isya','isya','🌙']] as $p)
      <div class="bg-white rounded-2xl p-5 text-center shadow-sm border border-gray-100 hover:shadow-md hover:border-teal-200 transition">
        <div class="text-2xl mb-2">{{ $p[2] }}</div>
        <div class="font-bold text-gray-700 text-sm">{{ $p[0] }}</div>
        <div class="text-2xl font-black text-teal-700 mt-1">{{ $prayerTime->{$p[1]} ? \Carbon\Carbon::parse($prayerTime->{$p[1]})->format('H:i') : '--:--' }}</div>
      </div>
      @endforeach
    </div>
    @else
    <p class="text-center text-gray-400">Belum ada data jadwal sholat hari ini.</p>
    @endif

    @if($sermon)
    <div class="mt-10 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
      <h3 class="font-bold text-teal-700 mb-3 text-lg">🕌 Jadwal Khutbah Jum'at</h3>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
        <div class="bg-teal-50 rounded-xl p-4"><span class="text-gray-500 text-xs font-semibold">IMAM</span><div class="font-bold text-gray-800 mt-1">{{ $sermon->imam }}</div></div>
        <div class="bg-teal-50 rounded-xl p-4"><span class="text-gray-500 text-xs font-semibold">KHOTIB</span><div class="font-bold text-gray-800 mt-1">{{ $sermon->khotib }}</div></div>
        <div class="bg-teal-50 rounded-xl p-4"><span class="text-gray-500 text-xs font-semibold">MUAZIN</span><div class="font-bold text-gray-800 mt-1">{{ $sermon->muazin }}</div></div>
      </div>
    </div>
    @endif
  </div>
</section>

<!-- KEUANGAN -->
<section id="keuangan" class="py-16 md:py-20 bg-white">
  <div class="max-w-4xl mx-auto px-4">
    <div class="text-center mb-10">
      <p class="text-teal-600 font-bold text-sm tracking-widest mb-1">TRANSPARANSI KEUANGAN</p>
      <h2 class="text-2xl md:text-3xl font-black text-gray-800">Laporan Keuangan Masjid</h2>
    </div>
    @if($finance)
    <div class="bg-gradient-to-br from-teal-700 to-teal-900 rounded-2xl p-6 md:p-8 text-white shadow-lg">
      <div class="text-center mb-6">
        <span class="bg-white/15 text-sm font-bold px-4 py-1.5 rounded-full">Periode {{ $finance->period_label }}</span>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white/10 rounded-xl p-5">
          <div class="text-teal-200 text-xs font-semibold mb-1">SISA SALDO KEMARIN</div>
          <div class="text-xl md:text-2xl font-black">Rp {{ number_format($finance->saldo_awal,0,',','.') }}</div>
        </div>
        <div class="bg-white/10 rounded-xl p-5">
          <div class="text-green-300 text-xs font-semibold mb-1">PEMASUKAN</div>
          <div class="text-xl md:text-2xl font-black text-green-300">+ Rp {{ number_format($finance->pemasukan,0,',','.') }}</div>
        </div>
        <div class="bg-white/10 rounded-xl p-5">
          <div class="text-red-300 text-xs font-semibold mb-1">PENGELUARAN</div>
          <div class="text-xl md:text-2xl font-black text-red-300">- Rp {{ number_format($finance->pengeluaran,0,',','.') }}</div>
        </div>
        <div class="bg-white/20 rounded-xl p-5 border border-yellow-400/30">
          <div class="text-yellow-300 text-xs font-semibold mb-1">SISA SALDO SEKARANG</div>
          <div class="text-xl md:text-2xl font-black text-yellow-300">Rp {{ number_format($finance->sisa_saldo,0,',','.') }}</div>
        </div>
      </div>
    </div>
    @else
    <p class="text-center text-gray-400">Belum ada data keuangan.</p>
    @endif
  </div>
</section>

<!-- PENGUMUMAN -->
<section id="pengumuman" class="py-16 md:py-20 bg-gray-50">
  <div class="max-w-5xl mx-auto px-4">
    <div class="text-center mb-10">
      <p class="text-teal-600 font-bold text-sm tracking-widest mb-1">INFORMASI TERBARU</p>
      <h2 class="text-2xl md:text-3xl font-black text-gray-800">Pengumuman</h2>
    </div>
    @if($announcements->count())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
      @foreach($announcements as $ann)
      <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition">
        @if($ann->image)<img src="{{ asset('storage/'.$ann->image) }}" class="w-full h-40 object-cover">@else<div class="h-24 bg-gradient-to-r from-teal-400 to-teal-600 flex items-center justify-center text-3xl">📢</div>@endif
        <div class="p-5">
          <span class="text-xs font-bold text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full">{{ ucfirst($ann->type) }}</span>
          <h3 class="font-bold text-gray-800 mt-2 text-lg">{{ $ann->title }}</h3>
          @if($ann->content)<p class="text-gray-500 text-sm mt-2 line-clamp-3">{{ Str::limit(strip_tags($ann->content), 120) }}</p>@endif
        </div>
      </div>
      @endforeach
    </div>
    @else
    <p class="text-center text-gray-400">Belum ada pengumuman.</p>
    @endif
  </div>
</section>

<!-- PENGURUS / STRUKTUR DKM -->
<section id="pengurus" class="py-16 md:py-20 bg-white">
  <div class="max-w-5xl mx-auto px-4">
    <div class="text-center mb-10">
      <p class="text-teal-600 font-bold text-sm tracking-widest mb-1">STRUKTUR ORGANISASI</p>
      <h2 class="text-2xl md:text-3xl font-black text-gray-800">Pengurus DKM</h2>
    </div>
    @if($dkmMembers->count())
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
      @foreach($dkmMembers as $dkm)
      <div class="text-center">
        <div class="w-24 h-24 mx-auto rounded-full border-4 border-teal-200 overflow-hidden bg-teal-50 shadow-sm">
          @if($dkm->photo)<img src="{{ asset('storage/'.$dkm->photo) }}" class="w-full h-full object-cover">
          @else<div class="w-full h-full flex items-center justify-center text-2xl font-black text-teal-400">{{ strtoupper(substr($dkm->name,0,1)) }}</div>@endif
        </div>
        <div class="mt-3 font-bold text-gray-800 text-sm">{{ $dkm->name }}</div>
        <div class="text-xs text-teal-600 font-semibold">{{ $dkm->position }}</div>
      </div>
      @endforeach
    </div>
    @endif

    @if($imams->count())
    <div class="mt-14 text-center mb-8">
      <h3 class="text-xl font-black text-gray-800">Dewan Imam</h3>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
      @foreach($imams as $imam)
      <div class="text-center">
        <div class="w-24 h-24 mx-auto rounded-full border-4 border-yellow-200 overflow-hidden bg-yellow-50 shadow-sm">
          @if($imam->photo)<img src="{{ asset('storage/'.$imam->photo) }}" class="w-full h-full object-cover">
          @else<div class="w-full h-full flex items-center justify-center text-2xl font-black text-yellow-500">{{ strtoupper(substr($imam->name,0,1)) }}</div>@endif
        </div>
        <div class="mt-3 font-bold text-gray-800 text-sm">{{ $imam->name }}</div>
        <div class="text-xs text-yellow-600 font-semibold">{{ $imam->title ?? 'Imam' }}</div>
      </div>
      @endforeach
    </div>
    @endif
  </div>
</section>

<!-- DONASI -->
<section id="donasi" class="py-16 md:py-20 bg-gray-50">
  <div class="max-w-5xl mx-auto px-4">
    <div class="text-center mb-10">
      <p class="text-teal-600 font-bold text-sm tracking-widest mb-1">DONASI & INFAQ</p>
      <h2 class="text-2xl md:text-3xl font-black text-gray-800">Salurkan Donasi Anda</h2>
      <p class="text-gray-400 text-sm mt-2">Transfer ke rekening berikut untuk berdonasi</p>
    </div>
    @if($donationChannels->count())
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      @foreach($donationChannels as $ch)
      <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition text-center">
        @if($ch->logo)<img src="{{ asset('storage/'.$ch->logo) }}" class="h-10 mx-auto mb-3">@endif
        <div class="font-bold text-gray-800 text-lg">{{ $ch->bank_name }}</div>
        <span class="inline-block mt-1 bg-teal-50 text-teal-600 text-xs font-bold px-2 py-0.5 rounded-full">{{ strtoupper($ch->type) }}</span>
        @if($ch->account_number)
        <div class="mt-4 bg-gray-50 rounded-xl p-3">
          <div class="text-xs text-gray-400 font-semibold">No. Rekening</div>
          <div class="text-xl font-black text-teal-700 tracking-widest mt-1">{{ $ch->account_number }}</div>
          @if($ch->account_holder)<div class="text-xs text-gray-500 font-semibold mt-1">a.n. {{ $ch->account_holder }}</div>@endif
        </div>
        @endif
        @if($ch->qr_image)
        <img src="{{ asset('storage/'.$ch->qr_image) }}" class="w-32 h-32 mx-auto mt-4 rounded-lg border border-gray-200 object-contain">
        @endif
        @if($ch->description)<p class="text-gray-400 text-xs mt-3">{{ $ch->description }}</p>@endif
      </div>
      @endforeach
    </div>
    @else
    <p class="text-center text-gray-400">Belum ada channel donasi.</p>
    @endif
  </div>
</section>

<!-- KONTAK / FOOTER -->
<footer id="kontak" class="bg-teal-900 text-white py-14">
  <div class="max-w-5xl mx-auto px-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <div>
        <div class="flex items-center gap-3 mb-4">
          @if($mosque->logo)<img src="{{ asset('storage/'.$mosque->logo) }}" class="h-10 rounded">@endif
          <div class="font-black text-lg">{{ $mosque->name }}</div>
        </div>
        <p class="text-teal-200 text-sm leading-relaxed">{{ $mosque->address }}</p>
        @if($mosque->city || $mosque->province)
        <p class="text-teal-300 text-sm font-semibold mt-2">{{ $mosque->city }}{{ $mosque->city && $mosque->province ? ', ' : '' }}{{ $mosque->province }}</p>
        @endif
      </div>
      <div>
        <h4 class="font-bold text-teal-300 mb-3 text-sm tracking-wider">NAVIGASI</h4>
        <div class="grid grid-cols-2 gap-2 text-sm text-teal-200">
          <a href="#beranda" class="hover:text-white transition">Beranda</a>
          <a href="#jadwal" class="hover:text-white transition">Jadwal Sholat</a>
          <a href="#keuangan" class="hover:text-white transition">Keuangan</a>
          <a href="#donasi" class="hover:text-white transition">Donasi</a>
          <a href="#pengumuman" class="hover:text-white transition">Pengumuman</a>
          <a href="#pengurus" class="hover:text-white transition">Pengurus</a>
        </div>
      </div>
    </div>
    <div class="border-t border-teal-800 mt-10 pt-6 text-center text-teal-400 text-xs">
      &copy; {{ date('Y') }} {{ $mosque->name }}. Semua hak dilindungi.
    </div>
  </div>
</footer>

<!-- SLIDER JS -->
<script>
const slides=document.querySelectorAll('.hero-slide');
const dots=document.querySelectorAll('.hero-dot');
let cur=0, timer;
function goSlide(i){
  slides.forEach(s=>s.classList.remove('opacity-100'));
  dots.forEach(d=>d.classList.remove('bg-white'));
  cur=i;
  slides[cur].classList.add('opacity-100');
  dots[cur].classList.add('bg-white');
  clearInterval(timer);
  timer=setInterval(()=>goSlide((cur+1)%slides.length),5000);
}
if(slides.length>0){goSlide(0);timer=setInterval(()=>goSlide((cur+1)%slides.length),5000);}
</script>
</body>
</html>
