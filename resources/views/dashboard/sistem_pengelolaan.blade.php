<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sistem Pengelolaan | CP AMBA PARCEL</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { theme: { extend: {
  colors: { ink:'#12263A', teal:'#0E7C7B', amber:'#F2A900', mist:'#EEF2F4' },
  fontFamily: { sans:['"Plus Jakarta Sans"','system-ui','-apple-system','Segoe UI','Roboto','sans-serif'] }
}}}
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<style>
  .step-btn[aria-selected="true"]{background:#12263A;color:#fff;border-color:#12263A}
  .step-btn[aria-selected="true"] .step-num{background:#F2A900;color:#12263A}
  .step-btn.selesai .step-num{background:#0E7C7B;color:#fff}
  .periode-btn[aria-pressed="true"]{background:#12263A;color:#fff}
  .raci-badge{display:inline-flex;min-width:2.75rem;justify-content:center;padding:.2rem .5rem;border-radius:.375rem;font-weight:700;font-size:.75rem;background:#e2e8f0;color:#334155}
  .raci-badge[data-kode="R/A"]{background:#12263A;color:#fff}
  .raci-badge[data-kode="R"]{background:#0E7C7B;color:#fff}
  .raci-badge[data-kode="A"]{background:#F2A900;color:#12263A}
  .raci-badge[data-kode="C"]{background:#cfe9e8;color:#0b5655}
  .bar{transition:height .5s ease}
  @media (prefers-reduced-motion: reduce){.bar,#detailBar{transition:none}}
</style>
</head>
<body class="bg-mist text-slate-700 font-sans antialiased">

  <x-navbar></x-navbar>

<header class="bg-ink text-white">
  <div class="mt-20 max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
      <p class="text-sm text-slate-300">CP AMBA PARCEL</p>
      <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Sistem Pengelolaan Armada Mobil</h1>
    </div>
    <div class="flex flex-wrap items-center gap-2 text-sm">
      <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>Operasional normal</span>
      <span class="rounded-full bg-white/10 px-3 py-1.5" id="periodeInfo"></span>
    </div>
  </div>
</header>

<main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-10">

  <!-- Alur 5 tahap -->
  <section aria-labelledby="h-alur">
    <h2 id="h-alur" class="text-xl sm:text-2xl font-bold text-ink">Alur lima tahap pengelolaan</h2>
    <p class="mt-1 text-slate-600 max-w-2xl">Pilih tahap untuk melihat dokumen yang dihasilkan, penanggung jawab, dan batas waktunya.</p>

    <div id="stepTabs" role="tablist" aria-label="Tahapan pengelolaan" class="mt-5 grid grid-cols-1 sm:grid-cols-5 gap-2"></div>

    <div class="mt-3 rounded-2xl bg-white p-5 sm:p-7 shadow-sm border border-slate-200" role="tabpanel" aria-live="polite">
      <div class="flex flex-wrap items-baseline justify-between gap-2">
        <h3 id="detailJudul" class="text-lg sm:text-xl font-bold text-ink"></h3>
        <span id="detailProgress" class="text-sm text-slate-500"></span>
      </div>
      <p id="detailRingkas" class="mt-2 text-slate-600"></p>
      <div class="mt-5 grid md:grid-cols-3 gap-4">
        <div>
          <h4 class="text-sm font-bold text-teal">Dokumen yang dihasilkan</h4>
          <ul id="detailDeliverables" class="mt-2 space-y-2 text-sm"></ul>
        </div>
        <div class="rounded-xl bg-mist p-4">
          <h4 class="text-sm font-bold text-teal">Penanggung jawab (PIC)</h4>
          <p id="detailPic" class="mt-2 text-sm font-medium"></p>
        </div>
        <div class="rounded-xl bg-amber/15 p-4">
          <h4 class="text-sm font-bold text-ink">Batas waktu (SLA)</h4>
          <p id="detailSla" class="mt-2 text-sm font-medium"></p>
        </div>
      </div>
      <div class="mt-6 h-2 rounded-full bg-slate-200 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" id="barWrap">
        <div id="detailBar" class="h-full bg-teal transition-all duration-500" style="width:20%"></div>
      </div>
      <div class="mt-5 flex justify-between gap-3">
        <button id="prevBtn" type="button" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold hover:bg-mist disabled:opacity-40 disabled:cursor-not-allowed focus:outline-none focus-visible:ring-2 focus-visible:ring-teal">Tahap sebelumnya</button>
        <button id="nextBtn" type="button" class="px-4 py-2 rounded-lg bg-ink text-white text-sm font-semibold hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed focus:outline-none focus-visible:ring-2 focus-visible:ring-teal">Tahap berikutnya</button>
      </div>
    </div>
  </section>

  <!-- Dashboard -->
  <section aria-labelledby="h-dash">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h2 id="h-dash" class="text-xl sm:text-2xl font-bold text-ink">Monitoring operasional</h2>
        <p class="mt-1 text-slate-600">Status armada dan ketepatan pengiriman paket. Data ilustrasi.</p>
      </div>
      <div class="inline-flex rounded-lg bg-white border border-slate-200 p-1 text-sm" role="group" aria-label="Pilih periode">
        <button type="button" data-periode="minggu" aria-pressed="false" class="periode-btn px-4 py-1.5 rounded-md font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-teal">Minggu</button>
        <button type="button" data-periode="bulan" aria-pressed="false" class="periode-btn px-4 py-1.5 rounded-md font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-teal">Bulan</button>
      </div>
    </div>

    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
      <div class="rounded-xl bg-white p-4 border border-slate-200"><p class="text-sm text-slate-500">Armada mobil aktif</p><p id="kpiArmada" class="mt-1 text-2xl font-extrabold text-ink"></p></div>
      <div class="rounded-xl bg-white p-4 border border-slate-200"><p class="text-sm text-slate-500">Ketepatan pengiriman paket</p><p id="kpiKetepatan" class="mt-1 text-2xl font-extrabold text-teal"></p></div>
      <div class="rounded-xl bg-white p-4 border border-slate-200"><p class="text-sm text-slate-500">Estimasi bagi hasil</p><p id="kpiBagiHasil" class="mt-1 text-2xl font-extrabold text-ink"></p></div>
    </div>

    <div class="mt-3 rounded-xl bg-white p-4 sm:p-6 border border-slate-200">
      <h3 class="text-sm font-bold text-ink">Pengiriman tepat waktu (%)</h3>
      <div id="chart" class="mt-4 flex items-end gap-2 sm:gap-4 h-48 border-b border-slate-200" role="img" aria-label="Grafik batang pengiriman tepat waktu"></div>
      <div id="chartLabels" class="mt-1 flex gap-2 sm:gap-4 text-xs text-slate-500"></div>
    </div>
  </section>

  <!-- RACI -->
  <section aria-labelledby="h-raci">
    <h2 id="h-raci" class="text-xl sm:text-2xl font-bold text-ink">Matriks peran (RACI)</h2>
    <p class="mt-1 text-slate-600 max-w-2xl">Siapa yang mengerjakan, menyetujui, dimintai masukan, dan diberi informasi untuk setiap aktivitas.</p>
    <div class="mt-4 rounded-xl bg-white border border-slate-200 overflow-x-auto">
      <table class="w-full text-sm min-w-[36rem]">
        <thead class="bg-ink text-white text-left">
          <tr><th class="px-4 py-3 font-semibold">Aktivitas</th><th class="px-4 py-3 font-semibold text-center">Mitra</th><th class="px-4 py-3 font-semibold text-center">CP AMBA PARCEL</th><th class="px-4 py-3 font-semibold">Catatan</th></tr>
        </thead>
        <tbody id="raciBody" class="divide-y divide-slate-100"></tbody>
      </table>
    </div>
    <dl class="mt-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-2 text-sm">
      <div><dt class="inline font-bold text-ink">R (Responsible):</dt> <dd class="inline">mengerjakan</dd></div>
      <div><dt class="inline font-bold text-ink">A (Accountable):</dt> <dd class="inline">menyetujui dan bertanggung jawab</dd></div>
      <div><dt class="inline font-bold text-ink">C (Consulted):</dt> <dd class="inline">dimintai masukan</dd></div>
      <div><dt class="inline font-bold text-ink">I (Informed):</dt> <dd class="inline">diberi informasi</dd></div>
    </dl>
  </section>
</main>

<footer class="border-t border-slate-200 py-5 text-center text-xs text-slate-500">&copy; <span id="tahun"></span> CP AMBA PARCEL</footer>

<script>
const tahapan = @json($tahapan);
  const kpi = @json($kpi);
  const raci = @json($raci);

(function () {
  var $ = function (id) { return document.getElementById(id); };
  var tabs = $('stepTabs');
  var aktif = 0;

  tahapan.forEach(function (t, i) {
    var b = document.createElement('button');
    b.type = 'button';
    b.setAttribute('role', 'tab');
    b.dataset.index = i;
    b.className = 'step-btn flex sm:block items-center gap-3 text-left rounded-xl border border-slate-200 bg-white p-3 sm:p-4 hover:border-teal transition focus:outline-none focus-visible:ring-2 focus-visible:ring-teal';
    var n = document.createElement('span');
    n.className = 'step-num inline-flex items-center justify-center w-8 h-8 shrink-0 rounded-full bg-mist text-sm font-bold text-ink';
    n.textContent = i + 1;
    var l = document.createElement('span');
    l.className = 'block sm:mt-3 text-sm font-semibold leading-snug';
    l.textContent = t.judul;
    b.appendChild(n); b.appendChild(l);
    b.addEventListener('click', function () { tampilkanTahap(i); });
    tabs.appendChild(b);
  });

  function tampilkanTahap(i) {
    aktif = i;
    var t = tahapan[i], total = tahapan.length, pct = Math.round((i + 1) / total * 100);
    $('detailJudul').textContent = (i + 1) + '. ' + t.judul;
    $('detailProgress').textContent = 'Tahap ' + (i + 1) + ' dari ' + total;
    $('detailRingkas').textContent = t.ringkas;
    $('detailPic').textContent = t.pic;
    $('detailSla').textContent = t.sla;
    $('detailBar').style.width = pct + '%';
    $('barWrap').setAttribute('aria-valuenow', pct);
    $('prevBtn').disabled = i === 0;
    $('nextBtn').disabled = i === total - 1;

    var ul = $('detailDeliverables');
    ul.innerHTML = '';
    t.deliverables.forEach(function (d) {
      var li = document.createElement('li');
      li.className = 'flex gap-2';
      li.innerHTML = '<svg class="w-4 h-4 mt-0.5 text-teal shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
      var s = document.createElement('span'); s.textContent = d; li.appendChild(s);
      ul.appendChild(li);
    });

    Array.prototype.forEach.call(tabs.children, function (b, k) {
      b.setAttribute('aria-selected', k === i ? 'true' : 'false');
      b.classList.toggle('selesai', k < i);
    });
  }

  function tampilkanKpi(p) {
    var d = kpi[p];
    $('kpiArmada').textContent = d.armada_aktif;
    $('kpiKetepatan').textContent = d.ketepatan;
    $('kpiBagiHasil').textContent = d.bagi_hasil;

    var c = $('chart'), lb = $('chartLabels');
    c.innerHTML = ''; lb.innerHTML = '';
    d.grafik.forEach(function (v, i) {
      var col = document.createElement('div');
      col.className = 'flex-1 h-full flex flex-col justify-end items-center gap-1';
      var val = document.createElement('span');
      val.className = 'text-xs font-semibold text-ink';
      val.textContent = v + '%';
      var bar = document.createElement('div');
      bar.className = 'bar w-full max-w-[3.5rem] rounded-t bg-teal';
      bar.style.height = '0%';
      bar.title = d.label[i] + ': ' + v + '%';
      col.appendChild(val); col.appendChild(bar); c.appendChild(col);
      requestAnimationFrame(function () { requestAnimationFrame(function () { bar.style.height = (v * 0.85) + '%'; }); });
      var l = document.createElement('span');
      l.className = 'flex-1 text-center';
      l.textContent = d.label[i];
      lb.appendChild(l);
    });

    Array.prototype.forEach.call(document.querySelectorAll('.periode-btn'), function (b) {
      b.setAttribute('aria-pressed', b.dataset.periode === p ? 'true' : 'false');
    });
  }

  function badge(k) {
    var s = document.createElement('span');
    s.className = 'raci-badge'; s.dataset.kode = k; s.textContent = k;
    return s;
  }

  var tb = $('raciBody');
  raci.forEach(function (r) {
    var tr = document.createElement('tr');
    var a = document.createElement('td'); a.className = 'px-4 py-3 font-medium text-ink'; a.textContent = r.aktivitas;
    var m = document.createElement('td'); m.className = 'px-4 py-3 text-center'; m.appendChild(badge(r.mitra));
    var c = document.createElement('td'); c.className = 'px-4 py-3 text-center'; c.appendChild(badge(r.cp));
    var n = document.createElement('td'); n.className = 'px-4 py-3 text-slate-600'; n.textContent = r.catatan;
    [a, m, c, n].forEach(function (x) { tr.appendChild(x); });
    tb.appendChild(tr);
  });

  $('prevBtn').addEventListener('click', function () { if (aktif > 0) tampilkanTahap(aktif - 1); });
  $('nextBtn').addEventListener('click', function () { if (aktif < tahapan.length - 1) tampilkanTahap(aktif + 1); });
  Array.prototype.forEach.call(document.querySelectorAll('.periode-btn'), function (b) {
    b.addEventListener('click', function () { tampilkanKpi(b.dataset.periode); });
  });

  var now = new Date();
  $('periodeInfo').textContent = 'Periode: ' + now.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
  $('tahun').textContent = now.getFullYear();

  tampilkanTahap(0);
  tampilkanKpi('minggu');
})();
</script>
</body>
</html>
