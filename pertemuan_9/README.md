# Aplikasi Flutter Integrasi REST API & Firebase Cloud Messaging (Materi 9)

## Identitas Mahasiswa

- **Nama:** Muhamad Rayhan Ramadhansyah
- **NIM:** 1124160086
- **Kelas:** TI24 P-SE2

## Deskripsi Proyek

Aplikasi mobile berbasis Flutter yang terintegrasi dengan layanan autentikasi **Firebase Authentication**, notifikasi real-time **Firebase Cloud Messaging (FCM)**, serta backend **Flask REST API** untuk sinkronisasi profil pengguna, pembaruan token FCM, dan manajemen kotak masuk (*inbox*) notifikasi.

## Fitur Utama

- **Autentikasi Firebase & Bearer Token:** Menggunakan `FirebaseAuth` untuk login dan melampirkan Firebase ID Token pada setiap permintaan HTTP ke backend (`Authorization: Bearer <token>`).
- **Dashboard & Sinkronisasi FCM Token:** Menampilkan kartu FCM Token (`FcmTokenCard`) dan menyinkronkan token secara otomatis ke server saat pertama kali login maupun ketika terjadi pembaruan token (`onTokenRefresh`).
- **Manajemen Profil Pengguna (`ProfileScreen`):** Mengambil dan memperbarui data profil pengguna (nama tampilan, NIM, Prodi, Angkatan) melalui endpoint REST API.
- **Kotak Masuk Notifikasi (`InboxScreen`):** Menampilkan daftar riwayat notifikasi dengan dukungan *pagination* dan status baca.
- **Detail Notifikasi & Read Receipt (`NotificationDetailScreen`):** Membuka detail pesan notifikasi sekaligus menandai pesan sebagai sudah dibaca (*read receipt*) di server.
- **Notifikasi Foreground:** Menangani pesan masuk saat aplikasi sedang aktif menggunakan stream `onForegroundMessage`.

## Struktur Proyek

```text
lib/
├── api/
│   ├── api_config.dart              # Konfigurasi base URL backend REST API
│   └── api_service.dart             # Layanan HTTP client dengan autentikasi Firebase Bearer Token
├── models/
│   ├── app_notification.dart        # Model data AppNotification & NotificationPage (pagination)
│   └── user_profile.dart            # Model data UserProfile & parsing JSON
├── screens/
│   ├── dashboard_screen.dart        # Halaman utama setelah login & sinkronisasi FCM
│   ├── inbox_screen.dart            # Halaman daftar notifikasi pengguna
│   └── profile_screen.dart          # Halaman lihat & edit profil pengguna
├── fcm_token_card.dart              # Widget kartu tampilan & salin FCM Token
├── firebase_options.dart            # Konfigurasi inisialisasi Firebase
├── login_page.dart                  # Halaman autentikasi pengguna
├── main.dart                        # Entry point aplikasi & routing auth state
├── notification_detail_screen.dart  # Halaman detail notifikasi & pembaruan status baca
└── notification_service.dart        # Konfigurasi FCM, izin notifikasi, dan stream foreground
test/
└── widget_test.dart                 # Unit test untuk validasi JSON parsing model
screenshots/                         # Dokumentasi screenshot aplikasi
```

## Prasyarat & Konfigurasi

1. **Flutter SDK** terpasang di perangkat pengembangan.
2. **Backend Flask API** berjalan di komputer lokal (default pada port `5000`).
3. **Tunneling Publik dengan ngrok (untuk Perangkat Fisik / Lintas Jaringan):**
   - Jalankan perintah berikut di terminal saat backend Flask aktif pada port `5000`:
     ```bash
     ngrok http 5000
     ```
   - Salin URL forwarding HTTPS yang diberikan oleh ngrok (contoh: `https://<subdomain>.ngrok-free.app`).
4. **Konfigurasi Base URL (`lib/api/api_config.dart`):**
   - **Emulator Android:** `http://10.0.2.2:5000/api`
   - **Perangkat Fisik (satu jaringan Wi-Fi):** `http://<IP-LOKAL-KOMPUTER>:5000/api`
   - **Perangkat Fisik via ngrok (lintas jaringan / HTTPS):** `https://<subdomain>.ngrok-free.app/api`
5. **Izin Android (`android/app/src/main/AndroidManifest.xml`):**
   - `android.permission.INTERNET`
   - `android.permission.POST_NOTIFICATIONS`
   - `android:usesCleartextTraffic="true"` pada tag `<application>` untuk mendukung koneksi HTTP lokal.

## Dokumentasi

Pesan Belum Dibaca
![Sebelum Dibaca](screenshots/sebelum_dibaca.png)

Pesan Sesudah Dibaca
![Sesudah Dibaca](screenshots/sesudah_dibaca.png)