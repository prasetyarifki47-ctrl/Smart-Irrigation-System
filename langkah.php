<?php include 'includes/header.php'; ?>

<div class="scada-card p-4">
  <div class="border-bottom border-secondary border-opacity-25 pb-2 mb-4">
    <h5 class="mb-1 fw-bold text-white font-display"><i class="bi bi-list-check text-info me-2"></i>TAHAPAN PERANCANGAN &amp; IMPLEMENTASI SISTEM</h5>
    <small class="text-secondary">Alur pengerjaan end-to-end mulai dari perakitan perangkat keras hingga integrasi cloud/hosting.</small>
  </div>

  <div class="d-flex flex-column gap-3">
    <div class="scada-card p-3">
      <div class="d-flex gap-3 align-items-start">
        <div class="step-badge">01</div>
        <div>
          <h6 class="fw-bold text-white mb-1">Perakitan Perangkat Keras &amp; Jalur PCB ESP32-S3</h6>
          <p class="text-secondary mb-0" style="font-size: 0.92rem;">
            Menghubungkan seluruh sensor (DHT22 pada <code>GPIO 4</code>, Soil Moisture pada <code>GPIO 8</code>) dan aktuator (Relay Pompa pada <code>GPIO 9</code>, modul LED Traffic Light pada <code>GPIO 5, 6, 7</code>) ke papan PCB ESP32-S3 dengan jalur catu daya 3.3V dan Ground bersama.
          </p>
        </div>
      </div>
    </div>

    <div class="scada-card p-3">
      <div class="d-flex gap-3 align-items-start">
        <div class="step-badge">02</div>
        <div>
          <h6 class="fw-bold text-white mb-1">Perancangan Database Relasional (MySQL)</h6>
          <p class="text-secondary mb-0" style="font-size: 0.92rem;">
            Membuat database <code>db_irigasi_iot</code> melalui phpMyAdmin dengan tabel utama <code>log_irigasi</code> untuk menyimpan stempel waktu (timestamp), suhu, kelembapan udara, kelembapan tanah, status pompa, dan status lampu indikator secara terstruktur.
          </p>
        </div>
      </div>
    </div>

    <div class="scada-card p-3">
      <div class="d-flex gap-3 align-items-start">
        <div class="step-badge">03</div>
        <div>
          <h6 class="fw-bold text-white mb-1">Pembuatan REST API &amp; Arsitektur Web Modular (PHP)</h6>
          <p class="text-secondary mb-0" style="font-size: 0.92rem;">
            Memisahkan komponen tata letak ke dalam folder <code>includes/</code> serta menyusun endpoint penyimpanan data JSON (<code>api_simpan.php</code>) dan pengambilan riwayat data (<code>api_riwayat.php</code>) menggunakan prepared statement.
          </p>
        </div>
      </div>
    </div>

    <div class="scada-card p-3">
      <div class="d-flex gap-3 align-items-start">
        <div class="step-badge">04</div>
        <div>
          <h6 class="fw-bold text-white mb-1">Konfigurasi Broker MQTT &amp; Pemrograman ESP32-S3</h6>
          <p class="text-secondary mb-0" style="font-size: 0.92rem;">
            Memprogram firmware ESP32-S3 pada Arduino IDE menggunakan library <code>PubSubClient</code>, <code>DHT</code>, dan <code>ArduinoJson</code> agar terhubung ke Wi-Fi dan melakukan publish data sensor ke broker <code>broker.emqx.io</code> pada topik <code>124490029/irigasi/sensor</code> setiap 3 detik sekaligus subscribe topik kendali aktuator.
          </p>
        </div>
      </div>
    </div>

    <div class="scada-card p-3">
      <div class="d-flex gap-3 align-items-start">
        <div class="step-badge">05</div>
        <div>
          <h6 class="fw-bold text-white mb-1">Pengembangan Antarmuka Web SCADA &amp; Pengujian Real-Time</h6>
          <p class="text-secondary mb-0" style="font-size: 0.92rem;">
            Membangun antarmuka dashboard bergaya Industrial SCADA dengan <code>MQTT.js</code> (WebSocket SSL port 8084) dan <code>Chart.js</code>, lalu melakukan deployment ke hosting online sehingga dapat dipantau dan dikendalikan dari jarak jauh secara real-time.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>