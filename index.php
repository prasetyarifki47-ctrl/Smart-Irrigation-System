<?php include 'includes/header.php'; ?>

<!-- Baris 1: 3 Kartu Telemetri Sensor Real-Time -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="scada-card card-suhu p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="sensor-title"><i class="bi bi-thermometer-half text-danger me-1"></i> Suhu Udara (DHT22)</span>
        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger font-mono">CH-01</span>
      </div>
      <div class="my-2">
        <span id="val-suhu" class="sensor-value text-white">0.00</span>
        <span class="fs-5 text-danger fw-bold ms-1 font-display">°C</span>
      </div>
      <div class="industrial-bar">
        <div id="bar-suhu" class="industrial-bar-fill bg-danger"></div>
      </div>
      <div class="d-flex justify-content-between mt-2 font-mono" style="font-size: 0.78rem;">
        <span class="text-secondary">Range: 0°C – 50°C</span>
        <span class="text-secondary">GPIO 4</span>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="scada-card card-hum p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="sensor-title"><i class="bi bi-droplet-half text-info me-1"></i> Kelembapan Udara (DHT22)</span>
        <span class="badge bg-info bg-opacity-25 text-info border border-info font-mono">CH-02</span>
      </div>
      <div class="my-2">
        <span id="val-hum" class="sensor-value text-white">0.00</span>
        <span class="fs-5 text-info fw-bold ms-1 font-display">%RH</span>
      </div>
      <div class="industrial-bar">
        <div id="bar-hum" class="industrial-bar-fill bg-info"></div>
      </div>
      <div class="d-flex justify-content-between mt-2 font-mono" style="font-size: 0.78rem;">
        <span class="text-secondary">Range: 0% – 100%RH</span>
        <span class="text-secondary">GPIO 4</span>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="scada-card card-soil p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="sensor-title"><i class="bi bi-moisture text-success me-1"></i> Kelembapan Tanah (Soil)</span>
        <span class="badge bg-success bg-opacity-25 text-success border border-success font-mono">CH-03</span>
      </div>
      <div class="my-2">
        <span id="val-soil" class="sensor-value text-white">0.00</span>
        <span class="fs-5 text-success fw-bold ms-1 font-display">%</span>
      </div>
      <div class="industrial-bar">
        <div id="bar-soil" class="industrial-bar-fill bg-success"></div>
      </div>
      <div class="d-flex justify-content-between mt-2 font-mono" style="font-size: 0.78rem;">
        <span class="text-secondary">Target Ideal: &gt; 65%</span>
        <span class="text-secondary">ADC GPIO 8</span>
      </div>
    </div>
  </div>
</div>

<!-- Baris 2: Panel Kontrol Aktuator & Indikator Traffic Light -->
<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="scada-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-25 pb-2 mb-3">
        <h6 class="mb-0 fw-bold text-white font-display"><i class="bi bi-gear-wide-connected text-info me-2"></i>KONTROL AKTUATOR POMPA</h6>
        <span id="badge-pompa" class="badge bg-secondary font-mono px-3 py-1">STATUS: OFF</span>
      </div>
      <p class="text-secondary mb-3" style="font-size: 0.92rem;">
        Pengendalian modul relay pompa air DC 5V/12V secara langsung melalui protokol MQTT.<br>
        Topic Publish: <code>124490029/irigasi/kontrol/pompa</code>
      </p>
      <div class="d-flex gap-3">
        <button onclick="kirimPompa('ON')" class="btn btn-success flex-fill fw-bold py-2 shadow-sm">
          <i class="bi bi-power me-1"></i> NYALAKAN POMPA (ON)
        </button>
        <button onclick="kirimPompa('OFF')" class="btn btn-outline-danger flex-fill fw-bold py-2">
          <i class="bi bi-stop-circle me-1"></i> MATIKAN POMPA (OFF)
        </button>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="scada-card p-4 h-100 text-center">
      <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-25 pb-2 mb-3">
        <h6 class="mb-0 fw-bold text-white font-display"><i class="bi bi-stoplights-fill text-warning me-2"></i>INDIKATOR LED</h6>
        <span id="label-lampu" class="badge bg-success font-mono px-3 py-1">MODE: HIJAU</span>
      </div>
      <div class="my-2">
        <div class="traffic-housing">
          <div id="lamp-MERAH" class="beacon beacon-red" title="Merah: Tanah Kering (&lt;40%)"></div>
          <div id="lamp-KUNING" class="beacon beacon-yellow" title="Kuning: Transisi (40%-65%)"></div>
          <div id="lamp-HIJAU" class="beacon beacon-green active" title="Hijau: Tanah Ideal (&gt;65%)"></div>
        </div>
      </div>
      <div class="btn-group mt-3 w-100">
        <button onclick="kirimLampu('MERAH')" class="btn btn-outline-danger fw-bold btn-sm py-2">MERAH (KERING)</button>
        <button onclick="kirimLampu('KUNING')" class="btn btn-outline-warning fw-bold btn-sm py-2">KUNING (SIAGA)</button>
        <button onclick="kirimLampu('HIJAU')" class="btn btn-outline-success fw-bold btn-sm py-2">HIJAU (IDEAL)</button>
      </div>
    </div>
  </div>
</div>

