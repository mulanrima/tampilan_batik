@extends('layout')
@section('content')
<!-- ═══════════════════════════════════════════
     PAGE: TENTANG
═══════════════════════════════════════════ -->
<div class="page active" id="page-tentang">

  <!-- HERO -->
  <section class="relative bg-deep-brown overflow-hidden">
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
    <div class="absolute inset-0" style="background:radial-gradient(ellipse at 30% 60%,rgba(196,150,58,.12) 0%,transparent 58%);z-index:1;"></div>
    <div class="relative max-w-[1200px] mx-auto px-4 md:px-8 py-20 md:py-28 grid md:grid-cols-2 gap-12 items-center" style="position:relative;z-index:2;">
      <!-- Left text -->
      <div>
        <div class="inline-block text-[11px] tracking-[.2em] uppercase text-gold-light border border-gold/40 px-4 py-1.5 mb-6">✦ Tentang Kami</div>
        <h1 class="font-serif text-[clamp(2.2rem,4.5vw,3.4rem)] font-semibold text-cream leading-[1.15] mb-5">
          Sanggar Batik<br><em class="text-gold-light italic">Semarang 16</em>
        </h1>
        <p class="text-cream/70 text-[15px] leading-[1.9] max-w-[460px]">
          Lebih dari sekadar toko batik — kami adalah ruang budaya, tempat belajar, dan penjaga warisan motif-motif khas Semarang yang penuh makna sejarah.
        </p>
        <div class="flex gap-8 mt-10">
          <div class="border-l-2 border-gold pl-4">
            <div class="font-serif text-gold text-[2rem] font-semibold leading-none">15+</div>
            <div class="text-cream/50 text-[11px] tracking-[.12em] uppercase mt-1">Tahun Berdiri</div>
          </div>
          <div class="border-l-2 border-gold pl-4">
            <div class="font-serif text-gold text-[2rem] font-semibold leading-none">219</div>
            <div class="text-cream/50 text-[11px] tracking-[.12em] uppercase mt-1">Motif Batik</div>
          </div>
          <div class="border-l-2 border-gold pl-4">
            <div class="font-serif text-gold text-[2rem] font-semibold leading-none">30+</div>
            <div class="text-cream/50 text-[11px] tracking-[.12em] uppercase mt-1">Pengrajin Mitra</div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- STRIP DEKORATIF -->
  <div class="bg-gold py-3 overflow-hidden">
    <div class="marquee-track">
      <span class="shrink-0 text-ink text-[11px] tracking-[.18em] uppercase font-medium flex items-center gap-4"><span class="w-1 h-1 bg-ink/40 rounded-full"></span>Batik Tulis Tangan</span>
      <span class="shrink-0 text-ink text-[11px] tracking-[.18em] uppercase font-medium flex items-center gap-4"><span class="w-1 h-1 bg-ink/40 rounded-full"></span>Warisan Budaya Semarang</span>
      <span class="shrink-0 text-ink text-[11px] tracking-[.18em] uppercase font-medium flex items-center gap-4"><span class="w-1 h-1 bg-ink/40 rounded-full"></span>219 Motif Asli</span>
      <span class="shrink-0 text-ink text-[11px] tracking-[.18em] uppercase font-medium flex items-center gap-4"><span class="w-1 h-1 bg-ink/40 rounded-full"></span>Pengrajin Berpengalaman</span>
      <span class="shrink-0 text-ink text-[11px] tracking-[.18em] uppercase font-medium flex items-center gap-4"><span class="w-1 h-1 bg-ink/40 rounded-full"></span>Kelas Privat &amp; Grup</span>
      <span class="shrink-0 text-ink text-[11px] tracking-[.18em] uppercase font-medium flex items-center gap-4"><span class="w-1 h-1 bg-ink/40 rounded-full"></span>Batik Tulis Tangan</span>
      <span class="shrink-0 text-ink text-[11px] tracking-[.18em] uppercase font-medium flex items-center gap-4"><span class="w-1 h-1 bg-ink/40 rounded-full"></span>Warisan Budaya Semarang</span>
      <span class="shrink-0 text-ink text-[11px] tracking-[.18em] uppercase font-medium flex items-center gap-4"><span class="w-1 h-1 bg-ink/40 rounded-full"></span>219 Motif Asli</span>
    </div>
  </div>

  <!-- ASAL-USUL / SEJARAH -->
  <section class="py-20 px-4 md:px-8 bg-warm-white">
    <div class="max-w-[1200px] mx-auto">
      <div class="grid md:grid-cols-2 gap-16 items-start">
        <!-- Left: narasi -->
        <div>
          <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-2">Asal-Usul Kami</div>
          <h2 class="font-serif text-[clamp(1.7rem,3vw,2.4rem)] font-semibold text-deep-brown leading-tight mb-6">Dari Sebuah Perjalanan <em class="text-rust italic">Membatik di Kota Semarang</em></h2>
          <div class="space-y-4 text-[14px] text-mid-brown leading-[1.9]">
            <p>PT Batik Semarang 16 bermula dari sebuah sanggar batik sederhana yang didirikan oleh <strong class="text-deep-brown">Umi S Adi Susilo</strong> pada 25 Januari 2005. Berawal dari kecintaan terhadap seni batik, pendiri terinspirasi saat mengikuti pelatihan di Semarang Study Center yang memperkenalkan beragam corak batik Nusantara. Dari pengalaman tersebut, tumbuh keinginan untuk melestarikan sekaligus mengembangkan batik khas Semarang.</p>
            <p>Perjalanan ini tidak instan. Umi memulai dengan belajar membatik secara mandiri hingga akhirnya membuka pelatihan untuk masyarakat umum. Tujuannya sederhana namun kuat: agar masyarakat Semarang tidak perlu jauh-jauh belajar batik ke luar kota.</p>
            <p>Dari sebuah rumah di Semarang, kegiatan membatik mulai berkembang. Pelatihan terus dilakukan, terutama kepada pelajar sebagai bagian dari upaya pelestarian budaya sejak dini. Seiring waktu, sanggar ini juga aktif menjalin kerja sama dengan berbagai pihak seperti sekolah, komunitas, hingga instansi pemerintah.</p>
            <p>Memasuki tahun kedua, Batik Semarang 16 mulai memproduksi batik untuk pasar dan aktif menggelar pameran, yang mendapat antusiasme tinggi dari masyarakat. Kini, Batik Semarang 16 telah berkembang menjadi perusahaan berbadan hukum yang terus berkomitmen melestarikan batik sebagai produk, sekaligus sarana edukasi dan pemberdayaan masyarakat.</p>
          </div>
          <a href="{{ route('pelatihan.index') }}" class="mt-8 inline-block bg-gold text-ink px-7 py-[13px] text-[12px] font-medium tracking-[.08em] uppercase hover:bg-gold-light transition-colors border-none cursor-pointer">Ikut Pelatihan Kami →</a>
        </div>
        <!-- Right: timeline -->
        <div class="relative pl-6 border-l-2 border-border space-y-8">
          <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-4 -ml-6 pl-6">Perjalanan Kami</div>
          <!-- milestones -->
          <div class="relative">
            <div class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-gold border-2 border-warm-white"></div>
            <div class="text-[11px] tracking-[.12em] uppercase text-gold mb-1">2005</div>
            <div class="font-serif text-[16px] font-semibold text-deep-brown mb-1">Awal Berdiri Sanggar Batik</div>
            <p class="text-[13px] text-muted leading-[1.7]">Didirikan oleh Umi S Adi Susilo sebagai sanggar batik di Semarang dengan fokus awal pada pelatihan membatik untuk masyarakat.</p>
          </div>
          <div class="relative">
            <div class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-gold border-2 border-warm-white"></div>
            <div class="text-[11px] tracking-[.12em] uppercase text-gold mb-1">2006</div>
            <div class="font-serif text-[16px] font-semibold text-deep-brown mb-1">Mulai Produksi dan Pameran</div>
            <p class="text-[13px] text-muted leading-[1.7]">Produksi batik mulai dilakukan karena meningkatnya permintaan pasar. Pameran batik pertama digelar di berbagai hotel di Semarang.</p>
          </div>
          <div class="relative">
            <div class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-gold border-2 border-warm-white"></div>
            <div class="text-[11px] tracking-[.12em] uppercase text-gold mb-1">2005-2010</div>
            <div class="font-serif text-[16px] font-semibold text-deep-brown mb-1">Pengembangan Pelatihan dan Edukasi</div>
            <p class="text-[13px] text-muted leading-[1.7]">Pelatihan membatik diperluas ke sekolah-sekolah dan komunitas, termasuk kerja sama dengan berbagai lembaga dan instansi.</p>
          </div>
          <div class="relative">
            <div class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-gold border-2 border-warm-white"></div>
            <div class="text-[11px] tracking-[.12em] uppercase text-gold mb-1">2011</div>
            <div class="font-serif text-[16px] font-semibold text-deep-brown mb-1">Relokasi Sanggar</div>
            <p class="text-[13px] text-muted leading-[1.7]">Sanggar pindah ke lokasi baru di daerah Tembalang, Semarang, untuk mendukung kegiatan produksi dan pelatihan yang lebih optimal.</p>
          </div>
          <div class="relative">
            <div class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-deep-brown border-2 border-warm-white ring-2 ring-gold"></div>
            <div class="text-[11px] tracking-[.12em] uppercase text-gold mb-1">2018 — Sekarang</div>
            <div class="font-serif text-[16px] font-semibold text-deep-brown mb-1">Transformasi Menjadi PT & Perkembangan Hingga Kini</div>
            <p class="text-[13px] text-muted leading-[1.7]">Sejak 2018 hingga kini, Batik Semarang 16 telah berkembang menjadi perusahaan berbadan hukum yang terus berkomitmen dalam melestarikan batik melalui inovasi produk, pelatihan, serta pemberdayaan masyarakat.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- VISI MISI -->
  <section class="py-20 px-4 md:px-8 bg-cream">
    <div class="max-w-[1200px] mx-auto">
      <div class="text-center mb-14">
        <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1.5">Landasan Kami</div>
        <h2 class="font-serif text-[clamp(1.7rem,3vw,2.4rem)] font-semibold text-deep-brown leading-tight">Visi dan <em class="text-rust italic">Misi</em></h2>
      </div>
      <div class="grid md:grid-cols-2 gap-6">
        <!-- Visi -->
        <div class="bg-deep-brown p-8 md:p-10 relative overflow-hidden">
          <div class="absolute top-0 right-0 w-40 h-40 rounded-full opacity-10" style="background:radial-gradient(circle,#C4963A,transparent);transform:translate(30%,-30%);"></div>
          <div class="relative">
            <div class="font-serif text-gold text-[3rem] leading-none mb-4 italic">V</div>
            <div class="text-[11px] tracking-[.2em] uppercase text-gold-light mb-3">Visi Kami</div>
            <h3 class="font-serif text-[1.3rem] font-semibold text-cream mb-4 leading-snug">Menjadi pusat pelestarian dan pengembangan batik Semarang yang diakui dunia</h3>
            <p class="text-cream/60 text-[13px] leading-[1.8]">Berperan aktif dalam meningkatkan kepedulian masyarakat untuk melestarikan batik sebagai warisan budaya bangsa Indonesia serta berpartisipasi dalam program pengentasan kemiskinan melalui pemberian keterampilan kepada masyarakat.</p>
          </div>
        </div>
        <!-- Misi -->
        <div class="bg-warm-white border border-border p-8 md:p-10 space-y-5">
          <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1">Misi Kami</div>
          <div class="space-y-4">
            <div class="flex gap-4 items-start">
              <span class="font-serif text-gold text-[1.4rem] leading-none mt-0.5 shrink-0">01</span>
              <p class="text-[13px] text-mid-brown leading-[1.8]"><strong class="text-deep-brown">Pelatihan Keterampilan</strong> Memberikan pelatihan dan keterampilan membatik tulis dan cap kepada masyarakat sekitar.</p>
            </div>
            <div class="w-full h-px bg-border"></div>
            <div class="flex gap-4 items-start">
              <span class="font-serif text-gold text-[1.4rem] leading-none mt-0.5 shrink-0">02</span>
              <p class="text-[13px] text-mid-brown leading-[1.8]"><strong class="text-deep-brown">Sosialisasi ke Pelajar</strong> Menyosialisasikan program membatik kepada pelajar agar pelestarian budaya dapat dimulai sejak dini.</p>
            </div>
            <div class="w-full h-px bg-border"></div>
            <div class="flex gap-4 items-start">
              <span class="font-serif text-gold text-[1.4rem] leading-none mt-0.5 shrink-0">03</span>
              <p class="text-[13px] text-mid-brown leading-[1.8]"><strong class="text-deep-brown">Pelatihan Desain</strong> masyarakat luas — dari pelajar hingga wisatawan — tentang nilai budaya dan teknik membatik yang sesungguhnya.</p>
            </div>
            <div class="w-full h-px bg-border"></div>
            <div class="flex gap-4 items-start">
              <span class="font-serif text-gold text-[1.4rem] leading-none mt-0.5 shrink-0">04</span>
              <p class="text-[13px] text-mid-brown leading-[1.8]"><strong class="text-deep-brown">Pelatihan Pewarnaan &amp; Sosialisasi</strong> Memberikan pelatihan teknik pewarnaan batik serta menyosialisasikan batik khas Semarang kepada masyarakat sekitar.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- TIM / ORANG BATIK -->
