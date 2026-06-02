@extends('layout')
@section('content')

<!-- ═══════════════════════════════════════════
     PAGE: RESERVASI PELATIHAN
═══════════════════════════════════════════ -->
<div class="page active" id="page-reservation">
  <!-- Hero Section -->
  <section class="relative bg-deep-brown py-24 px-4 md:px-8 overflow-hidden">
    <!-- Background sama seperti Beranda -->
    <div class="video-bg-wrap">
      <img
        src="img/foto batik (1).jpg"
        alt="Batik Semarang"
        style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;"
      >
      <div class="video-bg-overlay"></div>
    </div>
    <div class="absolute inset-0 hero-pattern opacity-20" style="z-index:1;"></div>
    <div class="absolute inset-0" style="background:radial-gradient(ellipse at 30% 60%,rgba(196,150,58,.10) 0%,transparent 55%);z-index:1;"></div>
    <div class="relative max-w-[1200px] mx-auto text-center" style="position:relative;z-index:2;">
      <div class="inline-block text-[11px] tracking-[.2em] uppercase text-gold-light border border-gold/40 px-4 py-1.5 mb-6">✦ Sanggar Batik Semarang 16</div>
      <h1 class="font-serif text-[clamp(2rem,5vw,3.5rem)] font-semibold text-cream leading-tight mb-5">
        Belajar Seni <em class="text-gold-light italic">Mencanting Batik</em><br>Langsung dari Ahlinya
      </h1>
      <p class="text-cream/70 text-[16px] leading-[1.8] max-w-[600px] mx-auto mb-10">
        Pelajari seni membatik autentik — dari mencanting, pewarnaan alami, hingga finishing. Tersedia kelas reguler, privat, dan workshop intensif.
      </p>
      <div class="flex justify-center gap-4 flex-wrap">
        <button onclick="document.getElementById('res-form').scrollIntoView({behavior:'smooth'})" class="bg-gold text-ink px-8 py-[14px] text-[13px] font-medium tracking-[.08em] uppercase hover:bg-gold-light transition-colors border-none cursor-pointer">
          Reservasi Sekarang
        </button>
        <button onclick="document.getElementById('res-jadwal').scrollIntoView({behavior:'smooth'})" class="bg-transparent text-white border border-white/35 px-8 py-[14px] text-[13px] font-medium tracking-[.08em] uppercase hover:border-white transition-all cursor-pointer">
          Lihat Jadwal
        </button>
      </div>
    </div>
  </section>

