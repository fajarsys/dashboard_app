# 🚀 DevOps Lab Dashboard & AI Evaluator

Sebuah platform pembelajaran DevOps & Sysadmin personal yang dilengkapi dengan **AI Evaluator**. Proyek ini memungkinkan pengguna untuk belajar melalui skenario praktik (hands-on lab) dan dievaluasi secara otomatis oleh AI (menggunakan model yg sudah tersedia di 9router).

---

## ✨ Fitur Utama

- 🤖 **AI-Powered Evaluation**: Integrasi dengan `9router` (OpenAI-compatible endpoint) untuk secara dinamis menghasilkan studi kasus praktik dari sebuah materi dan mengevaluasi jawaban user (memberikan skor 0-100, breakdown kriteria lulus/gagal, dan feedback natural).
- ✍️ **Markdown Editor Terintegrasi**: Tulis materi dengan mudah menggunakan CodeMirror dengan _live preview_ (Github-flavored markdown & syntax highlighting).
- 🧩 **Arsitektur Zero-Trust (Tailscale)**: Dirancang untuk berjalan di private homelab (Proxmox). Aplikasi ini dapat diakses dan menerima payload dari _AI Agent_ CLI eksternal (Hermes) via Tailscale network tanpa memerlukan public authentication.
- 🎨 **UI/UX Modern (Dark Theme)**: Antarmuka yang bersih, responsif, dan didesain khusus (custom CSS/Blade) dengan nuansa terminal dan developer tools.
- 🗄️ **Database Optimization**: Menggunakan PostgreSQL dengan struktur data JSONB & GIN Index untuk performa logging hasil evaluasi AI.

---

## 🛠️ Tech Stack

- **Framework**: Laravel 13 (PHP 8.5)
- **Database**: PostgreSQL (menggunakan relasi Eloquent & GIN Index)
- **Frontend**: Blade Templates, Vanilla CSS (Custom CSS Variables), Inter & JetBrains Mono Fonts
- **Markdown & Editor**: League CommonMark, CodeMirror, Highlight.js, Marked.js
- **AI Integration**: Custom Service (`NineRouterService`) menggunakan Laravel HTTP Client untuk request non-streaming terstruktur ke OpenAI-compatible endpoints.

---

## 🏗️ Arsitektur Aplikasi

```text
┌─────────────────────────────────────┐
│  Laptop (User / AI Agent 'Hermes')  │
│  • Hermes generate materi dari CLI  │
│  • HTTP POST materi ke Dashboard    │
│  • User akses UI Dashboard          │
└──────────────────┬──────────────────┘
                   │ (Jaringan Tailscale)
                   ▼
┌─────────────────────────────────────┐
│  Homelab Server                     │
│  • Laravel 13 (Dashboard App)       │
│  • PostgreSQL                       │
│  • 9router (Local AI Gateway)       │
└─────────────────────────────────────┘
```

1. **Dashboard & Baca Materi**: User membaca materi dan mengklik tombol "Mulai Tes".
2. **Generate Tes**: Laravel mengirim instruksi ke _9router_ untuk membaca materi dan meracik sebuah studi kasus _sysadmin_ unik beserta 3-6 kriteria kelulusan rahasia.
3. **Praktik**: User menyelesaikan kasus di server Proxmox, lalu menulis langkah/perintah penyelesaiannya di textarea dashboard.
4. **AI Evaluation**: Jawaban user dikirim kembali ke _9router_ untuk dinilai berdasarkan kriteria rahasia. AI akan mengembalikan JSON berisi skor, status tiap kriteria (✅/❌), dan saran perbaikan jika ada kesalahan.

---

## 🚀 Cara Menjalankan Project (Local Development)

1. **Clone & Install Dependencies**

    ```bash
    git clone https://github.com/username/dashboard-app.git
    cd dashboard-app
    composer install
    npm install
    ```

2. **Environment Variables**
   Salin `.env.example` ke `.env`:

    ```bash
    cp .env.example .env
    ```

    Atur koneksi database (PostgreSQL) dan masukkan `NINEROUTER_API_KEY` (API Key untuk gateway AI Anda).

3. **Database Migration**

    ```bash
    php artisan migrate
    ```

4. **Jalankan Aplikasi**
    ```bash
    composer run dev
    # Aplikasi akan berjalan dan aset Vite dikompilasi (hot-reload aktif)
    ```

---

## 📝 Lisensi

Proyek ini adalah _open-source_ dan tersedia di bawah Lisensi [MIT](https://opensource.org/licenses/MIT).
