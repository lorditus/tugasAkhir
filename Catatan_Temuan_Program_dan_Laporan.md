# Catatan Temuan Program dan Laporan Tugas Akhir

Catatan ini merangkum ketidaksesuaian yang telah ditemukan saat membandingkan kode program, berkas SQL terbaru, dan isi dokumen Tugas Akhir Bab 1–4. Temuan dibagi menjadi masalah yang sudah terverifikasi dan hal yang perlu dipastikan sebelum laporan akhir diselesaikan. Pemeriksaan ini berbasis penelusuran kode dan dokumen; poin yang diberi label perlu diuji belum dikonfirmasi dengan menjalankan aplikasi.

## A. Temuan pada program dan basis data

### 1. Batas percobaan latihan, kuis, dan asesmen belum dibedakan berdasarkan jenis

Form pembuatan aktivitas memberi pilihan batas percobaan yang sama untuk *exercise*, *quiz*, dan *assessment*. Nilai awalnya “Tidak terbatas”. *LatihanController* menyimpan nilai pilihan guru, sedangkan proses murid memeriksa *max_attempts* tanpa menetapkan aturan berdasarkan jenis aktivitas.

Akibatnya, perilaku yang direncanakan—latihan dapat diulang, kuis dan asesmen hanya sekali—belum dijamin oleh kode. Perbaiki aturan pada sisi penyimpanan dan pemeriksaan saat murid membuka serta mengumpulkan aktivitas. Jangan hanya mengandalkan pilihan pada tampilan.

Rujukan: *app/Http/Controllers/Guru/LatihanController.php*, *app/Http/Controllers/Murid/LatihanController.php*, *resources/views/guru/kelas/buatLatihan.blade.php*, *resources/views/guru/kelas/detailKelas.blade.php*.

### 2. Materi langsung tercatat selesai saat dibuka

Saat murid membuka detail materi, *MateriController* membuat data progres baru dengan *progress_percent* 100 dan mengisi *completed_at*. Akibatnya, pembukaan pertama materi dapat dianggap sebagai penyelesaian penuh. Controller memiliki fungsi pembaruan progres, tetapi pemanggilan dari antarmuka perlu dipastikan sebelum progres dijelaskan sebagai hasil aktivitas membaca.

Perbaiki cara progres dimulai dan diperbarui. Sesudah itu, periksa kembali laporan progres murid dan guru karena keduanya menggunakan nilai progres tersebut.

Rujukan: *app/Http/Controllers/Murid/MateriController.php*, *app/Http/Controllers/Murid/ProgressController.php*, *app/Http/Controllers/Guru/ProgressController.php*.

### 3. Penghitungan aktivitas selesai dapat bertambah setiap kali murid mengulang

Ringkasan progres murid menjumlahkan seluruh catatan *assessment_attempts* sebagai aktivitas selesai. Jika latihan dapat dikerjakan berulang kali, satu latihan yang diulang dapat menambah jumlah aktivitas selesai dan *XP* lebih dari satu kali. Tentukan apakah ringkasan dimaksudkan menghitung percobaan atau aktivitas unik, lalu sesuaikan rumus dan uraian pada laporan.

Rujukan: *app/Http/Controllers/Murid/ProgressController.php*.

### 4. Kolom *cefr_level_id* pada catatan pengerjaan belum diisi

Tabel dan model *assessment_attempts* menyediakan *cefr_level_id*, tetapi alur pengumpulan jawaban tidak mengisinya. Pengaturan tingkat CEFR oleh guru pada laporan progres saat ini memperbarui *student_profiles.cefr_level_id*. Tentukan apakah tingkat CEFR memang perlu disimpan per percobaan. Jika tidak, jelaskan bahwa tingkat murid ditetapkan melalui laporan/profil; jika iya, tambahkan proses penyimpanannya.

Rujukan: *app/Models/AssessmentAttempt.php*, *app/Http/Controllers/Murid/LatihanController.php*, *app/Http/Controllers/Guru/ProgressController.php*.

### 5. Kolom pada model jawaban asesmen berbeda dari tabel SQL

Model *AssessmentAnswer* mencantumkan *selected_option_id* dan *is_correct*, sedangkan tabel *assessment_answers* pada berkas SQL tidak memiliki kedua kolom tersebut. Alur pengumpulan yang ditelusuri menyimpan jawaban dan nilai melalui *answer_text* dan *points_earned*. Selaraskan model dengan struktur basis data yang benar-benar dipakai atau tambahkan kolom hanya jika fitur tersebut memang diperlukan.

Rujukan: *app/Models/AssessmentAnswer.php*, *app/Http/Controllers/Murid/LatihanController.php*, tabel *assessment_answers* pada *FILE DB TERBARU TA.sql*.

### 6. Nilai dan waktu penilaian tugas mungkin tidak tersimpan

