<?php

namespace App\Services;

class DocumentGeneratorService
{
    public function __construct(
        private readonly GroqApiService $groqApi
    ) {}

    public function generate(array $data): string
    {
        $prompt = $this->buildPrompt($data);
        return $this->groqApi->generate($prompt);
    }

    public function buildPrompt(array $data): string
    {
        $typeLabel   = $data['type'] === 'rpp' ? 'Rencana Pelaksanaan Pembelajaran (RPP)' : 'Modul Ajar';
        $subject     = $data['subject'];
        $grade       = $data['grade'];
        $topic       = $data['topic'];
        $time        = $data['time_allocation'];
        $model       = $data['learning_model'];
        $teacherName = $data['teacher_name'] ?? 'Guru';
        $schoolName  = $data['school_name']  ?? '-';
        $nip         = $data['nip']          ?? '-';

        if ($data['type'] === 'rpp') {
            return $this->buildRppPrompt(
                $typeLabel, $subject, $grade, $topic, $time, $model,
                $teacherName, $schoolName, $nip
            );
        }

        return $this->buildModulAjarPrompt(
            $typeLabel, $subject, $grade, $topic, $time, $model,
            $teacherName, $schoolName, $nip
        );
    }

    private function buildRppPrompt(
        string $typeLabel, string $subject, string $grade, string $topic,
        string $time, string $model, string $teacherName,
        string $schoolName, string $nip
    ): string {
        return <<<PROMPT
Buatkan dokumen {$typeLabel} yang lengkap, profesional, dan sesuai standar Kurikulum Merdeka untuk:

IDENTITAS DOKUMEN:
- Satuan Pendidikan : {$schoolName}
- Nama Guru         : {$teacherName}
- NIP               : {$nip}
- Mata Pelajaran    : {$subject}
- Kelas / Fase      : {$grade}
- Topik / Materi    : {$topic}
- Alokasi Waktu     : {$time}
- Model Pembelajaran: {$model}
- Kurikulum         : Kurikulum Merdeka

Hasilkan dokumen RPP LENGKAP dengan struktur WAJIB sebagai berikut (gunakan format teks terstruktur dengan heading dan subheading yang jelas):

## IDENTITAS RPP
(Isi semua data identitas di atas secara lengkap dalam format tabel atau daftar)

## CAPAIAN PEMBELAJARAN (CP)
(Tuliskan Capaian Pembelajaran yang relevan untuk mata pelajaran {$subject} sesuai {$grade} pada Kurikulum Merdeka)

## TUJUAN PEMBELAJARAN
(Minimal 3-5 tujuan pembelajaran yang spesifik, terukur, dan sesuai dengan topik {$topic}, gunakan format penomoran)

## PROFIL PELAJAR PANCASILA
(Sebutkan minimal 3 dimensi Profil Pelajar Pancasila yang relevan beserta deskripsi singkat keterkaitannya dengan pembelajaran)

## SARANA DAN PRASARANA
(Sebutkan media, alat, bahan, dan sumber belajar yang dibutuhkan)

## KEGIATAN PEMBELAJARAN
Gunakan model pembelajaran {$model} dengan total alokasi waktu {$time}.

### Pendahuluan (15 menit)
(Langkah-langkah kegiatan pembuka: salam, doa, apersepsi, motivasi, penyampaian tujuan)

### Kegiatan Inti
(Langkah-langkah detail sesuai sintaks model {$model}. Deskripsikan setiap fase/tahap secara rinci dengan alokasi waktu masing-masing)

### Penutup (10 menit)
(Refleksi, kesimpulan, tindak lanjut, salam penutup)

## ASESMEN / PENILAIAN
### Asesmen Diagnostik
(Jenis asesmen, instrumen, dan teknik penilaian di awal pembelajaran)

### Asesmen Formatif
(Jenis asesmen, instrumen, dan teknik penilaian selama pembelajaran)

### Asesmen Sumatif
(Jenis asesmen dan rubrik penilaian)

## CATATAN / REFLEKSI GURU
(Kolom kosong untuk diisi guru setelah pembelajaran)

Pastikan dokumen ditulis dalam Bahasa Indonesia yang baku, formal, dan runtut. Jangan gunakan simbol atau karakter khusus yang tidak standar.
PROMPT;
    }