<section class="py-20 px-4 md:px-8 bg-warm-white">
  <div class="max-w-[1200px] mx-auto">

    <!-- Header -->
    <div class="text-center mb-12">
      <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1.5">
        Di Balik Karya
      </div>
      <h2 class="font-serif text-[clamp(1.7rem,3vw,2.4rem)] font-semibold text-deep-brown leading-tight">
        Orang-Orang di Balik <em class="text-rust italic">Batik Semarang 16</em>
      </h2>
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

      <!-- CARD 1 -->
      <div class="bg-cream border border-border overflow-hidden group rounded-lg shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
        
        <!-- IMAGE AREA -->
        <div class="h-[220px] relative overflow-hidden"
             style="background:linear-gradient(135deg,#5A3A1A,#AA7A3A);">

          <!-- FOTO -->
          <img src="img/foto pendiri (1).jpg" alt="Retno"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">

          <!-- OVERLAY -->
          <div class="absolute inset-0 bg-black/30 group-hover:bg-black/40 transition"></div>

          <!-- GRADIENT BAWAH -->
          <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>

        <!-- TEXT -->
        <div class="p-5">
          <div class="text-[10px] tracking-[.15em] uppercase text-gold mb-1">
            Pendiri & Direktur
          </div>
          <div class="font-serif text-[18px] font-semibold text-deep-brown mb-1">
            Retno Sekarjati
          </div>
          <p class="text-[13px] text-muted leading-[1.7]">
            Maestro batik tulis dengan pengalaman 30 tahun...
          </p>
        </div>
      </div>


      <!-- CARD 2 -->
            <div class="bg-cream border border-border overflow-hidden group rounded-lg shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
        
        <!-- IMAGE AREA -->
        <div class="h-[220px] relative overflow-hidden"
             style="background:linear-gradient(135deg,#5A3A1A,#AA7A3A);">

          <!-- FOTO -->
          <img src="img/foto pendiri (2).jpg" alt="Dwi"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">

          <!-- OVERLAY -->
          <div class="absolute inset-0 bg-black/30 group-hover:bg-black/40 transition"></div>

          <!-- GRADIENT BAWAH -->
          <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>

        <div class="p-5">
          <div class="text-[10px] tracking-[.15em] uppercase text-gold mb-1">
            Master Pengrajin
          </div>
          <div class="font-serif text-[18px] font-semibold text-deep-brown mb-1">
            Bapak Dwi Hartono
          </div>
          <p class="text-[13px] text-muted leading-[1.7]">
            Pengrajin batik cap dan tulis generasi ketiga...
          </p>
        </div>
      </div>


      <!-- CARD 3 -->
            <div class="bg-cream border border-border overflow-hidden group rounded-lg shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
        
        <!-- IMAGE AREA -->
        <div class="h-[220px] relative overflow-hidden"
             style="background:linear-gradient(135deg,#5A3A1A,#AA7A3A);">

          <!-- FOTO -->
          <img src="img/foto pendiri (3).jpg" alt="Retno"
               class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">

          <!-- OVERLAY -->
          <div class="absolute inset-0 bg-black/30 group-hover:bg-black/40 transition"></div>

          <!-- GRADIENT BAWAH -->
          <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>

        <div class="p-5">
          <div class="text-[10px] tracking-[.15em] uppercase text-gold mb-1">
            Kepala Kurikulum
          </div>
          <div class="font-serif text-[18px] font-semibold text-deep-brown mb-1">
            Sari Wulandari, M.Sn.
          </div>
          <p class="text-[13px] text-muted leading-[1.7]">
            Lulusan S2 Seni Kriya ISI Yogyakarta...
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- NILAI-NILAI -->
  <section class="py-20 px-4 md:px-8 bg-deep-brown relative overflow-hidden">
    <div class="absolute inset-0 hero-pattern opacity-50"></div>
    <div class="absolute inset-0" style="background:radial-gradient(ellipse at 80% 30%,rgba(196,150,58,.12) 0%,transparent 55%);"></div>
    <div class="relative max-w-[1200px] mx-auto">
      <div class="text-center mb-12">
        <div class="text-[11px] tracking-[.2em] uppercase text-gold-light mb-1.5">Prinsip Kami</div>
        <h2 class="font-serif text-[clamp(1.7rem,3vw,2.4rem)] font-semibold text-cream leading-tight">Nilai-Nilai yang <em class="text-gold-light italic">Kami Pegang</em></h2>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="border border-white/10 bg-white/5 p-6 text-center hover:bg-white/8 transition-colors">
          <div class="text-3xl mb-3"></div>
          <div class="font-serif text-[15px] font-semibold text-cream mb-2">Autentisitas</div>
          <div class="text-[12px] text-cream/50 leading-[1.7]">Setiap produk dibuat dengan teknik tradisional yang tidak kami kompromikan demi kecepatan produksi.</div>
        </div>
        <div class="border border-white/10 bg-white/5 p-6 text-center hover:bg-white/8 transition-colors">
          <div class="text-3xl mb-3"></div>
          <div class="font-serif text-[15px] font-semibold text-cream mb-2">Keberlanjutan</div>
          <div class="text-[12px] text-cream/50 leading-[1.7]">Kami menggunakan bahan pewarna alami dan praktik produksi yang ramah lingkungan serta berkelanjutan.</div>
        </div>
        <div class="border border-white/10 bg-white/5 p-6 text-center hover:bg-white/8 transition-colors">
          <div class="text-3xl mb-3"></div>
          <div class="font-serif text-[15px] font-semibold text-cream mb-2">Keadilan</div>
          <div class="text-[12px] text-cream/50 leading-[1.7]">Pengrajin mitra kami menerima upah yang layak dan diperlakukan sebagai mitra sejati, bukan sekadar pekerja.</div>
        </div>
        <div class="border border-white/10 bg-white/5 p-6 text-center hover:bg-white/8 transition-colors">
          <div class="text-3xl mb-3"></div>
          <div class="font-serif text-[15px] font-semibold text-cream mb-2">Edukasi</div>
          <div class="text-[12px] text-cream/50 leading-[1.7]">Berbagi ilmu adalah inti dari keberadaan kami — dari workshop harian hingga program sekolah dan komunitas.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- LOKASI & KONTAK -->