<!-- Keunggulan -->
  <section class="py-16 px-4 md:px-8 bg-warm-white">
    <div class="max-w-[1200px] mx-auto">
      <!-- Icon Canting -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="text-center p-6 border border-border bg-cream">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            class="w-10 h-10 text-gold mx-auto mb-3">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M4 20h4l10-10a2 2 0 10-4-4L4 16v4z"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M13.5 6.5l4 4"/>
        </svg>
          <div class="font-serif text-[16px] font-semibold text-deep-brown mb-1">Mencanting Tulis</div>
          <div class="text-[13px] text-muted">Teknik tradisional dengan canting dan malam panas</div>
        </div>
        <!-- Icon Pewarnaaan -->
        <div class="text-center p-6 border border-border bg-cream">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
          class="w-10 h-10 text-gold mx-auto mb-3">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
          d="M12 3a9 9 0 100 18c1.8 0 3-1.2 3-2.5 0-.5-.2-.9-.5-1.3-.3-.4-.5-.8-.5-1.2 0-1 .8-1.8 1.8-1.8H17a4 4 0 000-8h-1.5c-1 0-1.8-.8-1.8-1.8 0-.4.2-.8.5-1.2.3-.4.5-.8.5-1.3C14 4.2 13.8 3 12 3z"/>
          <circle cx="7.5" cy="11" r="1"/>
          <circle cx="10" cy="7.5" r="1"/>
          <circle cx="14.5" cy="8" r="1"/>
        </svg>
          <div class="font-serif text-[16px] font-semibold text-deep-brown mb-1">Pewarnaan Alami</div>
          <div class="text-[13px] text-muted">Menggunakan bahan-bahan alam ramah lingkungan</div>
        </div>
        <!-- Icon Pengajar -->
        <div class="text-center p-6 border border-border bg-cream">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            class="w-10 h-10 text-gold mx-auto mb-3">
            <circle cx="12" cy="8" r="3.5" stroke-width="1.5"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M4 20c0-3.5 3.5-6 8-6s8 2.5 8 6"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M17 10l2 2 3-3"/>
          </svg>
          <div class="font-serif text-[16px] font-semibold text-deep-brown mb-1">Pengajar Ahli</div>
          <div class="text-[13px] text-muted">Dibimbing langsung pengrajin batik berpengalaman</div>
        </div>
        <!-- Icon Penghargaan -->
        <div class="text-center p-6 border border-border bg-cream">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
          class="w-10 h-10 text-gold mx-auto mb-3">
          <circle cx="12" cy="8" r="6" stroke-width="1.5"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M8 14l-2 6 6-3 6 3-2-6"/>
        </svg>
          <div class="font-serif text-[16px] font-semibold text-deep-brown mb-1">Sertifikat</div>
          <div class="text-[13px] text-muted">Dapatkan sertifikat keahlian membatik resmi</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Harga Pelatihan -->
  <section class="py-20 px-4 md:px-8 bg-cream" id="res-jadwal">
    <div class="max-w-[1200px] mx-auto">
      <div class="text-center mb-12">
        <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1.5">Harga Pelatihan</div>
        <h2 class="font-serif text-[clamp(1.8rem,3vw,2.6rem)] font-semibold text-deep-brown leading-tight">Pilih <em class="text-rust italic">Jenis Pelatihanmu</em></h2>
        <p class="mt-3 text-muted text-[14px] max-w-[520px] mx-auto">Harga sudah termasuk alat, bahan, dan bimbingan langsung dari pengrajin batik berpengalaman.</p>
      </div>

      <!-- TABEL HARGA DESKTOP -->
      <div class="hidden md:block mb-16 overflow-hidden border border-border shadow-sm">
        <!-- Header -->
        <div class="grid grid-cols-4 bg-deep-brown text-cream">
          <div class="px-6 py-4 text-[12px] font-semibold tracking-[.1em] uppercase">Jenis Pelatihan</div>
          <div class="px-6 py-4 text-[12px] font-semibold tracking-[.1em] uppercase text-center border-l border-white/10">
            <span class="flex flex-col items-center gap-1"><span class="text-xl"></span>Pelajar</span>
          </div>
          <div class="px-6 py-4 text-[12px] font-semibold tracking-[.1em] uppercase text-center border-l border-white/10">
            <span class="flex flex-col items-center gap-1"><span class="text-xl"></span>Umum</span>
          </div>
          <div class="px-6 py-4 text-[12px] font-semibold tracking-[.1em] uppercase text-center border-l border-white/10 relative">
            <span class="flex flex-col items-center gap-1"><span class="text-xl"></span>Turis</span>
            <span class="absolute top-2 right-2 bg-gold text-ink text-[9px] font-bold px-2 py-0.5 tracking-wider uppercase">Populer</span>
          </div>
        </div>

        <!-- Row 1: Sapu tangan -->
        <div class="grid grid-cols-4 bg-warm-white border-t border-border hover:bg-[#FAF0DE] transition-colors group">
          <div class="px-6 py-5 flex items-center gap-3">
            <div>
              <div class="font-semibold text-deep-brown text-[14px]">Sapu Tangan</div>
              <div class="text-[11px] text-muted">50 × 50 cm</div>
            </div>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-border">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 50.000</div>
            <button onclick="fillReservation('Sapu Tangan 50x50 cm — Pelajar')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-border">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 100.000</div>
            <button onclick="fillReservation('Sapu Tangan 50x50 cm — Umum')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-border">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 250.000</div>
            <button onclick="fillReservation('Sapu Tangan 50x50 cm — Turis')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
        </div>

        <!-- Row 2: Mencolet sapu tangan -->
        <div class="grid grid-cols-4 bg-cream border-t border-border hover:bg-[#FAF0DE] transition-colors group">
          <div class="px-6 py-5 flex items-center gap-3">
            <div>
              <div class="font-semibold text-deep-brown text-[14px]">Mencolet Sapu Tangan</div>
              <div class="text-[11px] text-muted">Teknik colet warna</div>
            </div>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-border">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 65.000</div>
            <button onclick="fillReservation('Mencolet Sapu Tangan — Pelajar')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-border">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 115.000</div>
            <button onclick="fillReservation('Mencolet Sapu Tangan — Umum')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-border">
            <div class="font-serif text-[18px] font-semibold text-muted italic text-[22px]">—</div>
            <div class="text-[11px] text-muted mt-1">Tidak tersedia</div>
          </div>
        </div>

        <!-- Row 3: Syal -->
        <div class="grid grid-cols-4 bg-warm-white border-t border-border hover:bg-[#FAF0DE] transition-colors group">
          <div class="px-6 py-5 flex items-center gap-3">
            <div>
              <div class="font-semibold text-deep-brown text-[14px]">Syal</div>
              <div class="text-[11px] text-muted">Batik syal premium</div>
            </div>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-border">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 175.000</div>
            <button onclick="fillReservation('Syal — Pelajar')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-border">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 250.000</div>
            <button onclick="fillReservation('Syal — Umum')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-border">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 500.000</div>
            <button onclick="fillReservation('Syal — Turis')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
        </div>

        <!-- Row 4: Kain 1 meter (tulis) - highlighted -->
        <div class="grid grid-cols-4 bg-[#FAF0DE] border-t border-gold/30 hover:bg-[#F5E8CE] transition-colors group relative">
          <div class="absolute left-0 top-0 bottom-0 w-1 bg-gold"></div>
          <div class="px-6 py-5 flex items-center gap-3 pl-8">
            <div>
              <div class="font-semibold text-deep-brown text-[14px]">Kain 1 Meter</div>
              <div class="text-[11px] text-gold font-medium uppercase tracking-wider">Batik Tulis</div>
            </div>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-gold/20">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 400.000</div>
            <button onclick="fillReservation('Kain 1 Meter Tulis — Pelajar')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-gold/20">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 600.000</div>
            <button onclick="fillReservation('Kain 1 Meter Tulis — Umum')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-5 flex flex-col items-center justify-center border-l border-gold/20">
            <div class="font-serif text-[18px] font-semibold text-deep-brown">Rp 950.000</div>
            <button onclick="fillReservation('Kain 1 Meter Tulis — Turis')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
        </div>

        <!-- Row 5: Kain 2 meter (tulis & cap) - premium -->
        <div class="grid grid-cols-4 bg-deep-brown border-t border-gold/20 hover:bg-ink transition-colors group">
          <div class="px-6 py-6 flex items-center gap-3">
            <div>
              <div class="font-semibold text-cream text-[14px]">Kain 2 Meter</div>
              <div class="text-[11px] text-gold-light uppercase tracking-wider font-medium">Tulis &amp; Cap</div>
            </div>
          </div>
          <div class="px-6 py-6 flex flex-col items-center justify-center border-l border-white/10">
            <div class="font-serif text-[20px] font-semibold text-gold-light">Rp 750.000</div>
            <button onclick="fillReservation('Kain 2 Meter Tulis & Cap — Pelajar')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-6 flex flex-col items-center justify-center border-l border-white/10">
            <div class="font-serif text-[20px] font-semibold text-gold-light">Rp 1.000.000</div>
            <button onclick="fillReservation('Kain 2 Meter Tulis & Cap — Umum')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
          <div class="px-6 py-6 flex flex-col items-center justify-center border-l border-white/10">
            <div class="font-serif text-[20px] font-semibold text-gold-light">Rp 1.500.000</div>
            <button onclick="fillReservation('Kain 2 Meter Tulis & Cap — Turis')" class="mt-2 text-[10px] tracking-[.08em] uppercase text-gold border border-gold px-3 py-1 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer bg-transparent hover:bg-gold hover:text-ink font-sans">Pilih</button>
          </div>
        </div>

        <!-- Note -->
        <div class="bg-cream border-t border-border px-6 py-3 flex items-center gap-2 text-[12px] text-muted">
          <span class="text-gold">ℹ</span> Harga sudah termasuk alat, bahan, dan pendampingan instruktur. Hover tiap baris lalu klik <strong class="text-deep-brown">Pilih</strong> untuk langsung reservasi.
        </div>
      </div>

      <!-- KARTU HARGA MOBILE -->
      <div class="md:hidden space-y-4 mb-12">

        <!-- Mobile Card 1 -->
        <div class="bg-warm-white border border-border overflow-hidden res-card">
          <div class="flex items-center gap-3 px-4 py-4 border-b border-border bg-cream">
            <div>
              <div class="font-semibold text-deep-brown text-[15px]">Sapu Tangan <span class="text-[12px] text-muted font-normal">50×50 cm</span></div>
            </div>
          </div>
          <div class="grid grid-cols-3 divide-x divide-border">
            <div class="p-4 text-center">
              <div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Pelajar</div>
              <div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 50.000</div>
              <button onclick="fillReservation('Sapu Tangan 50x50 cm — Pelajar')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button>
            </div>
            <div class="p-4 text-center">
              <div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Umum</div>
              <div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 100.000</div>
              <button onclick="fillReservation('Sapu Tangan 50x50 cm — Umum')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button>
            </div>
            <div class="p-4 text-center">
              <div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Turis</div>
              <div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 250.000</div>
              <button onclick="fillReservation('Sapu Tangan 50x50 cm — Turis')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button>
            </div>
          </div>
        </div>

        <!-- Mobile Card 2 -->
        <div class="bg-warm-white border border-border overflow-hidden res-card">
          <div class="flex items-center gap-3 px-4 py-4 border-b border-border bg-cream">
            <div>
              <div class="font-semibold text-deep-brown text-[15px]">Mencolet Sapu Tangan</div>
            </div>
          </div>
          <div class="grid grid-cols-3 divide-x divide-border">
            <div class="p-4 text-center">
              <div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Pelajar</div>
              <div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 65.000</div>
              <button onclick="fillReservation('Mencolet Sapu Tangan — Pelajar')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button>
            </div>
            <div class="p-4 text-center">
              <div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Umum</div>
              <div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 115.000</div>
              <button onclick="fillReservation('Mencolet Sapu Tangan — Umum')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button>
            </div>
            <div class="p-4 text-center bg-cream/60">
              <div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Turis</div>
              <div class="font-serif text-[22px] font-semibold text-muted">—</div>
              <div class="text-[10px] text-muted mt-1">N/A</div>
            </div>
          </div>
        </div>

        <!-- Mobile Card 3 -->
        <div class="bg-warm-white border border-border overflow-hidden res-card">
          <div class="flex items-center gap-3 px-4 py-4 border-b border-border bg-cream">
            <div><div class="font-semibold text-deep-brown text-[15px]">Syal</div></div>
          </div>
          <div class="grid grid-cols-3 divide-x divide-border">
            <div class="p-4 text-center"><div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Pelajar</div><div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 175.000</div><button onclick="fillReservation('Syal — Pelajar')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button></div>
            <div class="p-4 text-center"><div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Umum</div><div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 250.000</div><button onclick="fillReservation('Syal — Umum')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button></div>
            <div class="p-4 text-center"><div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Turis</div><div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 500.000</div><button onclick="fillReservation('Syal — Turis')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button></div>
          </div>
        </div>

        <!-- Mobile Card 4 -->
        <div class="bg-[#FAF0DE] border border-gold/40 overflow-hidden res-card">
          <div class="flex items-center justify-between gap-3 px-4 py-4 border-b border-gold/30">
            <div class="flex items-center gap-3"><span class="text-2xl"></span><div><div class="font-semibold text-deep-brown text-[15px]">Kain 1 Meter</div><div class="text-[11px] text-gold font-medium uppercase tracking-wider">Batik Tulis</div></div></div>
          </div>
          <div class="grid grid-cols-3 divide-x divide-gold/20">
            <div class="p-4 text-center"><div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Pelajar</div><div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 400.000</div><button onclick="fillReservation('Kain 1 Meter Tulis — Pelajar')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button></div>
            <div class="p-4 text-center"><div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Umum</div><div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 600.000</div><button onclick="fillReservation('Kain 1 Meter Tulis — Umum')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button></div>
            <div class="p-4 text-center"><div class="text-[10px] text-muted uppercase tracking-wider mb-1"> Turis</div><div class="font-serif text-[15px] font-semibold text-deep-brown">Rp 950.000</div><button onclick="fillReservation('Kain 1 Meter Tulis — Turis')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button></div>
          </div>
        </div>

        <!-- Mobile Card 5 -->
        <div class="bg-deep-brown border border-gold/20 overflow-hidden res-card">
          <div class="flex items-center gap-3 px-4 py-4 border-b border-white/10">
            <div><div class="font-semibold text-cream text-[15px]">Kain 2 Meter</div><div class="text-[11px] text-gold-light font-medium uppercase tracking-wider">Tulis &amp; Cap</div></div>
          </div>
          <div class="grid grid-cols-3 divide-x divide-white/10">
            <div class="p-4 text-center"><div class="text-[10px] text-cream/50 uppercase tracking-wider mb-1"> Pelajar</div><div class="font-serif text-[15px] font-semibold text-gold-light">Rp 750.000</div><button onclick="fillReservation('Kain 2 Meter Tulis & Cap — Pelajar')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button></div>
            <div class="p-4 text-center"><div class="text-[10px] text-cream/50 uppercase tracking-wider mb-1"> Umum</div><div class="font-serif text-[15px] font-semibold text-gold-light">Rp 1.000.000</div><button onclick="fillReservation('Kain 2 Meter Tulis & Cap — Umum')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button></div>
            <div class="p-4 text-center"><div class="text-[10px] text-cream/50 uppercase tracking-wider mb-1"> Turis</div><div class="font-serif text-[15px] font-semibold text-gold-light">Rp 1.500.000</div><button onclick="fillReservation('Kain 2 Meter Tulis & Cap — Turis')" class="mt-2 text-[10px] bg-gold text-ink px-2 py-1 border-none cursor-pointer uppercase tracking-wide font-sans w-full">Pilih</button></div>
          </div>
        </div>

      </div>

      <!-- LEGEND KATEGORI -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="flex items-start gap-3 bg-warm-white border border-border p-4">
          <div>
            <div class="font-semibold text-deep-brown text-[14px] mb-0.5">Pelajar</div>
            <div class="text-[12px] text-muted leading-[1.5]">Berlaku untuk pelajar & mahasiswa. Wajib menunjukkan kartu pelajar/KTM saat registrasi.</div>
          </div>
        </div>
        <div class="flex items-start gap-3 bg-warm-white border border-border p-4">
          <div>
            <div class="font-semibold text-deep-brown text-[14px] mb-0.5">Umum</div>
            <div class="text-[12px] text-muted leading-[1.5]">Berlaku untuk masyarakat umum dewasa, termasuk wisatawan domestik.</div>
          </div>
        </div>
        <div class="flex items-start gap-3 bg-warm-white border border-border p-4">
          <div>
            <div class="font-semibold text-deep-brown text-[14px] mb-0.5">Turis</div>
            <div class="text-[12px] text-muted leading-[1.5]">Berlaku untuk wisatawan mancanegara. Pemandu tersedia dalam Bahasa Inggris.</div>
          </div>
        </div>
      </div>

    </div>
  </section>

