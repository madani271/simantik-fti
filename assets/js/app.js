// Konfirmasi sebelum menghapus.
document.querySelectorAll('form[data-confirm]').forEach(form => {
  form.addEventListener('submit', e => { if (!confirm(form.dataset.confirm)) e.preventDefault(); });
});

// Validasi frontend (backend tetap memvalidasi ulang).
document.querySelectorAll('form.needs-validation').forEach(form => {
  form.addEventListener('submit', e => {
    if (!form.checkValidity()) { e.preventDefault(); form.classList.add('was-validated'); }
  });
});

// Grafik dashboard, data berasal dari database.
const dataEl = document.getElementById('chart-data');
if (dataEl && window.Chart) {
  const data = JSON.parse(dataEl.textContent);
  // Klik batang/irisan grafik membuka daftar inventaris yang sudah difilter.
  const buka = param => (event, items, chart) => {
    if (items.length) location.href = data.daftar + '?' + param + '=' + encodeURIComponent(chart.data.labels[items[0].index]);
  };
  const base = {
    responsive: true, maintainAspectRatio: false,
    onHover: (event, items) => { event.native.target.style.cursor = items.length ? 'pointer' : 'default'; }
  };
  const kategori = document.getElementById('chartKategori');
  if (kategori) new Chart(kategori, {
    type: 'bar',
    data: { labels: Object.keys(data.kategori), datasets: [{ label: 'Jumlah', data: Object.values(data.kategori), backgroundColor: '#2a6f97' }] },
    options: { ...base, onClick: buka('kategori'), plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
  });
  const kondisi = document.getElementById('chartKondisi');
  if (kondisi) new Chart(kondisi, {
    type: 'doughnut',
    data: { labels: Object.keys(data.kondisi), datasets: [{ data: Object.values(data.kondisi), backgroundColor: ['#198754', '#ffc107', '#dc3545'] }] },
    options: { ...base, onClick: buka('kondisi') }
  });
}

// Label QR (dibuat di browser, tanpa API eksternal).
document.querySelectorAll('.qr[data-url]').forEach(el => {
  const qr = qrcode(0, 'M');
  qr.addData(el.dataset.url);
  qr.make();
  el.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 16, scalable: true });
});
document.getElementById('cetak')?.addEventListener('click', () => window.print());