<section class="py-20 px-4 md:px-8 bg-cream">
  <div class="max-w-[1200px] mx-auto">
    <div class="text-center mb-12">
      <div class="text-[11px] tracking-[.2em] uppercase text-gold mb-1.5">Temukan Kami</div>
      <h2 class="font-serif text-[clamp(1.7rem,3vw,2.4rem)] font-semibold text-deep-brown leading-tight">
        Lokasi & <em class="text-rust italic">Kontak</em>
      </h2>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

      <!-- Alamat -->
      <div class="bg-warm-white border border-border p-7">
        <!-- MAP ICON -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-10 h-10 text-gold mb-4">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/>
          <circle cx="12" cy="11" r="2.5"/>
        </svg>

        <div class="font-serif text-[16px] font-semibold text-deep-brown mb-2">Alamat Sanggar</div>
        <p class="text-[13px] text-muted leading-[1.8]">
          Jl. Batik Semarang No. 16<br>
          Kelurahan Kauman, Kec. Semarang Tengah<br>
          Kota Semarang, Jawa Tengah 50241
</p>
<div class="mt-4 flex items-start gap-2 text-[12px] text-muted leading-relaxed">
  <svg xmlns="http://www.w3.org/2000/svg" 
       fill="none" viewBox="0 0 24 24" stroke="currentColor" 
       class="w-4 h-4 text-gold mt-[2px]">
    <circle cx="12" cy="12" r="9" stroke-width="1.5"/>
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
          d="M12 7v5l3 2"/>
  </svg>
  <span class="font-medium text-deep-brown">Jam Buka:</span>
    Selasa – Minggu, 09.00 – 17.00 WIB