<!-- FORM RESERVASI -->
  <section class="py-20 px-4 md:px-8 bg-warm-white" id="res-form">
    <div class="max-w-[1200px] mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
        <!-- Left Info -->
        <div>
          <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-2">Formulir Reservasi</div>
          <h2 class="font-serif text-[clamp(1.8rem,3vw,2.4rem)] font-semibold text-deep-brown leading-tight mb-4">Daftarkan Dirimu <em class="text-rust italic">Sekarang</em></h2>
          <p class="text-muted text-[14px] leading-[1.8] mb-8">Isi formulir di bawah ini dan tim kami akan menghubungi Anda dalam 1×24 jam untuk konfirmasi reservasi.</p>
          <div class="space-y-5">
            <div class="flex items-start gap-4 p-4 bg-cream border border-border">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-8 h-8 text-gold">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M21.75 7.5v9a2.25 2.25 0 01-2.25 2.25h-15A2.25 2.25 0 012.25 16.5v-9m19.5 0L12 13.5 2.25 7.5m19.5 0A2.25 2.25 0 0019.5 5.25h-15A2.25 2.25 0 002.25 7.5"/>
            </svg>
              <div><div class="text-[13px] font-medium text-deep-brown mb-0.5">Email Konfirmasi</div><div class="text-[13px] text-muted">batik16semarang@gmail.com</div></div>
            </div>
            <div class="flex items-start gap-4 p-4 bg-cream border border-border">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                d="M21 15a4 4 0 01-4 4H8l-5 3V7a4 4 0 014-4h10a4 4 0 014 4v8z"/>
            </svg>
              <div><div class="text-[13px] font-medium text-deep-brown mb-0.5">WhatsApp</div><div class="text-[13px] text-muted">+62 811-289-444</div></div>
            </div>
            <div class="flex items-start gap-4 p-4 bg-cream border border-border">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-10 h-10 text-gold mb-4">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/>
          <circle cx="12" cy="11" r="2.5"/>
        </svg>
              <div><div class="text-[13px] font-medium text-deep-brown mb-0.5">Lokasi Studio</div><div class="text-[13px] text-muted">Desa Sumberejo, RT.02/RW.05, Meteseh, Kec. Tembalang, Kota Semarang, Jawa Tengah 50271</div></div>
            </div>
          </div>
        </div>
        <!-- Right Form -->
        <div class="bg-cream border border-border p-6 md:p-8">
          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label class="block text-[12px] font-medium tracking-[.06em] uppercase text-deep-brown mb-1.5">Nama Depan *</label>
              <input id="resFirst" type="text" class="w-full border border-border bg-white px-3 py-2.5 text-[14px] outline-none focus:border-gold transition-colors" placeholder="Sastia">
            </div>
            <div>
              <label class="block text-[12px] font-medium tracking-[.06em] uppercase text-deep-brown mb-1.5">Nama Belakang</label>
              <input type="text" class="w-full border border-border bg-white px-3 py-2.5 text-[14px] outline-none focus:border-gold transition-colors" placeholder="Mulan">
            </div>
          </div>
          <div class="mb-4">
            <label class="block text-[12px] font-medium tracking-[.06em] uppercase text-deep-brown mb-1.5">Email *</label>
            <input id="resEmail" type="email" class="w-full border border-border bg-white px-3 py-2.5 text-[14px] outline-none focus:border-gold transition-colors" placeholder="sastiamulan@gmail.com">
          </div>
          <div class="mb-4">
            <label class="block text-[12px] font-medium tracking-[.06em] uppercase text-deep-brown mb-1.5">No. WhatsApp *</label>
            <input type="tel" class="w-full border border-border bg-white px-3 py-2.5 text-[14px] outline-none focus:border-gold transition-colors" placeholder="+62 812-3456-7890">
          </div>
          <div class="mb-4">
            <label class="block text-[12px] font-medium tracking-[.06em] uppercase text-deep-brown mb-1.5">Pilih Kelas *</label>
            <select id="resKelas" class="w-full border border-border bg-white px-3 py-2.5 text-[14px] outline-none focus:border-gold transition-colors appearance-none cursor-pointer">
              <option value="">-- Pilih jenis pelatihan --</option>
              <optgroup label=" Sapu Tangan 50×50 cm">
                <option value="Sapu Tangan 50x50 cm — Pelajar">Sapu Tangan — Pelajar (Rp 50.000)</option>
                <option value="Sapu Tangan 50x50 cm — Umum">Sapu Tangan — Umum (Rp 100.000)</option>
                <option value="Sapu Tangan 50x50 cm — Turis">Sapu Tangan — Turis (Rp 250.000)</option>
              </optgroup>
              <optgroup label=" Mencolet Sapu Tangan">
                <option value="Mencolet Sapu Tangan — Pelajar">Mencolet Sapu Tangan — Pelajar (Rp 65.000)</option>
                <option value="Mencolet Sapu Tangan — Umum">Mencolet Sapu Tangan — Umum (Rp 115.000)</option>
              </optgroup>
              <optgroup label=" Syal">
                <option value="Syal — Pelajar">Syal — Pelajar (Rp 175.000)</option>
                <option value="Syal — Umum">Syal — Umum (Rp 250.000)</option>
                <option value="Syal — Turis">Syal — Turis (Rp 500.000)</option>
              </optgroup>
              <optgroup label=" Kain 1 Meter (Batik Tulis)">
                <option value="Kain 1 Meter Tulis — Pelajar">Kain 1 Meter Tulis — Pelajar (Rp 400.000)</option>
                <option value="Kain 1 Meter Tulis — Umum">Kain 1 Meter Tulis — Umum (Rp 600.000)</option>
                <option value="Kain 1 Meter Tulis — Turis">Kain 1 Meter Tulis — Turis (Rp 950.000)</option>
              </optgroup>
              <optgroup label=" Kain 2 Meter (Tulis &amp; Cap)">
                <option value="Kain 2 Meter Tulis &amp; Cap — Pelajar">Kain 2 Meter Tulis &amp; Cap — Pelajar (Rp 750.000)</option>
                <option value="Kain 2 Meter Tulis &amp; Cap — Umum">Kain 2 Meter Tulis &amp; Cap — Umum (Rp 1.000.000)</option>
                <option value="Kain 2 Meter Tulis &amp; Cap — Turis">Kain 2 Meter Tulis &amp; Cap — Turis (Rp 1.500.000)</option>
              </optgroup>
            </select>
          </div>
          <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
              <label class="block text-[12px] font-medium tracking-[.06em] uppercase text-deep-brown mb-1.5">Tanggal *</label>
              <input type="date" class="w-full border border-border bg-white px-3 py-2.5 text-[14px] outline-none focus:border-gold transition-colors">
            </div>
            <div>
              <label class="block text-[12px] font-medium tracking-[.06em] uppercase text-deep-brown mb-1.5">Jumlah Peserta</label>
              <input id="Jumlah Peserta" type="text" class="w-full border border-border bg-white px-3 py-2.5 text-[14px] outline-none focus:border-gold transition-colors" placeholder="10 Orang">
            </div>
          </div>
          <div class="mb-6">
            <label class="block text-[12px] font-medium tracking-[.06em] uppercase text-deep-brown mb-1.5">Catatan / Permintaan Khusus</label>
            <textarea rows="3" class="w-full border border-border bg-white px-3 py-2.5 text-[14px] outline-none focus:border-gold transition-colors resize-none" placeholder="Misalnya: alergi tertentu, motif yang ingin dipelajari, dll."></textarea>
          </div>
          <button onclick="submitReservation()" class="w-full bg-gold text-ink py-4 text-[13px] font-medium tracking-[.08em] uppercase hover:bg-gold-light transition-colors border-none cursor-pointer">
            Kirim Permintaan Reservasi →
          </button>
          <p class="text-center text-[11px] text-muted mt-3">Tim kami akan menghubungi Anda dalam 1×24 jam</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Galeri / Kesan -->
  <section class="py-20 px-4 md:px-8 bg-deep-brown">
    <div class="max-w-[1200px] mx-auto">
      <div class="text-center mb-12">
        <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1.5">Kesan Peserta</div>
        <h2 class="font-serif text-[clamp(1.8rem,3vw,2.6rem)] font-semibold text-cream leading-tight">Apa Kata <em class="text-gold-light italic">Mereka?</em></h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white/6 border border-white/10 p-6">
          <div class="text-gold text-[14px] tracking-[2px] mb-3">★★★★★</div>
          <div class="font-serif text-[14px] italic leading-[1.6] text-cream mb-4">"Pengalaman yang luar biasa! Belajar mencanting ternyata sangat menenangkan. Instrukturnya sabar dan detail."</div>
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full bg-rust flex items-center justify-center text-white text-[14px] font-medium">RA</div>
            <div><div class="text-[13px] font-medium text-cream">Rina Andriani</div><div class="text-[11px] text-cream/50">Jakarta · Workshop Intensif</div></div>
          </div>
        </div>
        <div class="bg-white/6 border border-white/10 p-6">
          <div class="text-gold text-[14px] tracking-[2px] mb-3">★★★★★</div>
          <div class="font-serif text-[14px] italic leading-[1.6] text-cream mb-4">"Bawa tim kantor untuk team building. Semua senang, hasilnya bagus, dan kami pulang bawa batik buatan sendiri!"</div>
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full bg-sage flex items-center justify-center text-white text-[14px] font-medium">FH</div>
            <div><div class="text-[13px] font-medium text-cream">Farhan Hidayat</div><div class="text-[11px] text-cream/50">Surabaya · Kelas Privat</div></div>
          </div>
        </div>
        <div class="bg-white/6 border border-white/10 p-6">
          <div class="text-gold text-[14px] tracking-[2px] mb-3">★★★★★</div>
          <div class="font-serif text-[14px] italic leading-[1.6] text-cream mb-4">"Anak saya (9 tahun) sangat suka! Kelas sangat ramah anak dan aman. Pasti akan balik lagi."</div>
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-full bg-mid-brown flex items-center justify-center text-white text-[14px] font-medium">NW</div>
            <div><div class="text-[13px] font-medium text-cream">Novi Widyasari</div><div class="text-[11px] text-cream/50">Yogyakarta · Kelas Reguler</div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>
@endsection