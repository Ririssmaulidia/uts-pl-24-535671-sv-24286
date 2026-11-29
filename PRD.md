# PRD: Anggaran Bulanan per Kategori

## Masalah
Mahasiswa mencatat pengeluaran tetapi tidak tahu kapan sudah melewati
jatah bulanan per kategori (mis. Makan), sehingga uang habis sebelum akhir bulan.

## Penggunanya siapa
Mahasiswa yang sudah login dan mencatat pengeluaran sendiri. Satu pengguna
hanya melihat dan mengubah anggarannya sendiri.

## Out of scope
Notifikasi, anggaran tahunan, hapus anggaran, mata uang selain rupiah,
anggaran total (hanya per kategori).

## Acceptance criteria
1. PUT /api/budgets dengan limit_amount <= 0, kategori di luar daftar
   kategori pengeluaran, atau month bukan format YYYY-MM dijawab 422.
2. PUT kedua untuk (kategori, bulan) yang sama mengubah baris lama dan
   dijawab 200; baris baru dijawab 201; jumlah baris tetap satu.
3. "Terpakai" hanya menjumlahkan pengeluaran milik pengguna itu dengan
   spent_on di bulan tersebut. Bulan lain dan pengguna lain tidak dihitung.
4. Pengeluaran yang melewati batas tetap tersimpan (tidak ditolak); status
   kategori menjadi "exceeded" dan sisa bernilai negatif.
5. Tanpa token, semua endpoint anggaran dijawab 401.