Tabel *assignment_submissions* memiliki kolom *graded_by* dan *graded_at*. *TugasController* guru mengirim kedua atribut itu saat menyimpan nilai, tetapi keduanya belum tercantum dalam *fillable* model *AssignmentSubmission*. Periksa dan selaraskan model agar identitas penilai dan waktu penilaian benar-benar disimpan.

Rujukan: *app/Models/AssignmentSubmission.php*, *app/Http/Controllers/Guru/TugasController.php*.

### 7. Kolom lampiran tugas belum digunakan oleh program

Berkas SQL memiliki kolom *assignments.attachment_path*, tetapi kolom itu tidak ditemukan pada *fillable* model *Assignment* dan tidak digunakan oleh alur pembuatan/penayangan tugas yang ditelusuri. Tentukan apakah lampiran dari guru akan menjadi fitur. Jika tidak, hapus atau jelaskan sebagai kolom yang belum digunakan; jika iya, lengkapi alurnya.

Rujukan: *app/Models/Assignment.php*, *app/Http/Controllers/Guru/TugasController.php*, tabel *assignments* pada *FILE DB TERBARU TA.sql*.

### 8. Jenis *assignment* masih tercantum pada *enum* tabel *assessments*

Berkas SQL mencantumkan *assignment* sebagai salah satu nilai *activity_type* pada *assessments*. Namun, controller aktivitas hanya menerima *exercise*, *quiz*, dan *assessment*, sedangkan tugas sungguhan dibuat melalui tabel *assignments* dan pengumpulannya melalui *assignment_submissions*. Ini berpotensi membingungkan pembacaan skema. Pastikan nilai *assignment* pada *enum* memang tidak diperlukan dan selaraskan skema dengan rancangan pemisahan tugas.

Rujukan: tabel *assessments* pada *FILE DB TERBARU TA.sql*, *app/Http/Controllers/Guru/LatihanController.php*, *app/Http/Controllers/Guru/TugasController.php*.

### 9. Data *is_online* masih tertinggal pada *DatabaseSeeder*

*is_online* sudah tidak tercantum pada model *User*, tetapi masih dikirim pada data awal di *DatabaseSeeder*. Jika kolom itu sudah dihapus dari basis data, bersihkan seeder agar tidak menyimpan atribut usang dan agar data awal konsisten. Menjalankan seeder bukan syarat untuk kolom tersebut berdampak pada data saat ini, tetapi seeder tetap perlu dirapikan sebelum dipakai kembali.

Rujukan: *app/Models/User.php*, *database/seeders/DatabaseSeeder.php*.

### 10. Pengaturan notifikasi murid hanya mengubah tampilan

Sakelar “Terima Notifikasi” pada halaman pengaturan murid hanya mencatat perubahan ke *console* peramban. Nilai pilihan tidak disimpan dan belum digunakan untuk menyaring pengiriman notifikasi. Saat ini kontrol tersebut belum berfungsi sebagai preferensi notifikasi yang persisten.

Rujukan: *resources/views/murid/pengaturan/index.blade.php*.

### 11. Status terlambat dapat hilang setelah tugas dinilai

Pengumpulan terlambat diberi status *late*. Ketika guru menilai, *TugasController* mengubah status menjadi *graded*. Dengan demikian, informasi bahwa pengumpulan awalnya terlambat tidak lagi tampak pada kolom status itu. Pastikan apakah status terlambat perlu tetap dapat dilihat setelah penilaian; jika iya, simpan informasi keterlambatan secara terpisah atau ubah rancangan status.

Rujukan: *app/Http/Controllers/Murid/TugasController.php*, *app/Http/Controllers/Guru/TugasController.php*, *app/Models/AssignmentSubmission.php*.

### 12. Pemeriksaan keanggotaan kelas belum ada pada pengumpulan tugas

Halaman detail tugas memeriksa apakah murid masih menjadi anggota aktif kelas, tetapi fungsi pengumpulan berkas tidak mengulang pemeriksaan tersebut. Permintaan langsung ke alamat pengumpulan dapat melewati pemeriksaan yang hanya ada pada halaman. Tambahkan pemeriksaan keanggotaan aktif pada proses pengumpulan di sisi server. Proses pengumpulan jawaban aktivitas soal juga sebaiknya memastikan keanggotaan kelas saat jawaban dikirim, bukan hanya ketika halaman dibuka.

Rujukan: *app/Http/Controllers/Murid/TugasController.php*, *app/Http/Controllers/Murid/LatihanController.php*.

### 13. Membuka aktivitas murid dapat menambahkan soal dari bank soal

Saat halaman aktivitas dibuka, *Murid\LatihanController* mencari soal lain yang berada di bank soal terkait dan belum tercantum pada aktivitas, lalu memasukkannya ke *assessment_questions*. Akibatnya, daftar soal aktivitas dapat berubah ketika murid membuka halaman, meskipun guru sebelumnya memilih soal tertentu. Penambahan soal semestinya dikendalikan oleh proses guru, kecuali memang ada kebutuhan yang sengaja dirancang untuk sinkronisasi otomatis.

