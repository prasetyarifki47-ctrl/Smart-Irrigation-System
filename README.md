# 🌱 Industrial SCADA Smart Irrigation System (ESP32-S3 & MQTT)

Sistem pemantauan (*monitoring*) dan pengendalian (*controlling*) irigasi otomatis berbasis **Internet of Things (IoT)** dengan antarmuka **Web Industrial SCADA** yang responsif. Proyek ini dikembangkan untuk mengintegrasikan pembacaan sensor lingkungan dan kelembapan tanah secara *real-time* dengan pencatatan data (*data logging*) ke dalam database MySQL.

## 🏗️ Arsitektur Sistem
`ESP32-S3 (Sensor & Aktuator)` ➔ `MQTT Broker (broker.emqx.io)` ➔ `Web SCADA (PHP, MQTT.js, Chart.js)` ➔ `MySQL Database`

## 🔧 Spesifikasi Perangkat Keras & Pemetaan Pin
| Komponen | Pin Komponen | Pin ESP32-S3 | Keterangan |
| :--- | :--- | :--- | :--- |
| **DHT22** (Suhu & Kelembapan Udara) | `DATA` | `GPIO 4` | Digital Single-Bus |
| **Capacitive Soil Moisture** | `AOUT` | `GPIO 8` | Analog Input (ADC) |
| **Relay Pompa Air DC** | `IN` | `GPIO 9` | Digital Output (Aktuator) |
| **LED Traffic Light (Merah / Kuning / Hijau)** | `R / Y / G` | `GPIO 5 / 6 / 7` | Indikator Status Kelembapan |

## 🚀 Fitur Utama
* **Real-Time Telemetry:** Pemantauan suhu udara (°C), kelembapan udara (%RH), dan kelembapan tanah (%) secara langsung via WebSocket MQTT (`wss://broker.emqx.io:8084/mqtt`).
* **Remote Actuator Control:** Kendali pompa air DC (`ON`/`OFF`) dan mode indikator LED Traffic Light langsung dari dashboard.
* **Data Logger & Trend Chart:** Penyimpanan otomatis ke MySQL via REST API PHP (`api_simpan.php` & `api_riwayat.php`) serta visualisasi grafik tren menggunakan `Chart.js`.
* **Modular & Responsive UI:** Arsitektur PHP modular (`includes/`) dengan desain gelap Industrial SCADA yang responsif untuk desktop maupun perangkat seluler.

## ⚙️ Cara Instalasi Lokal
1. Clone repositori ini ke dalam folder `htdocs` (XAMPP/Laragon).
2. Buat database MySQL bernama `db_irigasi_iot` dan impor struktur tabel `log_irigasi`.
3. Salin file `koneksi.example.php` menjadi `koneksi.php`, lalu sesuaikan kredensial database Anda.
4. Sesuaikan kredensial Wi-Fi pada kode firmware ESP32-S3 (`.ino`) dan unggah ke papan mikrokontroler.

---
**Dikembangkan oleh:** Rifki Prasetya (NIM: 124490029) — Rekayasa Instrumentasi dan Automasi, Institut Teknologi Sumatera (ITERA).