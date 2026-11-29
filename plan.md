# Plan

1. Migrasi, model, dan factory budgets. Selesai bila `php artisan migrate`
   sukses dan tabel budgets punya unique (user_id, category, month).
2. PUT /api/budgets dengan validasi. Selesai bila tes AC1 dan AC2 hijau.
3. GET /api/budgets/{month}. Selesai bila tes AC3 dan AC4 hijau.
4. Frontend: form anggaran dan daftar status. Selesai bila `npm run build`
   sukses dan form menyimpan lewat API.
5. Uji lewat Docker. Selesai bila docker compose up -d --build menjalankan
   fitur di http://localhost:8080.