Rujukan: *app/Http/Controllers/Murid/LatihanController.php*, fungsi *show*.

### 14. Berkas lama dapat tertinggal saat murid memperbarui pengumpulan

Pengumpulan baru disimpan dengan *updateOrCreate* dan menggantikan *file_path* pada catatan murid dan tugas yang sama. Kode yang ditelusuri tidak menghapus berkas sebelumnya dari penyimpanan. Jika murid berkali-kali mengirim revisi, berkas lama dapat tertinggal tanpa tercatat pada basis data. Tentukan kebijakan penyimpanan riwayat revisi atau hapus berkas lama saat penggantian.

Rujukan: *app/Http/Controllers/Murid/TugasController.php*.

## B. Penyesuaian dokumen Tugas Akhir

### 15. Aturan percobaan perlu dinyatakan konsisten di Bab 3, Bab 4, dan Bab 5

Bab 1–4 sudah membahas latihan, kuis, tugas, dan proses pengerjaannya, tetapi belum menyatakan dengan tegas aturan bahwa latihan dapat diulang sedangkan kuis dan asesmen hanya sekali. Tambahkan aturan tersebut pada kebutuhan sistem dan diagram/alur proses Bab 4. Pada Bab 5, nyatakan sebagai implementasi hanya setelah kode benar-benar menegakkannya.

### 16. Bedakan aktivitas soal dengan tugas pada uraian fitur

Gunakan istilah *exercise* untuk latihan, *quiz* untuk kuis, dan *assessment* untuk asesmen/penilaian yang disimpan pada tabel *assessments*. Jelaskan tugas unggah berkas melalui tabel *assignments* dan *assignment_submissions*. Hindari menyebut tugas sebagai jenis aktivitas pada tabel *assessments* selama tugas memang dikelola terpisah.

### 17. Uraian progres materi harus mengikuti mekanisme yang benar-benar berjalan

Jangan menyatakan persentase progres materi dihitung dari aktivitas membaca sebelum alur pembaruannya terhubung dan diuji. Catat pula dampaknya pada laporan progres dan perhitungan penyelesaian aktivitas.

### 18. Uraian TTS perlu menjelaskan batas ketersediaan suara

Kode menggunakan *Web Speech API* untuk *Speech Synthesis*, dengan bahasa *de-DE* dan nilai kecepatan/pitch yang ditentukan di kode. Ketersediaan suara Jerman bergantung pada peramban dan perangkat. Dokumen dapat menjelaskan implementasinya, tetapi jangan menyatakan suara selalu tersedia atau seragam di semua perangkat. Pengaturan suara, kecepatan, dan *pitch* bagi pengguna belum tampak tersedia sebagai kontrol antarmuka.

### 19. Cantumkan versi perangkat lunak yang benar-benar digunakan

Dokumen perlu mencantumkan versi Laravel, MySQL, dan MySQL Workbench yang benar-benar digunakan. Versi Workbench dan versi lingkungan basis data belum dikonfirmasi dalam pemeriksaan ini; jangan menebaknya dari berkas kode.

## C. Hal yang sudah sesuai atau masih menunggu pemeriksaan

- Tugas sudah memiliki alur terpisah dari aktivitas soal melalui tabel *assignments* dan *assignment_submissions*.
- *Web Speech API* memang digunakan dalam kode untuk pelafalan; batas ketersediaan suara perlu dijelaskan.
- Pengguna menyatakan jadwal pengingat yang sementara diubah untuk pengujian akan dikembalikan. Periksa kembali jadwal dan pastikan penjadwal aktif sebelum laporan menyatakan pengingat otomatis telah berjalan.
- Perilaku progres materi saat dibuka dan dampaknya pada banyak materi perlu dikonfirmasi dengan skenario pemakaian setelah perbaikan; temuan di atas adalah hasil pembacaan kode, bukan hasil uji aplikasi.
- Kesesuaian atribut seluruh tabel lainnya dengan seluruh alur program belum dinyatakan tuntas hanya dari catatan ini. Gunakan daftar ini sebagai temuan yang sudah muncul dan tambahkan temuan baru jika pemeriksaan menyeluruh berikutnya menemukan hal lain.

## Urutan tindak lanjut yang disarankan

1. Putuskan aturan jumlah percobaan dan tegakkan pada proses sisi server.
2. Perbaiki pencatatan progres materi, lalu validasi ringkasan progres dan *XP*.
3. Selaraskan model, kolom SQL, dan proses penyimpanan untuk jawaban asesmen serta penilaian tugas.
4. Putuskan penggunaan kolom *cefr_level_id* pada percobaan dan *attachment_path* pada tugas.
5. Rapikan *enum* aktivitas, seeder *is_online*, preferensi notifikasi, dan penyimpanan status terlambat.
6. Perbarui Bab 3–5 mengikuti perilaku program yang sudah diperbaiki dan catat versi perangkat lunak dari lingkungan yang digunakan.
