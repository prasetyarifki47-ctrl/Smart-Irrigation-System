<?php include 'includes/header.php'; ?>

<div class="scada-card p-4 mb-4">
  <div class="border-bottom border-secondary border-opacity-25 pb-2 mb-3">
    <h5 class="mb-1 fw-bold text-white font-display"><i class="bi bi-cpu text-info me-2"></i>SPESIFIKASI PERANGKAT KERAS (HARDWARE)</h5>
    <small class="text-secondary">Daftar modul mikrokontroler, sensor, dan aktuator yang terintegrasi pada sistem irigasi pintar.</small>
  </div>

  <div class="row g-3">
    <div class="col-md-6 col-lg-4">
      <div class="scada-card p-3 h-100">
        <span class="badge bg-info text-dark mb-2 font-mono">MAIN CONTROLLER</span>
        <h5 class="fw-bold text-white">ESP32-S3 Dev Module</h5>
        <p class="text-secondary mb-0" style="font-size: 0.92rem;">Mikrokontroler dual-core Xtensa LX7 dengan konektivitas Wi-Fi 2.4 GHz terintegrasi untuk komunikasi broker MQTT serta ADC 12-bit presisi tinggi.</p>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="scada-card card-suhu p-3 h-100">
        <span class="badge bg-danger mb-2 font-mono">SENSOR LINGKUNGAN (2-IN-1)</span>
        <h5 class="fw-bold text-white">Sensor Suhu &amp; Kelembapan DHT22</h5>
        <p class="text-secondary mb-0" style="font-size: 0.92rem;">Mengukur suhu udara (-40°C s/d 80°C, akurasi ±0.5°C) dan kelembapan relatif udara (0–100% RH) secara digital melalui satu jalur data.</p>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="scada-card card-soil p-3 h-100">
        <span class="badge bg-success mb-2 font-mono">SENSOR TANAH</span>
        <h5 class="fw-bold text-white">Capacitive Soil Moisture Sensor</h5>
        <p class="text-secondary mb-0" style="font-size: 0.92rem;">Mendeteksi kadar air dalam media tanam berdasarkan perubahan kapasitansi tanpa risiko korosi elektroda, dibaca melalui pin analog ADC.</p>
      </div>
    </div>
    <div class="col-md-6 col-lg-6">
      <div class="scada-card p-3 h-100">
        <span class="badge bg-primary mb-2 font-mono">AKTUATOR PENYIRAMAN</span>
        <h5 class="fw-bold text-white">Modul Relay 1-Channel &amp; Pompa Air Mini DC</h5>
        <p class="text-secondary mb-0" style="font-size: 0.92rem;">Sakelar elektromagnetik terisolasi optocoupler untuk memutus dan menyambungkan arus daya ke pompa air DC 5V/12V secara aman.</p>
      </div>
    </div>
    <div class="col-md-6 col-lg-6">
      <div class="scada-card p-3 h-100">
        <span class="badge bg-warning text-dark mb-2 font-mono">INDIKATOR VISUAL</span>
        <h5 class="fw-bold text-white">Modul LED Traffic Light (R / Y / G)</h5>
        <p class="text-secondary mb-0" style="font-size: 0.92rem;">Lampu indikator 3 warna: Merah (tanah kering &lt;40%), Kuning (masa transisi 40%–65%), dan Hijau (kelembapan tanah ideal &gt;65%).</p>
      </div>
    </div>
  </div>
</div>

<div class="scada-card p-4">
  <h5 class="fw-bold text-white mb-3 font-display"><i class="bi bi-pin-map-fill text-warning me-2"></i>TABEL PEMETAAN PIN PCB ESP32-S3</h5>
  <div class="table-responsive">
    <table class="table table-scada table-bordered align-middle text-center mb-0">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Komponen</th>
          <th>Pin Komponen</th>
          <th>Pin ESP32-S3</th>
          <th>Mode Sinyal</th>
          <th>Keterangan Fungsi</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="font-mono">1</td>
          <td class="fw-bold text-white">Sensor DHT22</td>
          <td><code>VCC / GND / DATA</code></td>
          <td><code>3V3 / GND / GPIO 4</code></td>
          <td>Digital Single-Bus</td>
          <td>Membaca suhu (°C) dan kelembapan udara (%RH)</td>
        </tr>
        <tr>
          <td class="font-mono">2</td>
          <td class="fw-bold text-white">Soil Moisture Kapasitif</td>
          <td><code>VCC / GND / AOUT</code></td>
          <td><code>3V3 / GND / GPIO 8 (108)</code></td>
          <td>Analog Input (ADC)</td>
          <td>Membaca kadar kelembapan tanah (0% – 100%)</td>
        </tr>
        <tr>
          <td class="font-mono">3</td>
          <td class="fw-bold text-white">Relay Pompa Air DC</td>
          <td><code>VCC / GND / IN</code></td>
          <td><code>3V3 / GND / GPIO 9 (109)</code></td>
          <td>Digital Output</td>
          <td>Mengaktifkan/mematikan pompa penyiram tanaman</td>
        </tr>
        <tr>
          <td class="font-mono">4</td>
          <td class="fw-bold text-white">LED Traffic Light (Merah)</td>
          <td><code>R</code></td>
          <td><code>GPIO 5</code></td>
          <td>Digital Output</td>
          <td>Indikator status kritis / tanah kering</td>
        </tr>
        <tr>
          <td class="font-mono">5</td>
          <td class="fw-bold text-white">LED Traffic Light (Kuning)</td>
          <td><code>Y</code></td>
          <td><code>GPIO 6</code></td>
          <td>Digital Output</td>
          <td>Indikator status siaga / kelembapan sedang</td>
        </tr>
        <tr>
          <td class="font-mono">6</td>
          <td class="fw-bold text-white">LED Traffic Light (Hijau)</td>
          <td><code>G</code></td>
          <td><code>GPIO 7</code></td>
          <td>Digital Output</td>
          <td>Indikator status normal / kelembapan ideal</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?>