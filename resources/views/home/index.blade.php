@extends('layout')
@section('content')

<div class="page active" id="page-home">

  <!-- HERO -->
  <section class="relative bg-deep-brown min-h-[92vh] flex items-center overflow-hidden">
    <!-- VIDEO BACKGROUND — ganti src dengan path file MP4 Anda -->
    <div class="video-bg-wrap">
      <img
      src="{{ asset('img/foto batik (1).jpg') }}"
      alt="Batik Semarang"
      style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;"
      >
      <!-- Overlay gelap agar teks tetap terbaca -->
      <div class="video-bg-overlay"></div>
    </div>
    <!-- Tetap ada hero-pattern tipis di atas video -->
    <div class="absolute inset-0 hero-pattern opacity-20" style="z-index:1;"></div>
    <div class="absolute inset-0" style="background:radial-gradient(ellipse at 70% 50%,rgba(196,150,58,.08) 0%,transparent 55%);z-index:1;"></div>
    <div class="relative max-w-[1200px] mx-auto px-4 md:px-8 py-20 grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-center w-full">
      <!-- Left -->
      <div>
        <div class="inline-block text-[11px] tracking-[.2em] uppercase text-gold-light border border-gold/40 px-4 py-1.5 mb-7">
          ✦ Sanggar Batik Semarang 16
        </div>
        <h1 class="font-serif text-[clamp(2.4rem,5vw,4rem)] font-semibold leading-[1.15] mb-5 text-cream">
          Gaya Otentik <br><em class="text-gold-light italic"> Semarang Banget</em>
        </h1>
        <p class="text-cream/70 text-[15px] leading-[1.8] mb-8 max-w-[400px]">
          Nikmati kenyamanan batik premium dengan ikon khas Semarang. Mahakarya manual nan presisi yang menceritakan kisah budaya penuh makna.
        </p>
        <div class="flex gap-4 flex-wrap">
          <button onclick="window.location.href='{{ route('koleksi.index') }}'" class="bg-gold text-ink px-8 py-[14px] text-[13px] font-medium tracking-[.08em] uppercase hover:bg-gold-light transition-colors border-none cursor-pointer">
            Jelajahi Koleksi
          </button>
          <button onclick="window.location.href='{{ route('pelatihan.index') }}'"" class="bg-transparent text-white border border-white/35 px-8 py-[14px] text-[13px] font-medium tracking-[.08em] uppercase hover:border-white transition-all cursor-pointer">
            Ikut Pelatihan →
          </button>
        </div>
      </div>
      <!-- Right: Visual Cards -->
      <div class="grid grid-cols-2 gap-3">
  
      </div>
    </div>
    <!-- Stats Bar -->
    <div class="absolute bottom-0 left-0 right-0 border-t border-white/10 bg-black/20 backdrop-blur-sm">
      <div class="max-w-[1200px] mx-auto px-4 md:px-8 grid grid-cols-3 divide-x divide-white/10">
        <div class="py-4 text-center">
          <div class="font-serif text-gold text-xl font-semibold">219</div>
          <div class="text-cream/50 text-[11px] tracking-[.1em] uppercase mt-0.5">Motif Batik</div>
        </div>
        <div class="py-4 text-center">
          <div class="font-serif text-gold text-xl font-semibold">30+</div>
          <div class="text-cream/50 text-[11px] tracking-[.1em] uppercase mt-0.5">Seniman Batik</div>
        </div>
        <div class="py-4 text-center">
          <div class="font-serif text-gold text-xl font-semibold">4.8★</div>
          <div class="text-cream/50 text-[11px] tracking-[.1em] uppercase mt-0.5">Rating Ulasan</div>
        </div>
      </div>
    </div>
  </section>

  <!-- MOTIF STRIP -->
  <div class="bg-deep-brown py-4 overflow-hidden">
    <div class="marquee-track">
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Lawang Sewu Ngawang</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Asemarang</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Blekok Srondol</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Gambang Semarangan</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Merak Mlerok Latar Asem</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Tugu Muda</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Motif Merak Mangu</div>
      <!-- duplicate -->
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Ceng Ho Neng Klenteng</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Merak Njeprak</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Legenda Banyumanik</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Legenda Watu Gong</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Legenda Pleburan</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Goa Kreo</div>
      <div class="flex items-center gap-4 shrink-0 text-[12px] tracking-[.2em] uppercase text-gold-light"><span class="w-1 h-1 bg-gold rounded-full"></span>Batik Legenda Sendang Mulyo</div>
    </div>
  </div>

