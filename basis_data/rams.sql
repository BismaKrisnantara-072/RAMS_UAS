CREATE TABLE IF NOT EXISTS pengguna (
  id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(150) NOT NULL,
  nomor_identitas VARCHAR(30) UNIQUE,
  surel VARCHAR(150) NOT NULL UNIQUE,
  kata_sandi VARCHAR(255) NOT NULL,
  peran ENUM('mahasiswa','media') NOT NULL,
  dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pengajuan (
  id_pengajuan INT AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT NOT NULL,
  kategori ENUM('akademik','nonakademik') NOT NULL,
  subkategori VARCHAR(100) NOT NULL,
  judul VARCHAR(255) NOT NULL,
  nama_kegiatan VARCHAR(255) NOT NULL,
  penyelenggara VARCHAR(150) NOT NULL,
  tanggal_kegiatan DATE NOT NULL,
  lokasi VARCHAR(150),
  tingkat_kegiatan ENUM('institusi','kabupaten_kota','provinsi','nasional','internasional') NOT NULL,
  capaian VARCHAR(150) NOT NULL,
  deskripsi TEXT NOT NULL,
  tautan_bukti VARCHAR(500),
  status ENUM('terkirim','tolak','terbit') NOT NULL DEFAULT 'terkirim',
  dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
  diubah_pada DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS riwayat_verifikasi (
  id_verifikasi INT AUTO_INCREMENT PRIMARY KEY,
  id_pengajuan INT NOT NULL,
  id_pemeriksa INT NOT NULL,
  keputusan ENUM('tolak','terbit') NOT NULL,
  catatan TEXT,
  diperiksa_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pengajuan) REFERENCES pengajuan(id_pengajuan),
  FOREIGN KEY (id_pemeriksa) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS publikasi (
  id_publikasi INT AUTO_INCREMENT PRIMARY KEY,
  id_pengajuan INT NOT NULL,
  id_penerbit INT NOT NULL,
  media_publikasi ENUM('instagram','situs_web','facebook','lainnya') NOT NULL,
  tautan_publikasi VARCHAR(500) NOT NULL,
  diterbitkan_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pengajuan) REFERENCES pengajuan(id_pengajuan),
  FOREIGN KEY (id_penerbit) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS permintaan_reset_sandi (
  id_reset INT AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT NOT NULL,
  surel VARCHAR(150) NOT NULL,
  nomor_identitas VARCHAR(30) NOT NULL,
  no_wa VARCHAR(25) NOT NULL,
  status ENUM('menunggu','selesai','ditolak') NOT NULL DEFAULT 'menunggu',
  sandi_sementara VARCHAR(64) DEFAULT NULL,
  dibuat_pada DATETIME DEFAULT CURRENT_TIMESTAMP,
  diproses_pada DATETIME DEFAULT NULL,
  diproses_oleh INT DEFAULT NULL,
  FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna),
  FOREIGN KEY (diproses_oleh) REFERENCES pengguna(id_pengguna)
) ENGINE=InnoDB;

-- Data awal contoh (seluruh akun memakai kata sandi: Password123!)
INSERT INTO pengguna (id_pengguna, nama_lengkap, nomor_identitas, surel, kata_sandi, peran, dibuat_pada) VALUES
(1, 'Tim Media SI Undiksha', NULL, 'media.si@undiksha.ac.id', '$2y$10$dFsenPZKgumS0cvGTk7Ds.AdJLCdc7MDwCDJNx38oZdcWrxxrAob.', 'media', '2026-07-01 08:00:00'),
(2, 'Putu Arya Pratama', '2415091001', 'putu.arya@student.undiksha.ac.id', '$2y$10$dFsenPZKgumS0cvGTk7Ds.AdJLCdc7MDwCDJNx38oZdcWrxxrAob.', 'mahasiswa', '2026-07-05 09:00:00'),
(3, 'Nyoman Adi Arya Subakti', '2415091014', 'nyoman.adi@student.undiksha.ac.id', '$2y$10$dFsenPZKgumS0cvGTk7Ds.AdJLCdc7MDwCDJNx38oZdcWrxxrAob.', 'mahasiswa', '2026-07-06 10:15:00'),
(4, 'Luh Indah Sri Puspa Dewi', '2415091022', 'luh.indah@student.undiksha.ac.id', '$2y$10$dFsenPZKgumS0cvGTk7Ds.AdJLCdc7MDwCDJNx38oZdcWrxxrAob.', 'mahasiswa', '2026-07-08 11:30:00'),
(6, 'Made Mahestra Wilottama', '2415091031', 'made.mahestra@student.undiksha.ac.id', '$2y$10$dFsenPZKgumS0cvGTk7Ds.AdJLCdc7MDwCDJNx38oZdcWrxxrAob.', 'mahasiswa', '2026-07-09 09:00:00'),
(7, 'Ni Luh Putu Terry Maharani Putri', '2515091012', 'terry.maharani@student.undiksha.ac.id', '$2y$10$dFsenPZKgumS0cvGTk7Ds.AdJLCdc7MDwCDJNx38oZdcWrxxrAob.', 'mahasiswa', '2026-07-10 09:30:00'),
(8, 'Anak Agung Ratih Hardi Maheswari', '2515091018', 'ratih.maheswari@student.undiksha.ac.id', '$2y$10$dFsenPZKgumS0cvGTk7Ds.AdJLCdc7MDwCDJNx38oZdcWrxxrAob.', 'mahasiswa', '2026-07-11 10:00:00'),
(9, 'Muhammad Riski Alhamid', '2515091005', 'riski.alhamid@student.undiksha.ac.id', '$2y$10$dFsenPZKgumS0cvGTk7Ds.AdJLCdc7MDwCDJNx38oZdcWrxxrAob.', 'mahasiswa', '2026-07-12 10:30:00');

INSERT INTO pengajuan (id_pengajuan, id_pengguna, kategori, subkategori, judul, nama_kegiatan, penyelenggara, tanggal_kegiatan, lokasi, tingkat_kegiatan, capaian, deskripsi, tautan_bukti, status, dibuat_pada) VALUES
(1, 9, 'akademik', 'Desain UI/UX', '5 Besar Nasional Kompetisi UX Design ITCC Udayana Tahun 2026', 'Kompetisi UX Design ITCC Udayana Tahun 2026', 'ITCC Universitas Udayana', '2026-11-26', 'Denpasar', 'nasional', '5 Besar Nasional', 'Diraih oleh Muhammad Riski Alhamid, Anak Agung Ratih Hardi Maheswari, dan Putu Artha Wiguna (SIFORS 2025).', 'https://www.instagram.com/p/DgfWa6WJFiJ/', 'terbit', '2026-11-27 10:00:00'),
(2, 2, 'akademik', 'Karya tulis ilmiah', 'Juara Harapan 4 Lomba Esai Festival Bela Negara', 'Lomba Esai Festival Bela Negara', 'UKM Menwa Universitas Negeri Makassar', '2026-12-01', 'Makassar', 'nasional', 'Juara Harapan 4', 'Karya esai bela negara oleh Muhammad Riski Alhamid, Anak Agung Ratih Hardi Maheswari, dan Putu Artha Wiguna (SIFORS 2025).', 'https://www.instagram.com/p/DgcDnz3g1gy/', 'terkirim', '2026-12-06 14:15:00'),
(3, 2, 'akademik', 'Desain UI/UX', 'Finalis Lomba Desain Aplikasi Kampus Digital 2026', 'Kompetisi Desain Produk Digital 2026', 'Fakultas Teknik dan Kejuruan Undiksha', '2026-10-12', 'Singaraja', 'institusi', 'Finalis', 'Purwarupa antarmuka layanan kemahasiswaan berbasis aksesibilitas.', NULL, 'tolak', '2026-10-13 16:00:00'),
(4, 2, 'akademik', 'Kompetisi pemrograman', 'Finalis Gemastik Divisi Pemrograman 2026', 'GEMASTIK XIX 2026', 'Puspresnas Kemdikbudristek', '2026-10-18', 'Surabaya', 'nasional', 'Finalis Nasional', 'Pengembangan solusi algoritmik pada babak penyisihan dan final.', 'https://drive.google.com/file/d/contoh-gemastik-2026', 'terkirim', '2026-10-20 09:00:00'),
(5, 3, 'akademik', 'Karya tulis ilmiah', 'Top 30 Finalist Indonesia Youth Excellence Essay Award (IYEEA) 2026', 'Muda Berdaya - Indonesia Youth Excellence Essay Award (IYEEA) 2026', 'Muda Berdaya', '2026-12-09', 'Nasional', 'nasional', 'Top 30 Finalist', 'Diraih oleh Nyoman Adi Arya Subakti dan Kadek Wahyu Alpha Kusuma Putra (SIFORS 2024) pada kompetisi esai tingkat nasional.', 'https://www.instagram.com/p/Dgu7SNtpN4U/', 'terbit', '2026-12-10 08:30:00'),
(6, 6, 'nonakademik', 'Kewirausahaan', 'Gold Medal YESC 2026 Bidang Penelitian Lingkungan', 'Yogyakarta Emerging Scientist Competition (YESC) 2026 - Business Plan Competition', 'Cakap Riset', '2026-12-05', 'Yogyakarta', 'nasional', 'Gold Medal, Best Presentation, Most Innovative Idea & Favorite Poster', 'Diraih oleh Made Mahestra Wilottama, Putu Amelia Valentina Putri, Ni Kadek Martinayani, dan Kadek Candra Utami Laksita Dewi (SIFORS 2024).', 'https://www.instagram.com/p/DgkgvUdJPAW/', 'terbit', '2026-12-06 09:00:00'),
(7, 8, 'akademik', 'Karya tulis ilmiah', '10 Karya Terbaik Lomba Essay Gempita Nusantara', 'Lomba Essay Gempita Nusantara Subtema Teknologi dan AI', 'Forum Cendekiawan Muda Indonesia', '2026-11-18', 'Nasional', 'nasional', '10 Karya Terbaik', 'Diraih oleh Anak Agung Ratih Hardi Maheswari (SIFORS 2025) pada subtema Teknologi dan AI.', 'https://www.instagram.com/p/DgaE_-5SbxN/', 'terbit', '2026-11-19 10:30:00'),
(8, 4, 'akademik', 'Inovasi', 'Finalis Hackathon Inovasi Layanan Publik 2026', 'Hackathon Inovasi Digital Bali 2026', 'Diskominfos Provinsi Bali', '2026-11-10', 'Denpasar', 'provinsi', 'Finalis Provinsi', 'Pengembangan prototipe pelaporan layanan publik berbasis web.', 'https://drive.google.com/file/d/contoh-hackathon-2026', 'terkirim', '2026-11-11 10:20:00'),
(9, 4, 'nonakademik', 'Kewirausahaan', 'Gold Medal & Best Presentation YESC 2026 Bidang Penelitian Teknologi', 'Yogyakarta Emerging Scientist Competition (YESC) 2026 - Business Plan Competition', 'Cakap Riset', '2026-12-07', 'Yogyakarta', 'nasional', 'Gold Medal & Best Presentation', 'Diraih oleh Luh Indah Sri Puspa Dewi dan Putu Bagus Raditya Wedananta (SIFORS 2024) pada Bidang Penelitian Teknologi.', 'https://www.instagram.com/p/DgplNBPpllI/', 'terbit', '2026-12-08 13:10:00'),
(10, 7, 'akademik', 'Karya tulis ilmiah', 'Medali Perunggu Pekan Essay Nasional (PENA) 3', 'Pekan Essay Nasional (PENA) 3', 'Politeknik TEDC Bandung', '2026-12-03', 'Bandung', 'nasional', 'Medali Perunggu', 'Diraih oleh Ni Luh Putu Terry Maharani Putri dan Putu Githa Kusuma Wardani (SIFORS 2025).', 'https://www.instagram.com/p/Dggxj3VpMWJ/', 'terbit', '2026-12-04 14:00:00');

INSERT INTO riwayat_verifikasi (id_verifikasi, id_pengajuan, id_pemeriksa, keputusan, catatan, diperiksa_pada) VALUES
(1, 1, 1, 'terbit', 'Data lengkap dan layak dipublikasikan.', '2026-11-27 10:15:00'),
(2, 3, 1, 'tolak', 'Mohon lengkapi tautan bukti sertifikat atau pengumuman resmi panitia.', '2026-10-14 14:20:00'),
(3, 4, 1, 'tolak', 'Mohon sertakan nama lengkap tim di kolom deskripsi.', '2026-10-21 11:00:00'),
(4, 5, 1, 'terbit', 'Publikasi di Instagram resmi prodi.', '2026-12-10 15:00:00'),
(5, 6, 1, 'terbit', 'Terverifikasi sesuai poster YESC 2026 Bidang Penelitian Lingkungan.', '2026-12-06 09:00:00'),
(6, 7, 1, 'terbit', 'Terverifikasi sesuai pengumuman lomba esai nasional.', '2026-11-19 10:30:00'),
(7, 9, 1, 'terbit', 'Terverifikasi sesuai poster YESC 2026 Bidang Penelitian Teknologi.', '2026-12-08 14:00:00'),
(8, 10, 1, 'terbit', 'Sertifikat sesuai, dipublikasikan di Instagram.', '2026-12-04 10:00:00');

INSERT INTO publikasi (id_publikasi, id_pengajuan, id_penerbit, media_publikasi, tautan_publikasi, diterbitkan_pada) VALUES
(1, 1, 1, 'instagram', 'https://www.instagram.com/p/DgfWa6WJFiJ/', '2026-11-27 10:15:00'),
(2, 5, 1, 'instagram', 'https://www.instagram.com/p/Dgu7SNtpN4U/', '2026-12-10 15:00:00'),
(3, 6, 1, 'instagram', 'https://www.instagram.com/p/DgkgvUdJPAW/', '2026-12-06 09:00:00'),
(4, 7, 1, 'instagram', 'https://www.instagram.com/p/DgaE_-5SbxN/', '2026-11-19 10:30:00'),
(5, 9, 1, 'instagram', 'https://www.instagram.com/p/DgplNBPpllI/', '2026-12-08 14:00:00'),
(6, 10, 1, 'instagram', 'https://www.instagram.com/p/Dggxj3VpMWJ/', '2026-12-04 10:00:00');