</div>
</div>

      <!-- Kontak -->
      <div class="bg-warm-white border border-border p-7">
        <!-- PHONE ICON -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-10 h-10 text-gold mb-4">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M2.25 6.75c0 7.18 5.82 13 13 13h1.5a2.25 2.25 0 002.25-2.25v-1.37a1.5 1.5 0 00-1.11-1.45l-2.72-.68a1.5 1.5 0 00-1.58.63l-.7 1.05a12.03 12.03 0 01-5.7-5.7l1.05-.7a1.5 1.5 0 00.63-1.58l-.68-2.72a1.5 1.5 0 00-1.45-1.11H4.5A2.25 2.25 0 002.25 6.75z"/>
        </svg>

        <div class="font-serif text-[16px] font-semibold text-deep-brown mb-2">Hubungi Kami</div>

        <div class="space-y-3 text-[13px] text-muted">

          <!-- Telp -->
          <div class="flex items-center gap-3">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 text-gold">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M15.75 2.25a9 9 0 016 6m-6-3a6 6 0 014.5 4.5M2.25 6.75c0 7.18 5.82 13 13 13h1.5a2.25 2.25 0 002.25-2.25v-1.37a1.5 1.5 0 00-1.11-1.45l-2.72-.68a1.5 1.5 0 00-1.58.63l-.7 1.05a12.03 12.03 0 01-5.7-5.7l1.05-.7a1.5 1.5 0 00.63-1.58l-.68-2.72a1.5 1.5 0 00-1.45-1.11H4.5A2.25 2.25 0 002.25 6.75z"/>
          </svg>
            <span>+62 24 3551 6789</span>
          </div>

          <!-- Email -->
          <div class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 text-gold">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M21.75 7.5v9a2.25 2.25 0 01-2.25 2.25h-15A2.25 2.25 0 012.25 16.5v-9m19.5 0L12 13.5 2.25 7.5m19.5 0A2.25 2.25 0 0019.5 5.25h-15A2.25 2.25 0 002.25 7.5"/>
            </svg>
            <span>halo@batiksemarang16.id</span>
          </div>

          <!-- Instagram -->
          <div class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <rect width="18" height="18" x="3" y="3" rx="4" stroke-width="1.5"/>
              <circle cx="12" cy="12" r="3.5" stroke-width="1.5"/>
              <circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>
            </svg>
            <span>@batiksemarang16 (IG & TikTok)</span>
          </div>

          <!-- WhatsApp -->
          <div class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                d="M21 15a4 4 0 01-4 4H8l-5 3V7a4 4 0 014-4h10a4 4 0 014 4v8z"/>
            </svg>
            <span>WhatsApp CS: +62 811-2456-789</span>
          </div>

        </div>
      </div>

      <!-- Penghargaan -->
      <div class="bg-warm-white border border-border p-7">
        <!-- AWARD ICON (FIXED) -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-10 h-10 text-gold mb-4">
          <circle cx="12" cy="8" r="6" stroke-width="1.5"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M8.21 13.89l-1.42 5.11L12 16.8l5.21 2.2-1.42-5.11"/>
        </svg>

        <div class="font-serif text-[16px] font-semibold text-deep-brown mb-2">
          Penghargaan & Sertifikasi
        </div>

        <div class="space-y-2.5 text-[13px] text-muted">
          <div class="flex items-start gap-2"><span class="text-gold mt-0.5">✦</span><span>Penghargaan Budaya Jawa Tengah 2018</span></div>
          <div class="flex items-start gap-2"><span class="text-gold mt-0.5">✦</span><span>SNI Batik Tulis Tangan — Kemenperin RI</span></div>
          <div class="flex items-start gap-2"><span class="text-gold mt-0.5">✦</span><span>UMKM Unggulan Kota Semarang 2022–2024</span></div>
          <div class="flex items-start gap-2"><span class="text-gold mt-0.5">✦</span><span>Rating 4.9★ dari 2.400+ ulasan verified</span></div>
        </div>
      </div>

    </div>
  </div>
</section>
      <!-- CTA -->
      <div class="mt-10 bg-deep-brown p-8 md:p-10 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <h3 class="font-serif text-[1.4rem] font-semibold text-cream mb-1">Ingin Berkunjung ke Sanggar?</h3>
          <p class="text-cream/60 text-[13px]">Kami menyambut kunjungan individu, rombongan sekolah, wisatawan, dan mitra bisnis setiap saat.</p>
        </div>
        <div class="flex gap-3 shrink-0 flex-wrap">
          <a href="{{ route('pelatihan.index') }}" class="bg-gold text-ink px-7 py-[13px] text-[12px] font-medium tracking-[.08em] uppercase hover:bg-gold-light transition-colors border-none cursor-pointer">Reservasi Kunjungan</a>
          <a href="{{ route('koleksi.index') }}" class="bg-transparent text-white border border-white/35 px-7 py-[13px] text-[12px] font-medium tracking-[.08em] uppercase hover:border-white transition-all cursor-pointer">Lihat Koleksi →</a>
        </div>
      </div>
    </div>
  </section>

  
</div>
@endsection