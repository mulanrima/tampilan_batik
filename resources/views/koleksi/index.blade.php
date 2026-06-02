@extends('layout')
@section('content')

<!-- ═══════════════════════════════════════════
     PAGE: KOLEKSI
═══════════════════════════════════════════ -->
<div class="page active" id="page-koleksi">

  <!-- HERO -->
  <section class="relative bg-deep-brown py-14 px-4 md:px-8 overflow-hidden">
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
    <div class="absolute inset-0" style="background:radial-gradient(ellipse at 65% 50%,rgba(196,150,58,.10) 0%,transparent 58%);z-index:1;"></div>
    <div class="relative max-w-[1200px] mx-auto" style="position:relative;z-index:2;">
      <div class="text-[11px] tracking-[.2em] uppercase text-gold-light border border-gold/40 inline-block px-4 py-1.5 mb-5">✦ Sanggar Batik Semarang 16</div>
      <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
        <div>
          <h1 class="font-serif text-[clamp(2rem,4vw,3rem)] font-semibold text-cream leading-tight">
            Koleksi <em class="text-gold-light italic">Batik Semarang 16</em>
          </h1>
          <p class="text-cream/65 text-[14px] mt-2 max-w-[480px] leading-[1.8]">Dari batik tulis tangan hingga cap presisi — setiap lembar menceritakan warisan budaya Semarang yang kaya makna.</p>
        </div>
        <div class="flex gap-8 text-center shrink-0">
          <div><div id="koleksiHeroCount" class="font-serif text-gold text-2xl font-semibold">18</div><div class="text-cream/45 text-[10px] tracking-[.12em] uppercase mt-0.5">Produk</div></div>
          <div><div class="font-serif text-gold text-2xl font-semibold">219</div><div class="text-cream/45 text-[10px] tracking-[.12em] uppercase mt-0.5">Motif</div></div>
          <div><div class="font-serif text-gold text-2xl font-semibold">30+</div><div class="text-cream/45 text-[10px] tracking-[.12em] uppercase mt-0.5">Pengrajin</div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- STICKY FILTER + SORT BAR -->
  <div class="bg-warm-white border-b border-border sticky top-[68px] z-40 shadow-sm">
    <div class="max-w-[1200px] mx-auto px-4 md:px-8">
      <!-- Row 1: tipe + sort + view -->
      <div class="py-3 flex flex-col md:flex-row gap-3 md:items-center justify-between">
        <div class="flex gap-2 flex-wrap items-center">
          <span class="text-[11px] tracking-[.1em] uppercase text-muted mr-1 shrink-0">Tipe:</span>
          <button class="kf-btn active" onclick="kFilter('all',this)">Semua</button>
          <button class="kf-btn" onclick="kFilter('tulis',this)">Tulis</button>
          <button class="kf-btn" onclick="kFilter('cap',this)">Cap</button>
          <button class="kf-btn" onclick="kFilter('print',this)">Print</button>
          <button class="kf-btn" style="border-color:#C4963A;color:#8B5E1A;" onclick="kFilter('semarang',this)">✦ Khas Semarang</button>
        </div>
        <div class="flex gap-3 items-center">
          <span class="text-[11px] tracking-[.1em] uppercase text-muted shrink-0">Urutkan:</span>
          <select id="kSort" onchange="kRender()" class="text-[12px] border border-border bg-cream text-deep-brown px-3 py-2 outline-none cursor-pointer font-sans focus:border-gold transition-colors">
            <option value="default">Terpopuler</option>
            <option value="price-asc">Harga Terendah</option>
            <option value="price-desc">Harga Tertinggi</option>
            <option value="name-asc">Nama A–Z</option>
            <option value="newest">Terbaru</option>
          </select>
          <div class="flex border border-border overflow-hidden">
            <button id="kBtnGrid" onclick="kView('grid')" title="Grid" class="w-9 h-9 flex items-center justify-center bg-deep-brown text-gold-light border-none cursor-pointer text-[15px]">⊞</button>
            <button id="kBtnList" onclick="kView('list')" title="List" class="w-9 h-9 flex items-center justify-center bg-transparent text-mid-brown border-none cursor-pointer hover:bg-cream text-[15px] transition-colors">☰</button>
          </div>
        </div>
      </div>
      <!-- Row 2: harga range -->
      <div class="pb-3 flex flex-wrap gap-2 items-center border-t border-border pt-2.5">
        <span class="text-[11px] tracking-[.1em] uppercase text-muted">Harga:</span>
        <button class="kp-btn active" onclick="kPrice(0,99999999,this)">Semua</button>
        <button class="kp-btn" onclick="kPrice(0,500000,this)">&lt; Rp 500k</button>
        <button class="kp-btn" onclick="kPrice(500000,1000000,this)">Rp 500k – 1jt</button>
        <button class="kp-btn" onclick="kPrice(1000000,2000000,this)">Rp 1jt – 2jt</button>
        <button class="kp-btn" onclick="kPrice(2000000,99999999,this)">&gt; Rp 2jt</button>
      </div>
    </div>
  </div>

  <!-- RESULT INFO BAR -->
  <div class="bg-cream border-b border-border">
    <div class="max-w-[1200px] mx-auto px-4 md:px-8 py-2.5 flex items-center justify-between gap-4 flex-wrap">
      <div id="kResultText" class="text-[13px] text-muted">Menampilkan 18 produk</div>
      <div id="kTags" class="flex gap-2 flex-wrap"></div>
    </div>
  </div>

  <!-- PRODUCT GRID -->
  <section class="py-10 px-4 md:px-8 bg-cream min-h-[60vh]">
    <div class="max-w-[1200px] mx-auto">
      <div id="koleksiGrid" class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-5"></div>
      <!-- Empty state -->
      <div id="kEmpty" class="hidden py-24 text-center">
        <div class="text-5xl mb-4 opacity-30">🎨</div>
        <div class="font-serif text-[1.3rem] text-deep-brown mb-2">Produk tidak ditemukan</div>
        <p class="text-muted text-[14px] mb-6">Coba ubah filter atau rentang harga.</p>
        <button onclick="kReset()" class="bg-gold text-ink px-6 py-3 text-[12px] font-medium tracking-[.08em] uppercase border-none cursor-pointer hover:bg-gold-light transition-colors">Reset Filter</button>
      </div>
    </div>
  </section>

@endsection