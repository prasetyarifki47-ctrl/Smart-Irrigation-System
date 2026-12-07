<?php include 'includes/header.php'; ?>

<div class="row g-3 g-md-4 justify-content-center">
  <div class="col-lg-5">
    <div class="scada-card p-4 text-center h-100">
      <!-- Lingkaran Foto Profil -->
      <div class="avatar-ring">
        <div class="avatar-inner overflow-hidden position-relative">
          <img src="assets/rifki.jpeg" 
               alt="Foto Profil Rifki Prasetya" 
               style="width: 100%; height: 100%; object-fit: cover; object-position: 50% 42%;"
               onerror="this.style.display='none'; document.getElementById('fallback-icon').style.display='flex';">
          <i id="fallback-icon" class="bi bi-person-fill" style="display: none;"></i>
        </div>
      </div>

      <span class="badge bg-info text-dark mb-2 px-3 py-1 font-mono">DEVELOPER &amp; SYSTEM ENGINEER</span>
      <h3 class="fw-bold text-white mb-1">Rifki Prasetya</h3>
      <p class="text-info fs-5 fw-bold mb-1 font-mono">NIM: 124490029</p>
      <p class="text-light fw-semibold mb-0">Rekayasa Instrumentasi dan Automasi</p>
      <p class="text-info fw-semibold mb-3" style="font-size: 0.92rem;">Institut Teknologi Sumatera (ITERA)</p>
      <p class="text-secondary" style="font-size: 0.92rem;">
        Mahasiswa Program Studi Rekayasa Instrumentasi dan Automasi yang berfokus pada pengembangan sistem kendali cerdas, instrumentasi sensor, serta Internet of Things (IoT) berbasis ESP32-S3 dan protokol MQTT.
      </p>
      <hr class="border-secondary border-opacity-25">
      <div class="d-flex justify-content-center gap-2 flex-wrap font-mono">
        <span class="badge bg-dark border border-info text-info px-3 py-2">Instrumentasi</span>
        <span class="badge bg-dark border border-success text-success px-3 py-2">Automasi &amp; IoT</span>
        <span class="badge bg-dark border border-warning text-warning px-3 py-2">Web Monitoring Dashboard</span>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="scada-card p-4 h-100">
      <div class="border-bottom border-secondary border-opacity-25 pb-2 mb-3">
        <h5 class="mb-1 fw-bold text-white font-display"><i class="bi bi-envelope-paper-fill text-info me-2"></i>INFORMASI KONTAK &amp; AKADEMIK</h5>
        <small class="text-secondary">Identitas akademik dan saluran komunikasi pengembang sistem.</small>
      </div>

      <div class="table-responsive mb-4">
        <table class="table table-scada align-middle mb-0">
          <tbody>
            <tr>
              <th class="fw-normal text-dark" style="width: 36%;"><i class="bi bi-person-vcard text-info me-2"></i>Nama Lengkap</th>
              <td class="fw-normal text-dark">Rifki Prasetya</td>
            </tr>
            <tr>
              <th class="fw-normal text-dark"><i class="bi bi-hash text-info me-2"></i>Nomor Induk (NIM)</th>
              <td class="fw-normal text-dark font-mono">124490029</td>
            </tr>
            <tr>
              <th class="fw-normal text-dark"><i class="bi bi-mortarboard-fill text-warning me-2"></i>Program Studi</th>
              <td class="fw-normal text-dark">Rekayasa Instrumentasi dan Automasi</td>
            </tr>
            <tr>
              <th class="fw-normal text-dark"><i class="bi bi-building-fill text-info me-2"></i>Institusi</th>
              <td class="fw-normal text-dark">Institut Teknologi Sumatera (ITERA)</td>
            </tr>
            <tr>
              <th class="fw-normal text-dark"><i class="bi bi-journal-code text-info me-2"></i>Mata Kuliah</th>
              <td class="fw-normal text-dark">Pemrograman Web dan Internet of Things (IoT)</td>
            </tr>
            <tr>
              <th class="fw-normal text-dark"><i class="bi bi-envelope-at text-danger me-2"></i>Email Kampus</th>
              <td class="fw-normal font-mono text-dark">rifki.124490029@student.itera.ac.id</td>
            </tr>
            <tr>
              <th class="fw-normal text-dark"><i class="bi bi-github text-dark me-2"></i>GitHub Profile</th>
              <td class="fw-normal font-mono text-dark">
                <a href="https://github.com/prasetyarifki47-ctrl" target="_blank" rel="noopener noreferrer" class="text-dark text-decoration-underline">
                  github.com/prasetyarifki47-ctrl <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.78rem;"></i>
                </a>
              </td>
            </tr>
            <tr>
              <th class="fw-normal text-dark"><i class="bi bi-geo-alt-fill text-warning me-2"></i>Lokasi Kampus</th>
              <td class="fw-normal text-dark">Lampung Selatan / Bandar Lampung, Lampung, Indonesia</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="alert bg-dark border border-info text-light mb-0" style="font-size: 0.9rem;">
        <i class="bi bi-info-circle-fill text-info me-2"></i>
        <strong>Catatan Proyek:</strong> Seluruh arsitektur perangkat keras ESP32-S3, skema database MySQL, broker MQTT, dan antarmuka Web ini dikembangkan sebagai implementasi sistem pemantauan dan kendali irigasi otomatis berbasis IoT.
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>