<!-- Baris 3: Grafik Tren & Database Data Logger -->
<div class="row g-3">
  <div class="col-lg-7">
    <div class="scada-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0 fw-bold text-white font-display"><i class="bi bi-graph-up-arrow text-info me-2"></i>GRAFIK TREN TELEMETRI</h6>
        <span class="badge bg-dark border border-info text-info font-mono">Live MySQL Sync</span>
      </div>
      <canvas id="sensorChart" height="145"></canvas>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="scada-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0 fw-bold text-white font-display"><i class="bi bi-database-fill-check text-success me-2"></i>DATA LOGGER MYSQL</h6>
        <span class="badge bg-dark border border-secondary text-secondary font-mono">15 Log Terakhir</span>
      </div>
      <div class="table-responsive" style="max-height: 280px;">
        <table class="table table-sm table-scada align-middle text-center mb-0 font-mono" style="font-size: 0.82rem;">
          <thead>
            <tr>
              <th>Waktu</th>
              <th>Suhu</th>
              <th>RH</th>
              <th>Soil</th>
              <th>Pompa</th>
            </tr>
          </thead>
          <tbody id="tabel-log"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
  Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
  Chart.defaults.color = '#94a3b8';

  const brokerUrl   = 'wss://broker.emqx.io:8084/mqtt';
  const topicSensor = '124490029/irigasi/sensor';
  const topicPompa  = '124490029/irigasi/kontrol/pompa';
  const topicLampu  = '124490029/irigasi/kontrol/lampu';

  let statusPompaSaatIni = 'OFF';
  let statusLampuSaatIni = 'HIJAU';

  const client = mqtt.connect(brokerUrl);

  client.on('connect', () => {
    const badge = document.getElementById('mqtt-status');
    badge.className = 'badge bg-dark border border-success text-success px-3 py-2 font-mono';
    badge.innerHTML = '<span class="pulse-dot online"></span>ONLINE: broker.emqx.io';
    client.subscribe(topicSensor);
  });

  client.on('message', (topic, message) => {
    if (topic === topicSensor) {
      const data = JSON.parse(message.toString());
      const suhu = parseFloat(data.suhu);
      const hum  = parseFloat(data.kelembapan_udara);
      const soil = parseFloat(data.soil_moisture);

      document.getElementById('val-suhu').innerText = suhu.toFixed(2);
      document.getElementById('val-hum').innerText  = hum.toFixed(2);
      document.getElementById('val-soil').innerText = soil.toFixed(2);

      document.getElementById('bar-suhu').style.width = Math.min((suhu / 50) * 100, 100) + '%';
      document.getElementById('bar-hum').style.width  = Math.min(hum, 100) + '%';
      document.getElementById('bar-soil').style.width = Math.min(soil, 100) + '%';

      if (data.status_lampu) updateVisualLampu(data.status_lampu);

      fetch('api_simpan.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          suhu: suhu,
          kelembapan_udara: hum,
          soil_moisture: soil,
          status_pompa: statusPompaSaatIni,
          status_traffic: statusLampuSaatIni
        })
      }).then(() => muatRiwayatDatabase());
    }
  });

  function kirimPompa(perintah) {
    client.publish(topicPompa, perintah);
    statusPompaSaatIni = perintah;
    const badge = document.getElementById('badge-pompa');
    badge.innerText = 'STATUS: ' + perintah;
    badge.className = perintah === 'ON' ? 'badge bg-success font-mono px-3 py-1' : 'badge bg-secondary font-mono px-3 py-1';
  }

  function kirimLampu(warna) {
    client.publish(topicLampu, warna);
    updateVisualLampu(warna);
  }

  function updateVisualLampu(warna) {
    statusLampuSaatIni = warna;
    ['MERAH', 'KUNING', 'HIJAU'].forEach(w => {
      document.getElementById('lamp-' + w).classList.remove('active');
    });
    const target = document.getElementById('lamp-' + warna);
    if (target) target.classList.add('active');

    const label = document.getElementById('label-lampu');
    label.innerText = 'MODE: ' + warna;
    label.className = 'badge font-mono px-3 py-1 ' + (warna === 'MERAH' ? 'bg-danger' : warna === 'KUNING' ? 'bg-warning text-dark' : 'bg-success');
  }

  const ctx = document.getElementById('sensorChart').getContext('2d');
  const sensorChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: [],
      datasets: [
        {
          label: 'Suhu Udara (°C)',
          data: [],
          borderColor: '#f43f5e',
          backgroundColor: 'rgba(244, 63, 94, 0.15)',
          fill: true,
          tension: 0.35
        },
        {
          label: 'Kelembapan Tanah (%)',
          data: [],
          borderColor: '#10b981',
          backgroundColor: 'rgba(16, 185, 129, 0.15)',
          fill: true,
          tension: 0.35
        }
      ]
    },
    options: {
      scales: {
        x: { grid: { color: 'rgba(148, 163, 184, 0.1)' } },
        y: { grid: { color: 'rgba(148, 163, 184, 0.1)' } }
      }
    }
  });

  function muatRiwayatDatabase() {
    fetch('api_riwayat.php')
      .then(res => res.json())
      .then(rows => {
        sensorChart.data.labels = rows.map(r => r.jam);
        sensorChart.data.datasets[0].data = rows.map(r => r.suhu);
        sensorChart.data.datasets[1].data = rows.map(r => r.soil_moisture);
        sensorChart.update();

        const tbody = document.getElementById('tabel-log');
        tbody.innerHTML = rows.slice().reverse().map(r => `
          <tr>
            <td>${r.jam}</td>
            <td class="text-danger fw-bold">${r.suhu}°C</td>
            <td class="text-info">${r.kelembapan_udara}%</td>
            <td class="text-success fw-bold">${r.soil_moisture}%</td>
            <td><span class="badge ${r.status_pompa === 'ON' ? 'bg-success' : 'bg-secondary'}">${r.status_pompa}</span></td>
          </tr>
        `).join('');
      });
  }

  muatRiwayatDatabase();
</script>

<?php include 'includes/footer.php'; ?>