    private function buildModulAjarPrompt(
        string $typeLabel, string $subject, string $grade, string $topic,
        string $time, string $model, string $teacherName,
        string $schoolName, string $nip
    ): string {
        return <<<PROMPT
Buatkan dokumen {$typeLabel} yang lengkap, profesional, dan sesuai standar Kurikulum Merdeka untuk:

IDENTITAS DOKUMEN:
- Satuan Pendidikan : {$schoolName}
- Nama Guru         : {$teacherName}
- NIP               : {$nip}
- Mata Pelajaran    : {$subject}
- Kelas / Fase      : {$grade}
- Topik / Materi    : {$topic}
- Alokasi Waktu     : {$time}
- Model Pembelajaran: {$model}
- Kurikulum         : Kurikulum Merdeka

Hasilkan dokumen MODUL AJAR LENGKAP dengan struktur WAJIB sebagai berikut:

## INFORMASI UMUM

### Identitas Modul
(Isi semua data identitas di atas secara lengkap)

### Kompetensi Awal
(Pengetahuan dan keterampilan prasyarat yang harus dimiliki peserta didik sebelum mempelajari modul ini)

### Profil Pelajar Pancasila
(Sebutkan minimal 3 dimensi yang akan dikembangkan beserta indikatornya)

### Sarana dan Prasarana
(Media pembelajaran, alat, bahan, dan sumber belajar yang diperlukan)

### Target Peserta Didik
(Deskripsi karakteristik peserta didik yang dituju: reguler/tipikal, peserta didik dengan hambatan, atau cerdas berbakat)

### Model Pembelajaran
(Jelaskan model {$model} dan alasan pemilihan model ini untuk topik {$topic})

## KOMPONEN INTI

### Tujuan Pembelajaran
(Minimal 4-6 tujuan pembelajaran yang terukur menggunakan kata kerja operasional Bloom)

### Pemahaman Bermakna
(Manfaat nyata mempelajari topik ini dalam kehidupan sehari-hari peserta didik)

### Pertanyaan Pemantik
(3-5 pertanyaan yang memancing rasa ingin tahu dan berpikir kritis peserta didik)

### Persiapan Pembelajaran
(Langkah persiapan yang dilakukan guru sebelum kegiatan pembelajaran)

### Kegiatan Pembelajaran
(Jabarkan secara detail kegiatan pembelajaran menggunakan sintaks model {$model} dengan alokasi waktu {$time})

#### Pertemuan 1 (atau sesuaikan dengan alokasi waktu)

##### Pendahuluan
(Langkah pembuka yang rinci)

##### Kegiatan Inti
(Langkah inti yang sangat detail sesuai fase-fase dalam {$model})

##### Penutup
(Langkah penutup, refleksi, dan tindak lanjut)

## ASESMEN

### Asesmen Diagnostik
(Pertanyaan atau instrumen untuk mengetahui kondisi awal peserta didik)

### Asesmen Formatif
(Teknik, instrumen, dan rubrik penilaian selama proses pembelajaran)

### Asesmen Sumatif
(Soal evaluasi akhir, minimal 5 soal esai atau 10 soal pilihan ganda beserta kunci jawaban dan pedoman penskoran)

## PENGAYAAN DAN REMIDIAL

### Kegiatan Pengayaan
(Aktivitas tambahan untuk peserta didik yang telah mencapai tujuan pembelajaran)

### Kegiatan Remidial
(Program remidial untuk peserta didik yang belum mencapai tujuan pembelajaran)

## REFLEKSI

### Refleksi Peserta Didik
(Pertanyaan refleksi untuk peserta didik)

### Refleksi Guru
(Pertanyaan refleksi untuk guru setelah mengajar)

## LAMPIRAN

### Lembar Kerja Peserta Didik (LKPD)
(Buat 1 LKPD sederhana yang relevan dengan topik {$topic})

### Bahan Bacaan Guru
(Ringkasan materi esensial tentang {$topic} untuk referensi guru)

### Glosarium
(Daftar istilah penting beserta definisinya)

Pastikan dokumen ditulis dalam Bahasa Indonesia yang baku, formal, dan komprehensif.
PROMPT;
    }
}