<!-- CATEGORIES -->
<section class="py-20 px-4 md:px-8 bg-warm-white">
  <div class="max-w-[1200px] mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-end mb-12">
      <div>
        <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1.5">
          Jelajahi Kategori
        </div>

        <h2 class="font-serif text-[clamp(1.8rem,3vw,2.6rem)] font-semibold text-deep-brown leading-tight">
          Temukan <em class="text-rust italic">Batik Pilihanmu</em>
        </h2>
      </div>
    </div>

    <!-- GRID -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">

      <!-- BATIK CAP -->
      <div class="bg-cream border border-border overflow-hidden group rounded-lg shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300">

        <div class="h-[260px] relative overflow-hidden"
             style="background:linear-gradient(135deg,#8B4513,#C4963A);">

          <img src="img/kategori-cap.jpg" alt="Batik Cap"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">

          <!-- FOTO SEGERA HADIR -->
          <div class="absolute inset-0 hidden flex-col items-center justify-center text-center px-4"
               style="background:linear-gradient(160deg,#8B4513,#C4963A,#6B3010);">
            <span class="font-serif text-[15px] tracking-[.15em] uppercase text-white/80">
              Batik Cap
            </span>

            <span class="text-[11px] text-white/50 tracking-[.1em] mt-1">
              Foto segera hadir
            </span>
          </div>

          <!-- OVERLAY -->
          <div class="absolute inset-0 bg-black/25 group-hover:bg-black/40 transition"></div>

          <!-- GRADIENT -->
          <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>

        <!-- TEXT -->
        <div class="p-4 text-center">
          <div class="font-serif text-[18px] uppercase font-semibold text-deep-brown group-hover:text-gold transition-colors">
            Batik Cap
          </div>
        </div>
      </div>


      <!-- BATIK TULIS -->
      <div class="bg-cream border border-border overflow-hidden group rounded-lg shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300">

        <div class="h-[260px] relative overflow-hidden"
             style="background:linear-gradient(135deg,#2D5A27,#5C8A3A);">

          <img src="img/kategori-tulis.jpg" alt="Batik Tulis"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">

          <div class="absolute inset-0 hidden flex-col items-center justify-center text-center px-4"
               style="background:linear-gradient(160deg,#2D5A27,#5C8A3A,#1A3A15);">
            <span class="font-serif text-[15px] tracking-[.15em] uppercase text-white/80">
              Batik Tulis
            </span>

            <span class="text-[11px] text-white/50 tracking-[.1em] mt-1">
              Foto segera hadir
            </span>
          </div>

          <div class="absolute inset-0 bg-black/25 group-hover:bg-black/40 transition"></div>

          <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>

        <div class="p-4 text-center">
          <div class="font-serif text-[18px] uppercase font-semibold text-deep-brown group-hover:text-gold transition-colors">
            Batik Tulis
          </div>
        </div>
      </div>


      <!-- BATIK SARIMBIT -->
      <div class="bg-cream border border-border overflow-hidden group rounded-lg shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300">

        <div class="h-[260px] relative overflow-hidden"
             style="background:linear-gradient(135deg,#5A1A3A,#AA3A6A);">

          <img src="img/kategori-sarimbit.jpg" alt="Batik Sarimbit"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">

          <div class="absolute inset-0 hidden flex-col items-center justify-center text-center px-4"
               style="background:linear-gradient(160deg,#5A1A3A,#AA3A6A,#3A0A2A);">
            <span class="font-serif text-[15px] tracking-[.15em] uppercase text-white/80">
              Batik Sarimbit
            </span>

            <span class="text-[11px] text-white/50 tracking-[.1em] mt-1">
              Foto segera hadir
            </span>
          </div>

          <div class="absolute inset-0 bg-black/25 group-hover:bg-black/40 transition"></div>

          <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>

        <div class="p-4 text-center">
          <div class="font-serif text-[18px] uppercase font-semibold text-deep-brown group-hover:text-gold transition-colors">
            Batik Sarimbit
          </div>
        </div>
      </div>


      <!-- BATIK SUTRA -->
      <div class="bg-cream border border-border overflow-hidden group rounded-lg shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300">

        <div class="h-[260px] relative overflow-hidden"
             style="background:linear-gradient(135deg,#1A2A5A,#3A5AAA);">

          <img src="img/kategori-sutra.jpg" alt="Batik Sutra"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">

          <div class="absolute inset-0 hidden flex-col items-center justify-center text-center px-4"
               style="background:linear-gradient(160deg,#1A2A5A,#3A5AAA,#0A1A40);">
            <span class="font-serif text-[15px] tracking-[.15em] uppercase text-white/80">
              Batik Sutra
            </span>

            <span class="text-[11px] text-white/50 tracking-[.1em] mt-1">
              Foto segera hadir
            </span>
          </div>

          <div class="absolute inset-0 bg-black/25 group-hover:bg-black/40 transition"></div>

          <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>

        <div class="p-4 text-center">
          <div class="font-serif text-[18px] uppercase font-semibold text-deep-brown group-hover:text-gold transition-colors">
            Batik Sutra
          </div>
        </div>
      </div>


      <!-- BATIK SELENDANG -->
      <div class="bg-cream border border-border overflow-hidden group rounded-lg shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300">

        <div class="h-[260px] relative overflow-hidden"
             style="background:linear-gradient(135deg,#2A3A1A,#5A7A2A);">

          <img src="img/kategori-selendang.jpg" alt="Batik Selendang"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">

          <div class="absolute inset-0 hidden flex-col items-center justify-center text-center px-4"
               style="background:linear-gradient(160deg,#2A3A1A,#5A7A2A,#1A2A0A);">
            <span class="font-serif text-[15px] tracking-[.15em] uppercase text-white/80">
              Batik Selendang
            </span>

            <span class="text-[11px] text-white/50 tracking-[.1em] mt-1">
              Foto segera hadir
            </span>
          </div>

          <div class="absolute inset-0 bg-black/25 group-hover:bg-black/40 transition"></div>

          <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>

        <div class="p-4 text-center">
          <div class="font-serif text-[18px] uppercase font-semibold text-deep-brown group-hover:text-gold transition-colors">
            Batik Selendang
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- PRODUCTS -->
  <section class="py-20 px-4 md:px-8 bg-cream" id="products-section">
    <div class="max-w-[1200px] mx-auto">
      <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-8">
        <div>
          <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1.5">Produk Unggulan</div>
          <h2 class="font-serif text-[clamp(1.8rem,3vw,2.6rem)] font-semibold text-deep-brown leading-tight">Koleksi <em class="text-rust italic">Terpopuler</em></h2>
          <p class="mt-1.5 text-muted text-[14px]">Dipilih langsung dari pengrajin batik terbaik nusantara</p>
        </div>
        <div class="flex gap-2 flex-wrap">
          <button class="filter-btn active" data-filter="all" onclick="filterProducts('all',this)">Semua</button>
          <button class="filter-btn" data-filter="tulis" onclick="filterProducts('tulis',this)">Tulis</button>
          <button class="filter-btn" data-filter="cap" onclick="filterProducts('cap',this)">Cap</button>
          <button class="filter-btn" data-filter="print" onclick="filterProducts('print',this)">Print</button>
        </div>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6" id="productGrid"></div>
      <div class="text-center mt-12">
        <button onclick="window.location.href='{{ route('koleksi.index') }}'" class="bg-gold text-ink px-8 py-[14px] text-[13px] font-medium tracking-[.08em] uppercase hover:bg-gold-light transition-colors border-none cursor-pointer">
          Lihat Semua Produk
        </button>
      </div>
    </div>
  </section>

  <!-- BANNER: WORKSHOP PROMO -->
  <div class="bg-deep-brown py-20 px-4 md:px-8 relative overflow-hidden">
    <div class="absolute right-[-5%] top-[-20%] w-[500px] h-[500px] rounded-full" style="background:radial-gradient(circle,rgba(196,150,58,.15) 0%,transparent 60%);"></div>
    <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
      <div class="text-white">
        <div class="text-[11px] tracking-[.2em] uppercase text-gold-light mb-4">✦ Temukan Batik Idealmu</div>
        <h2 class="font-serif text-[clamp(1.8rem,3vw,2.8rem)] font-semibold leading-tight mb-4">Bingung Pilih <em class="text-gold-light italic">Motif Batik</em> yang Tepat?</h2>
        <p class="text-cream/65 leading-[1.8] mb-8 text-[14px]">Dapatkan rekomendasi eksklusif melalui konsultasi pribadi via WhatsApp. Kami siap membantu Anda memilih batik yang selaras dengan gaya, acara, dan karakter Anda.</p>
        <button onclick="window.open('https://wa.me/62811289444')" class="bg-gold text-ink px-8 py-[14px] text-[13px] font-medium tracking-[.08em] uppercase hover:bg-gold-light transition-colors border-none cursor-pointer">
          Konsultasi Via WhatsApp →
        </button>
      </div>
      <div class="flex flex-col gap-4">
        <div class="flex items-center gap-4 bg-white/6 border border-white/10 px-5 py-4 cursor-pointer hover:bg-gold/15 hover:border-gold/30 transition-all">
          <div class="font-serif text-[22px] text-gold-light italic min-w-[30px]">01</div>
          <div class="text-[13px] text-cream/80">Rekomendasi batik yang disesuaikan dengan kebutuhan acara Anda — formal, kasual, hingga momen spesial.</div>
        </div>
        <div class="flex items-center gap-4 bg-white/6 border border-white/10 px-5 py-4 cursor-pointer hover:bg-gold/15 hover:border-gold/30 transition-all">
          <div class="font-serif text-[22px] text-gold-light italic min-w-[30px]">02</div>
          <div class="text-[13px] text-cream/80">Pilihan warna elegan yang selaras dengan gaya, tone kulit, dan preferensi estetika Anda.</div>
        </div>
        <div class="flex items-center gap-4 bg-white/6 border border-white/10 px-5 py-4 cursor-pointer hover:bg-gold/15 hover:border-gold/30 transition-all">
          <div class="font-serif text-[22px] text-gold-light italic min-w-[30px]">03</div>
          <div class="text-[13px] text-cream/80">Konsultasi pribadi untuk menemukan motif dan produk batik terbaik yang benar-benar mencerminkan karakter Anda.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- VIDEO CERITA BATIK -->
  <section class="py-20 px-4 md:px-8 bg-warm-white">
    <div class="max-w-[1200px] mx-auto">

      <!-- Header -->
      <div class="flex items-end justify-between mb-10">
        <div>
          <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1.5">Video Cerita Batik</div>
          <h2 class="font-serif text-[clamp(1.8rem,3vw,2.6rem)] font-semibold text-deep-brown leading-tight">Tonton &amp; Rasakan <em class="text-rust italic">Ceritanya</em></h2>
        </div>
      </div>

      <!-- Video Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- VIDEO 1 -->
        <div class="cursor-pointer group bg-warm-white border border-border rounded-lg overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300" onclick="playVideo(this)">
          <div class="relative overflow-hidden aspect-[16/10]"
               data-src="{{ asset('video/video-1.mp4') }}">
            <video src="{{ asset('video/video-1.mp4') }}" muted playsinline preload="metadata" class="w-full h-full object-cover"></video>
            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/35 transition-all duration-300"></div>
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="w-14 h-14 rounded-full bg-white/90 group-hover:bg-white flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="#3A2A1A"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
            </div>
          </div>
          <div class="p-4">
            <div class="font-serif text-[17px] font-semibold text-deep-brown mb-1 leading-snug group-hover:text-rust transition-colors">Mengenal Batik Semarang 16</div>
            <div class="text-[13px] text-muted leading-[1.6]"> Video ini menampilkan suasana dan keindahan Batik Semarang 16 sebagai rumah budaya batik khas Semarang yang memadukan tradisi, seni, dan nuansa heritage yang hangat.</div>
          </div>
        </div>

        <!-- VIDEO 2 -->
        <div class="cursor-pointer group bg-warm-white border border-border rounded-lg overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300" onclick="playVideo(this)">
          <div class="relative overflow-hidden aspect-[16/10]"
               data-src="{{ asset('video/video-2.mp4') }}">
            <video src="{{ asset('video/video-2.mp4') }}" muted playsinline preload="metadata" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"></video>
            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/35 transition-all duration-300"></div>
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="w-14 h-14 rounded-full bg-white/90 group-hover:bg-white flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="#3A2A1A"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
            </div>
          </div>
          <div class="p-4">
            <div class="font-serif text-[17px] font-semibold text-deep-brown mb-1 leading-snug group-hover:text-rust transition-colors">Pesona Budaya Batik Semarang</div>
            <div class="text-[13px] text-muted leading-[1.6]">Menampilkan keindahan lingkungan dan budaya Kota Semarang yang menjadi inspirasi lahirnya berbagai motif batik penuh filosofi dan nilai sejarah.</div>
          </div>
        </div>

        <!-- VIDEO 3 -->
        <div class="cursor-pointer group bg-warm-white border border-border rounded-lg overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300" onclick="playVideo(this)">
          <div class="relative overflow-hidden aspect-[16/10]"
               data-src="{{ asset('video/video-3.mp4') }}">
            <video src="{{ asset('video/video-3.mp4') }}" muted playsinline preload="metadata" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"></video>
            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/35 transition-all duration-300"></div>
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="w-14 h-14 rounded-full bg-white/90 group-hover:bg-white flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="#3A2A1A"><polygon points="5 3 19 12 5 21 5 3"/></svg>
              </div>
            </div>
          </div>
          <div class="p-4">
            <div class="font-serif text-[17px] font-semibold text-deep-brown mb-1 leading-snug group-hover:text-rust transition-colors">Batik dalam Kehidupan Modern</div>
            <div class="text-[13px] text-muted leading-[1.6]">Menggambarkan bagaimana batik tetap hidup dan berkembang di tengah suasana modern, menjadi bagian dari gaya hidup, seni, dan identitas budaya masa kini.</div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- VIDEO MODAL -->

  <div id="videoModal" onclick="closeVideoModal(event)"
       class="fixed inset-0 z-[999] bg-black/85 hidden items-center justify-center p-4">
    <div class="relative w-full max-w-[900px] aspect-video bg-black shadow-2xl">
      <video id="modalVideo" class="w-full h-full" controls>
        <source src="" type="video/mp4">
      </video>
      <button onclick="closeVideoModal()"
              class="absolute -top-9 right-0 text-white text-[12px] tracking-[.1em] uppercase border-none bg-transparent cursor-pointer hover:text-gold transition-colors">
        &#10005; Tutup
      </button>
    </div>
  </div>

  <!-- TESTIMONIALS -->
  <section class="py-20 px-4 md:px-8 bg-cream">
    <div class="max-w-[1200px] mx-auto">
      <div class="text-center mb-12">
        <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1.5">Kata Mereka</div>
        <h2 class="font-serif text-[clamp(1.8rem,3vw,2.6rem)] font-semibold text-deep-brown leading-tight">Dipercaya <em class="text-rust italic">Ribuan Pembeli</em></h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-warm-white border border-border p-6">
          <div class="text-gold text-[14px] tracking-[2px] mb-3">★★★★★</div>
          <div class="font-serif text-[14px] italic leading-[1.6] text-deep-brown mb-4">"Kualitas batik tulisnya luar biasa! Motif Parang Rusak-nya sangat detail dan halus. Pengiriman cepat."</div>
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-[14px] font-medium text-white bg-rust">SR</div>
            <div><div class="text-[13px] font-medium text-deep-brown">Sari Rahayu</div><div class="text-[11px] text-muted">Jakarta Selatan</div></div>
          </div>
        </div>
        <div class="bg-warm-white border border-border p-6">
          <div class="text-gold text-[14px] tracking-[2px] mb-3">★★★★★</div>
          <div class="font-serif text-[14px] italic leading-[1.6] text-deep-brown mb-4">"Sudah 3 kali beli dari Sekarjati. Selalu puas dengan keaslian motif dan pilihan kain premium."</div>
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-[14px] font-medium text-white bg-sage">BW</div>
            <div><div class="text-[13px] font-medium text-deep-brown">Budi Wirawan</div><div class="text-[11px] text-muted">Surabaya</div></div>
          </div>
        </div>
        <div class="bg-warm-white border border-border p-6">
          <div class="text-gold text-[14px] tracking-[2px] mb-3">★★★★★</div>
          <div class="font-serif text-[14px] italic leading-[1.6] text-deep-brown mb-4">"Batik Mega Mendung-nya cantik sekali. Warnanya cerah dan tidak luntur setelah dicuci berkali-kali!"</div>
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-[14px] font-medium text-white bg-mid-brown">DL</div>
            <div><div class="text-[13px] font-medium text-deep-brown">Dewi Lestari</div><div class="text-[11px] text-muted">Bandung</div></div>
          </div>
        </div>
      </div>
      <div class="text-center mt-10 flex items-center justify-center gap-5">
        <div class="font-serif text-5xl font-semibold text-gold">4.8</div>
        <div>
          <div class="text-[20px] text-gold tracking-[3px]">★★★★★</div>
          <div class="text-[13px] text-muted">dari 2.400+ ulasan verified</div>
        </div>
      </div>
    </div>
  </section>

  <!-- NEWSLETTER -->
  <section class="bg-deep-brown py-20 px-4 md:px-8 text-center">
    <div class="max-w-[1200px] mx-auto">
      <h2 class="font-serif text-[clamp(1.8rem,3vw,2.4rem)] text-cream mb-1.5 font-semibold">Sampaikan <em class="text-gold-light italic">Pesan & Kesan</em> Anda</h2>
      <p class="text-cream/65 text-[14px] mb-8">Berikan kritik, saran, atau pengalaman Anda bersama Batik Semarang 16</p>
      <div class="flex max-w-[460px] mx-auto">
        <input type="email" placeholder="Masukkan Pesan & Kesan kamu..." class="flex-1 bg-white/10 border border-white/20 text-white placeholder-white/40 px-5 py-[14px] text-[14px] outline-none font-sans">
        <button onclick="showToast('Terima kasih sudah memberikan Pesan & Kesan Untuk Batik Semarang 16 🎉')" class="bg-gold border-none text-ink px-6 py-[14px] text-[12px] font-medium tracking-[.1em] uppercase cursor-pointer hover:bg-gold-light transition-colors whitespace-nowrap">Kirim</button>
      </div>
      <p class="text-[11px] mt-4 text-cream/30 tracking-[.06em]">Kami menghargai privasimu. Tidak ada spam.</p>
    </div>
  </section>

</div>
@endsection