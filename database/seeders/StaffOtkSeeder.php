<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class StaffOtkSeeder extends Seeder
{
    /**
     * Normalisasi nama (hapus gelar & tanda baca) untuk mendeteksi duplikat nama secara akurat.
     */
    private function normalizeName(string $name): string
    {
        $n = strtolower(trim($name));
        $n = preg_replace('/^(assoc\.?\s*prof\.?\s*|prof\.?\s*|dr\.?\s*|drs\.?\s*|ir\.?\s*|hj\.?\s*|h\.?\s*|ns\.?\s*|apt\.?\s*)+/i', '', $n);
        $parts = explode(',', $n);
        $n = $parts[0];
        $n = preg_replace('/\b(s\.?kom|m\.?kom|s\.?tr\.?kom|s\.?e|m\.?m|s\.?t|m\.?t|m\.?mt|s\.?si|m\.?si|s\.?km|m\.?km|s\.?kl|m\.?kl|m\.?kkk|s\.?h|m\.?h|m\.?ak|s\.?ak|s\.?ip|s\.?hum|s\.?kes|s\.?m|s\.?pd|m\.?pd\.?t?|m\.?kes|m\.?ti|m\.?i\.?kom|s\.?sos|s\.?st|s\.?farm|am\.?kep|ph\.?d|ipm|ipu|asca|ak|a\.?md\.?\s*\w*)\b\.?/i', '', $n);
        $n = preg_replace('/[^a-z\s]/', ' ', $n);
        $n = preg_replace('/\s+/', ' ', trim($n));

        return $n;
    }

    public function run(): void
    {
        $defaultPassword = Hash::make('ubahsaya');

        // Cari role default non-admin yang tersedia (dijamin tidak null)
        $defaultRoleId = Role::whereIn('nama_role', ['TATA USAHA REKTORAT', 'Tata Usaha Rektorat', 'STAFF', 'Staff', 'PEGAWAI', 'Pegawai', 'STAFF BAAK'])
            ->value('id')
            ?? Role::where('nama_role', 'NOT LIKE', '%SUPER%')
                ->where('nama_role', 'NOT LIKE', '%ADMIN%')
                ->where('nama_role', 'NOT LIKE', '%MAHASISWA%')
                ->value('id')
            ?? Role::value('id')
            ?? Role::firstOrCreate(['nama_role' => 'Staff'])->id;

        // Kumpulkan user yang sudah ada berdasarkan email & nama ternormalisasi
        $existingUsers = User::all(['id', 'name', 'email']);
        $existingByEmail = [];
        $existingByName = [];

        foreach ($existingUsers as $u) {
            $eKey = strtolower(trim((string) $u->email));
            if ($eKey !== '') {
                $existingByEmail[$eKey] = $u;
            }
            $nKey = $this->normalizeName((string) $u->name);
            if ($nKey !== '') {
                $existingByName[$nKey] = $u;
            }
        }

        $staffList = array (
  0 => 
  array (
    'name' => 'Leni Utami, S.Si., M.KM',
    'email' => 'leni.utami@uis.ac.id',
    'jabatan' => 'KA. BIRO ADMINISTRASI AKADEMIK KEMAHASISWAAN (BAAK)',
    'homebase' => 'BAAK (Biro Administrasi Akademik dan Kemahasiswaan)',
    'kategori' => 'Tendik',
  ),
  1 => 
  array (
    'name' => 'M. Fadli Luran, SE., MM',
    'email' => 'fadli@uis.ac.id',
    'jabatan' => 'A. KABID. AKADEMIK',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  2 => 
  array (
    'name' => 'Andi Amin Suryawan, S.E',
    'email' => 'andi.fariz@uis.ac.id',
    'jabatan' => 'STAFF AKADEMIK FAKULTAS EKONOMI DAN BISNIS',
    'homebase' => 'Fakultas Ekonomi dan Bisnis (FEB)',
    'kategori' => 'Tendik',
  ),
  3 => 
  array (
    'name' => 'Muhammad Albar, S.Kom',
    'email' => 'albar@uis.ac.id',
    'jabatan' => 'STAFF AKADEMIK FAKULTAS SAINS DAN TEKNOLOGI',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Tendik',
  ),
  4 => 
  array (
    'name' => 'Juhanda Kartika Wijaya, S.KL., M.KM',
    'email' => 'juhanda@uis.ac.id',
    'jabatan' => 'STAFF AKADEMIK FAKULTAS ILMU KESEHATAN',
    'homebase' => 'Fakultas Ilmu Kesehatan (FIKES)',
    'kategori' => 'Tendik',
  ),
  5 => 
  array (
    'name' => 'Adnan SE. MM',
    'email' => 'adnan@uis.ac.id',
    'jabatan' => 'B. KABID. ADMINISTRASI DAN LAYANAN KEMAHASISWAAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  6 => 
  array (
    'name' => 'Maeta Nila Sari, S.M',
    'email' => 'metanilasari@uis.ac.id',
    'jabatan' => 'STAFF - SUPPORT LAYANAN NILAI DAN PERKULIAHAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  7 => 
  array (
    'name' => 'Andi Ricky Hamur, SE',
    'email' => 'andi.ricky@uis.ac.id',
    'jabatan' => 'STAFF - SUPPORT LAYANAN IJAZAH',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  8 => 
  array (
    'name' => 'Hasan Husein, S.IP',
    'email' => 'hasan.husen@uis.ac.id',
    'jabatan' => 'KEPALA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  9 => 
  array (
    'name' => 'Fitra Ayu Kusuma, S.hum',
    'email' => 'fitra.ayu@uis.ac.id',
    'jabatan' => 'PUSTAKAWAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  10 => 
  array (
    'name' => 'nishfu nurbayanti',
    'email' => 'nishfu@uis.ac.id',
    'jabatan' => 'PUSTAKAWAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  11 => 
  array (
    'name' => 'Andi Nurman Teguh, S.e',
    'email' => 'andi.nurman@uis.ac.id',
    'jabatan' => 'PUSTAKAWAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  12 => 
  array (
    'name' => 'Maisyita Risma Suryani, S.KL',
    'email' => 'maisyita.risma@uis.ac.id',
    'jabatan' => 'A. KABID. KEUANGAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  13 => 
  array (
    'name' => 'Andi Saidah, SE. MM',
    'email' => 'andi.saidah@uis.ac.id',
    'jabatan' => 'KASIR REKTORAT',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  14 => 
  array (
    'name' => 'Shinta Wahyuni, SE. MM',
    'email' => 'shinta.wahyuni@uis.ac.id',
    'jabatan' => 'STAFF KEUANGAN FAKULTAS EKONOMI DAN BISNIS',
    'homebase' => 'Fakultas Ekonomi dan Bisnis (FEB)',
    'kategori' => 'Tendik',
  ),
  15 => 
  array (
    'name' => 'Zhalfa Putri Elisa, SE., MM',
    'email' => 'zhalfa.putri@uis.ac.id',
    'jabatan' => 'STAFF KEUANGAN FAKULTAS EKONOMI DAN BISNIS',
    'homebase' => 'Fakultas Ekonomi dan Bisnis (FEB)',
    'kategori' => 'Tendik',
  ),
  16 => 
  array (
    'name' => 'Andi Humaimah, S.Kes',
    'email' => 'umi@uis.ac.id',
    'jabatan' => 'STAFF KEUANGAN FAKULTAS SAINS DAN TEKNOLOGI',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Tendik',
  ),
  17 => 
  array (
    'name' => 'Maisarah Pertiwi, SM',
    'email' => 'maisarah@uis.ac.id',
    'jabatan' => 'STAFF KEUANGAN FAKULTAS SAINS DAN TEKNOLOGI',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Tendik',
  ),
  18 => 
  array (
    'name' => 'Andi Aulia Vitrizky, Amd.Ak',
    'email' => 'vitrizky@uis.ac.id',
    'jabatan' => 'STAFF KEUANGAN FAKULTAS ILMU KESEHATAN',
    'homebase' => 'Fakultas Ilmu Kesehatan (FIKES)',
    'kategori' => 'Tendik',
  ),
  19 => 
  array (
    'name' => 'Salsabila Rivania, S.Ak',
    'email' => 'salsabilarivania@uis.ac.id',
    'jabatan' => 'STAFF KEUANGAN FAKULTAS ILMU KESEHATAN',
    'homebase' => 'Fakultas Ilmu Kesehatan (FIKES)',
    'kategori' => 'Tendik',
  ),
  20 => 
  array (
    'name' => 'Nurmayunita, SE., MM',
    'email' => 'nurmayunita@uis.ac.id',
    'jabatan' => 'B. KABID. SDM DAN UMUM',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  21 => 
  array (
    'name' => 'Ishak, SE. MM',
    'email' => 'ishak@uis.ac.id',
    'jabatan' => 'OPERATOR SDM',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  22 => 
  array (
    'name' => 'Rosalina, SE',
    'email' => 'rosalina@uis.ac.id',
    'jabatan' => 'STAFF KEPEGAWAIAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  23 => 
  array (
    'name' => 'dr. Andi Khairunnisa',
    'email' => 'andi.khairunnisa@uis.ac.id',
    'jabatan' => 'C. KABID.SARANA DAN PRASARANA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  24 => 
  array (
    'name' => 'Choirul Anam, S.Kom',
    'email' => 'choirulanam@uis.ac.id',
    'jabatan' => 'ADMIN UMUM SARPRAS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  25 => 
  array (
    'name' => 'Apriyadi, S.M',
    'email' => 'apriyadi@uis.ac.id',
    'jabatan' => 'STAFF SARPRAS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  26 => 
  array (
    'name' => 'Andi Taher, SE., MM',
    'email' => 'taher@uis.ac.id',
    'jabatan' => 'STAFF SARPRAS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  27 => 
  array (
    'name' => 'Andi Awaluddin. S.Kom',
    'email' => 'andi.awal@uis.ac.id',
    'jabatan' => 'D. TATA USAHA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  28 => 
  array (
    'name' => 'Dr. Muhammad Ropianto., M.Kom',
    'email' => 'ropianto@uis.ac.id',
    'jabatan' => 'KEPALA LPTI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  29 => 
  array (
    'name' => 'Andi Muammar, S.Kom, M.Ti',
    'email' => 'andi.muamar@uis.ac.id',
    'jabatan' => 'DIVISI PENGEMBANGAN SISTEM INFORMASI DAN APLIKASI - ICT BAUK',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Tendik',
  ),
  30 => 
  array (
    'name' => 'Dicky Ashrul Ibrahim, S.Kom',
    'email' => 'dicky@uis.ac.id',
    'jabatan' => 'DIVISI INFRASTRUKTUR, JARINGAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  31 => 
  array (
    'name' => 'Dimas Pradipto, S.Kom., M.Kom',
    'email' => 'dimas@uis.ac.id',
    'jabatan' => 'PROGRAMMER',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  32 => 
  array (
    'name' => 'Rusdiyanto, S.Kom',
    'email' => 'rusdi@uis.ac.id',
    'jabatan' => 'STAFF LAYANAN TROUBLESHOOTING',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  33 => 
  array (
    'name' => 'Dr. Herdianti, SKM., M.Kes',
    'email' => 'herdianti@uis.ac.id',
    'jabatan' => 'KA. BIRO KEMAHASISWAAN, ALUMNI, KERJASAMA, PERENCANAAN DAN PENGEMBANGA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  34 => 
  array (
    'name' => 'Andi Akbar, SE., MM',
    'email' => 'andiakbar@uis.ac.id',
    'jabatan' => 'A KABID. HUMAS DAN PUBLIKASI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  35 => 
  array (
    'name' => 'Nopan Aswandi, S.Kom, M.Kom',
    'email' => 'novan@uis.ac.id',
    'jabatan' => 'STAFF DOKUMENTASI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  36 => 
  array (
    'name' => 'Raga Prasandi., SE',
    'email' => 'ragaprasandi@uis.ac.id',
    'jabatan' => 'STAFF HUMAS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  37 => 
  array (
    'name' => 'Taslimahudin, S.Sos., M.I.Kom',
    'email' => 'taslimahudin@gmail.com',
    'jabatan' => 'STAFF WEBSITE',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  38 => 
  array (
    'name' => 'Amirullah, S.Kom., MM',
    'email' => 'amirullah@uis.ac.id',
    'jabatan' => 'B. KABID. KERJASAMA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  39 => 
  array (
    'name' => 'Agus Sutiandi, A.Md. Ak',
    'email' => 'agus.s@uis.ac.id',
    'jabatan' => 'B. KABID. KERJASAMA - INTERNASIONAL',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  40 => 
  array (
    'name' => 'Andi Ruslan, Se., M.m',
    'email' => 'andi.ruslan@uis.ac.id',
    'jabatan' => 'STAFF KERJASAMA - NASIONAL',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  41 => 
  array (
    'name' => 'Marda Lisa, S.Ak',
    'email' => 'mardalisa@uis.ac.id',
    'jabatan' => 'STAFF KERJASAMA - NASIONAL',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  42 => 
  array (
    'name' => 'Dr. Ir. Abdul Rohmad Basar, M.Kom',
    'email' => 'basar@uis.ac.id',
    'jabatan' => 'C. KABID. KEMAHASISWAAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  43 => 
  array (
    'name' => 'Rasmin Nur Jading.S.KM.,M.Kes',
    'email' => 'rasmin@uis.ac.id',
    'jabatan' => 'STAFF KEMAHASISWAAN - KIP',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  44 => 
  array (
    'name' => 'Andi Mahdi Syahraini, S.M',
    'email' => 'andimahdi1991@uis.ac.id',
    'jabatan' => 'STAFF KEMAHASISWAAN - PRESTASI OLAH RAGA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  45 => 
  array (
    'name' => 'Azmil Fauzi Fariska, SH., MH',
    'email' => 'azmil@uis.ac.id',
    'jabatan' => 'STAFF KEMAHASISWAAN - PRESTASI SENI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  46 => 
  array (
    'name' => 'Dr. Ahmadi, S.KM., M.K',
    'email' => 'ahmadi@uis.ac.id',
    'jabatan' => 'D. KABID. PUSAT KARIR, ALUMNI DAN KEWIRAUSAHAAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  47 => 
  array (
    'name' => 'Lailatul Qadry S.Kom',
    'email' => 'lailatulqadry@uis.ac.id',
    'jabatan' => 'STAFF PUSAT KARIR, ALUMNI DAN KEWIRAUSAHAAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  48 => 
  array (
    'name' => 'Agus Suryadi, S.Kom., M.Kom',
    'email' => 'agussuryadi@uis.ac.id',
    'jabatan' => 'E. KABID. PERENCANAAN DAN PENGEMBANGAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  49 => 
  array (
    'name' => 'Dr. Ice Irawati, S.K.M., M.Kes',
    'email' => 'ice.irawati@uis.ac.id',
    'jabatan' => 'KA. LPPM',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  50 => 
  array (
    'name' => 'Yandra Rivaldo, SE., MM',
    'email' => 'yandraa.rivaldo@gmail.com',
    'jabatan' => 'KABID. PENELITIAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  51 => 
  array (
    'name' => 'Ir. Khoerun Nisa Safitri, S.T., M.T',
    'email' => 'khoerunnisas@uis.ac.id',
    'jabatan' => 'KABID. PENGABDIAN KEPADA MASYARAKAT',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  52 => 
  array (
    'name' => 'Marlina Umar, S.Kom',
    'email' => 'marlina.umar@uis.ac.id',
    'jabatan' => 'STAFF ADMINITRASI PENELITIAN DAN PENGABDIAN KEPADA MASYARAKAT',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  53 => 
  array (
    'name' => 'Nanda Jarti, S.Kom, M.Kom.',
    'email' => 'nanda@uis.ac.id',
    'jabatan' => 'KABID. HAKI DAN PUBLIKASI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  54 => 
  array (
    'name' => 'Roni Saputra, M.Si',
    'email' => 'roni@uis.ac.id',
    'jabatan' => 'KA. LPMI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  55 => 
  array (
    'name' => 'Dr. Novi Hendri Adi, S.Pd., M.Pd.T',
    'email' => 'novihendriadi@uis.ac.id',
    'jabatan' => 'KABID. PENGEMBANGAN SPMI DAN SDM SPMI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  56 => 
  array (
    'name' => 'Ir. Indah Kusuma Dewi, M.Kom',
    'email' => 'indah.kusuma@uis.ac.id',
    'jabatan' => 'KABID. SOSIALISASI SPMI DAN KERJASAMA SPMI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  57 => 
  array (
    'name' => 'Chinta Yolanda Sari, S.KM., M.KM',
    'email' => 'chinta@uis.ac.id',
    'jabatan' => 'KABID. AKREDITASI DAN DOKUMENTASI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  58 => 
  array (
    'name' => 'Wan Intan Parisma, S.ST., M.KM',
    'email' => 'wanintan@uis.ac.id',
    'jabatan' => 'KABID. EVALUASI DAN AUDIT MUTU',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  59 => 
  array (
    'name' => 'Dr. Sabri, SE., M.',
    'email' => 'sabri@uis.ac.id',
    'jabatan' => 'DEKAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  60 => 
  array (
    'name' => 'Dr. Mulyadi SE., MM',
    'email' => 'mulyadi@uis.ac.id',
    'jabatan' => 'WAKIL DEKAN I ( Akademik, Kemahasiswaan dan Pusat Karir )',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  61 => 
  array (
    'name' => 'Dr. Ita Mustika, SE., M.Ak',
    'email' => 'ita@uis.ac.id',
    'jabatan' => 'WAKIL DEKAN II ( Administrasi dan SDM)',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  62 => 
  array (
    'name' => 'Septa Diana Nabella, SE., MM',
    'email' => 'septa@uis.ac.id',
    'jabatan' => 'KETUA PROGRAM STUDI S1 MANAJEMEN',
    'homebase' => 'Fakultas Ekonomi dan Bisnis (FEB)',
    'kategori' => 'Dosen',
  ),
  63 => 
  array (
    'name' => 'Ina Kurniati, SE. MM',
    'email' => 'inakurniati@uis.ac.id',
    'jabatan' => 'SEKRETARIS PRODI S1 MANAJEMEN',
    'homebase' => 'Fakultas Ekonomi dan Bisnis (FEB)',
    'kategori' => 'Dosen',
  ),
  64 => 
  array (
    'name' => 'Maya Richmawati, SE., M.Ak',
    'email' => 'maya@uis.ac.id',
    'jabatan' => 'KETUA PROGRAM STUDI S1 AKUNTANSI',
    'homebase' => 'Fakultas Ekonomi dan Bisnis (FEB)',
    'kategori' => 'Dosen',
  ),
  65 => 
  array (
    'name' => 'Khadijah, SE. M.Ak',
    'email' => 'khadijah_mak@uis.ac.id',
    'jabatan' => 'SEKRETARIS PRODI S1 AKUNTANSI',
    'homebase' => 'Fakultas Ekonomi dan Bisnis (FEB)',
    'kategori' => 'Dosen',
  ),
  66 => 
  array (
    'name' => 'Dr. Hendri Herman, SE., M.Si',
    'email' => 'hendri.herman@uis.ac.id',
    'jabatan' => 'KETUA PROGRAM STUDI PASCASARJANA MAGISTER MANAJEMEN',
    'homebase' => 'Fakultas Ekonomi dan Bisnis (FEB)',
    'kategori' => 'Dosen',
  ),
  67 => 
  array (
    'name' => 'Dr. Suhardi, S.e., M.m',
    'email' => 'suhardi@uis.ac.id',
    'jabatan' => 'SEKRETARIS PRODI PASCASARJANA MAGISTER MANAJEMEN',
    'homebase' => 'Fakultas Ekonomi dan Bisnis (FEB)',
    'kategori' => 'Dosen',
  ),
  68 => 
  array (
    'name' => 'Dr. Andika Prasetya Nugraha, SE., M.M',
    'email' => 'andika@uis.ac.id',
    'jabatan' => 'UPMI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  69 => 
  array (
    'name' => 'Dr. Hj. Dewi Permasari, SE., MM',
    'email' => 'dewi.permata.sari@uis.ac.id',
    'jabatan' => 'UPPM',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  70 => 
  array (
    'name' => 'Muhammad Gunawan, S.kl.,mm',
    'email' => 'muhammad.gunawan@uis.ac.id',
    'jabatan' => 'TATA USAHA SARJANA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  71 => 
  array (
    'name' => 'Rahman Syaputra, S.Sos., M.Si',
    'email' => 'rahman@uis.ac.id',
    'jabatan' => 'ATA USAHA PASCASARJANA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  72 => 
  array (
    'name' => 'M. Firnanda, S.Kom',
    'email' => 'mohammad.firnanda@uis.ac.id',
    'jabatan' => 'HUMAS DAN PUBLIKASI WEB',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  73 => 
  array (
    'name' => 'Ir. Sanusi, S.T., M.Eng., Ph.D., IPM',
    'email' => 'sanusi@uis.ac.id',
    'jabatan' => 'DEKAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  74 => 
  array (
    'name' => 'Dr. Okta Veza, S.Kom., M.Kom',
    'email' => 'okta@uis.ac.id',
    'jabatan' => 'WAKIL DEKAN I ( Akademik, Kemahasiswaan dan Pusat Karir )',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  75 => 
  array (
    'name' => 'Andi Hepy Susanti, SE., MM',
    'email' => 'hepy@uis.ac.id',
    'jabatan' => 'WAKIL DEKAN II ( Administrasi dan SDM)',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  76 => 
  array (
    'name' => 'Ir. Herman, ST., MT.',
    'email' => 'herman@uis.ac.id',
    'jabatan' => 'KETUA PROGRAM STUDI TEKNIK INDUSTRI',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Dosen',
  ),
  77 => 
  array (
    'name' => 'Riski Prakasa Hasibuan, S.T., M.T',
    'email' => 'rizki.ph@uis.ac.id',
    'jabatan' => 'SEKRETARIS PROGRAM STUDI TEKNIK INDUSTRI',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Dosen',
  ),
  78 => 
  array (
    'name' => 'Dr. Army Trilidia Devega, S.Kom., M.Pd.T',
    'email' => 'army@uis.ac.id',
    'jabatan' => 'KETUA PROGRAM STUDI TEKNIK INFORMATIKA DAN PRODI SISTEM INFORMASI',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Dosen',
  ),
  79 => 
  array (
    'name' => 'Atman Lucky Fernandes, M.Kom.',
    'email' => 'atmanluckyf@uis.ac.id',
    'jabatan' => 'SEKRETARIS PROGRAM STUDI TEKNIK INFORMATIKA DAN PRODI SISTEM INFORMASI',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Dosen',
  ),
  80 => 
  array (
    'name' => 'Dr. Albertus L.S., ST., M.MT., IPM.',
    'email' => 'abyan@uis.ac.id',
    'jabatan' => 'KETUA PROGRAM STUDI TEKNIK LOGISTIK DAN PERKAPALAN',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Dosen',
  ),
  81 => 
  array (
    'name' => 'Amelia Rachmi Nasution, ST., M.T',
    'email' => 'amelia@uis.ac.id',
    'jabatan' => 'SEKRETARIS PROGRAM STUDI TEKNIK LOGISTIK DAN PERKAPALAN',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Dosen',
  ),
  82 => 
  array (
    'name' => 'M. Ansar, SE, MM',
    'email' => 'ansar@uis.ac.id',
    'jabatan' => 'TATA USAHA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  83 => 
  array (
    'name' => 'Afrina, S.Kom., M.SI',
    'email' => 'afrina@uis.ac.id',
    'jabatan' => 'UPMI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  84 => 
  array (
    'name' => 'Ir. Ery Sugito, ST., MT., ASCA',
    'email' => 'ery@uis.ac.id',
    'jabatan' => 'KA. UPPM',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  85 => 
  array (
    'name' => 'Nofri Yudi, S.Kom., M.Kom.',
    'email' => 'nofri.yudi@uis.ac.id',
    'jabatan' => 'STAFF UPPM',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  86 => 
  array (
    'name' => 'Lutfia, ST., M.T',
    'email' => 'lutfia@uis.ac.id',
    'jabatan' => 'KA. LABORATORIUM FAKULTAS  SAINS DAN TEKNOLOGI',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Tendik',
  ),
  87 => 
  array (
    'name' => 'M. Isra Nur Abdullah Yuzul, ST',
    'email' => 'yuzul@uis.ac.id',
    'jabatan' => 'STAFF LABOR TEKNIK INDUSTRI',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Tendik',
  ),
  88 => 
  array (
    'name' => 'Mardinur, S.Kom',
    'email' => 'mardinur@uis.ac.id',
    'jabatan' => 'STAFF LABOR TEKNIK KOMPUTER',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  89 => 
  array (
    'name' => 'Mutiara Ayu Mawaddah, S.Kom',
    'email' => 'mutiaraayu@uis.ac.id',
    'jabatan' => 'KA. HUMAS DAN PUBLIKASI FT',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  90 => 
  array (
    'name' => 'Andi Amin Amirul Mukminin, M.Kom',
    'email' => 'andi.amin@uis.ac.id',
    'jabatan' => 'STAFF HUMAS DAN PUBLIKASI FST',
    'homebase' => 'Fakultas Sains dan Teknologi (FST)',
    'kategori' => 'Tendik',
  ),
  91 => 
  array (
    'name' => 'Dr. Hengky Oktarizal, S.KM., M.KM',
    'email' => 'hengky.oktarizal@uis.ac.id',
    'jabatan' => 'DEKAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  92 => 
  array (
    'name' => 'dr. Hj. Elsusi Martha, M.KM',
    'email' => 'elsusi@uis.ac.id',
    'jabatan' => 'WAKIL DEKAN I ( Akademik, Kemahasiswaan dan Pusat Karir )',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  93 => 
  array (
    'name' => 'Rizqi Ulla Amaliah, SKM., M.KKK',
    'email' => 'rizqi.ulla@uis.ac.id',
    'jabatan' => 'WAKIL DEKAN II ( Administrasi dan SDM)',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  94 => 
  array (
    'name' => 'Trisna Dewita, SKM., M.Kes',
    'email' => 'trisna.dewita@uis.ac.id',
    'jabatan' => 'KETUA PROGRAM STUDI K3',
    'homebase' => 'Fakultas Ilmu Kesehatan (FIKES)',
    'kategori' => 'Dosen',
  ),
  95 => 
  array (
    'name' => 'Trisna Jayati, MKM',
    'email' => 'trisna.jayati@uis.ac.id',
    'jabatan' => 'SEKRETARIS PRODI K3',
    'homebase' => 'Fakultas Ilmu Kesehatan (FIKES)',
    'kategori' => 'Dosen',
  ),
  96 => 
  array (
    'name' => 'M. Kafit, SKM., M.Kes',
    'email' => 'muhammad.kafit@uis.ac.id',
    'jabatan' => 'KETUA PROGRAM STUDI KESLING',
    'homebase' => 'Fakultas Ilmu Kesehatan (FIKES)',
    'kategori' => 'Dosen',
  ),
  97 => 
  array (
    'name' => 'Alhafez Husein, SKM., M.KL',
    'email' => 'hafez@uis.ac.id',
    'jabatan' => 'SEKRETARIS PRODI KESLING',
    'homebase' => 'Fakultas Ilmu Kesehatan (FIKES)',
    'kategori' => 'Dosen',
  ),
  98 => 
  array (
    'name' => 'Novela Sari, S.KM., M.Kes',
    'email' => 'novela.sari@uis.ac.id',
    'jabatan' => 'UPMI',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  99 => 
  array (
    'name' => 'Fajar, SKM., M.Kes',
    'email' => 'fajar@uis.ac.id',
    'jabatan' => 'GKM',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  100 => 
  array (
    'name' => 'Anita Pramawati, S.KM., M.Si.',
    'email' => 'anita.pramawati@uis.ac.id',
    'jabatan' => 'UPPM',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  101 => 
  array (
    'name' => 'Jamal, S.KL., M.KM',
    'email' => 'jamal@uis.ac.id',
    'jabatan' => 'LABORAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  102 => 
  array (
    'name' => 'Perawaty Selfia Nasution, S.KL',
    'email' => 'perawati.selfia@uis.ac.id',
    'jabatan' => 'TATA USAHA',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  103 => 
  array (
    'name' => 'Ujang Amir Hamzah, S.Tr.Kom',
    'email' => 'ujang@uis.ac.id',
    'jabatan' => 'HUMAS DAN PUBLIKASI WEB',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  104 => 
  array (
    'name' => 'Dr. Ir. Larisang, S.T., MT., IPU',
    'email' => 'larisang@uis.ac.id',
    'jabatan' => 'REKTOR',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  105 => 
  array (
    'name' => 'Dr. Fitri Sari Dewi, S.KM., M.KKK',
    'email' => 'fitri.sari@uis.ac.id',
    'jabatan' => 'WAKIL REKTOR I',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  106 => 
  array (
    'name' => 'Dr. Andi Auliya Ramadhany, SE., M.Ak',
    'email' => 'andi.auliya@uis.ac.id',
    'jabatan' => 'WAKIL REKTOR II',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  107 => 
  array (
    'name' => 'Dr. Sumardin, SE., M.Si',
    'email' => 'sumardin@uis.ac.id',
    'jabatan' => 'WAKIL REKTOR III',
    'homebase' => 'Rektorat',
    'kategori' => 'Dosen',
  ),
  108 => 
  array (
    'name' => 'Andi Hidayatul Fadlilah, SE, M.Si, AK',
    'email' => 'andihidaya@uis.ac.id',
    'jabatan' => 'KA. BIRO ADMINISTRASI UMUM DAN KEUANGAN',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  109 => 
  array (
    'name' => 'Deza Zalia Permata Dewi, S.Pd., M.Pd., MM',
    'email' => 'deza.zalia@uis.ac.id',
    'jabatan' => 'Staff / Pimpinan UIS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  110 => 
  array (
    'name' => 'M. Tarmizi, SE., MM',
    'email' => 'tarmizi@uis.ac.id',
    'jabatan' => 'Staff / Pimpinan UIS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  111 => 
  array (
    'name' => 'Dr. Ir. Hanafi, S.Kom., M.Kom',
    'email' => 'hanafi@uis.ac.id',
    'jabatan' => 'Staff / Pimpinan UIS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  112 => 
  array (
    'name' => 'Drs. Dasman Johan, M.Pd.T',
    'email' => 'dasman.johan@uis.ac.id',
    'jabatan' => 'Staff / Pimpinan UIS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  113 => 
  array (
    'name' => 'Andi Suriyanti, S.Farm',
    'email' => 'andisuhriyanti@uis.ac.id',
    'jabatan' => 'Staff / Pimpinan UIS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  114 => 
  array (
    'name' => 'Yusro Zamilatussyifa Siregar, SE',
    'email' => 'syifa@uis.ac.id',
    'jabatan' => 'Staff / Pimpinan UIS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  115 => 
  array (
    'name' => 'Habib Armanda, S.Kom',
    'email' => 'habib@uis.ac.id',
    'jabatan' => 'Staff / Pimpinan UIS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  116 => 
  array (
    'name' => 'Megawati hitajulu, AM.Kep',
    'email' => 'sabitaanan0612@gmail.com',
    'jabatan' => 'Staff / Pimpinan UIS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
  117 => 
  array (
    'name' => 'Andi Hawa',
    'email' => 'ahawanas77@gmail.com',
    'jabatan' => 'Staff / Pimpinan UIS',
    'homebase' => 'Rektorat',
    'kategori' => 'Tendik',
  ),
);

        $usersInserted = 0;
        $usersSkipped = 0;
        $pegawaisInserted = 0;
        $hasKategori = Schema::hasColumn('pegawais', 'kategori');
        $hasNip = Schema::hasColumn('pegawais', 'nip');
        $hasNuptk = Schema::hasColumn('pegawais', 'nuptk');

        foreach ($staffList as $item) {
            $emailKey = strtolower(trim($item['email']));
            $nameKey = $this->normalizeName($item['name']);

            // Cek apakah user sudah ada di sistem (berdasarkan email atau nama)
            $user = $existingByEmail[$emailKey] ?? ($nameKey !== '' ? ($existingByName[$nameKey] ?? null) : null);

            if ($user) {
                $usersSkipped++;
            } else {
                $user = User::create([
                    'name' => $item['name'],
                    'email' => $emailKey,
                    'password' => $defaultPassword,
                    'role_id' => $defaultRoleId,
                    'is_active' => true,
                ]);

                $existingByEmail[$emailKey] = $user;
                if ($nameKey !== '') {
                    $existingByName[$nameKey] = $user;
                }
                $usersInserted++;
            }

            // Tetap buatkan data di tabel pegawais jika user tersebut belum terdaftar di pegawais
            if (Schema::hasTable('pegawais') && !Pegawai::where('users_id', $user->id)->exists()) {
                $pegawaiData = [
                    'users_id' => $user->id,
                    'nama_staff' => $user->name,
                    'jabatan' => $item['jabatan'] ?? 'Staff UIS',
                    'nidn' => null,
                    'nup' => null,
                    'homebase' => $item['homebase'] ?? 'Rektorat',
                ];
                if ($hasNip) {
                    $pegawaiData['nip'] = null;
                }
                if ($hasNuptk) {
                    $pegawaiData['nuptk'] = null;
                }
                if ($hasKategori) {
                    $pegawaiData['kategori'] = $item['kategori'] ?? 'Tendik';
                }

                Pegawai::create($pegawaiData);
                $pegawaisInserted++;
            }
        }

        if ($this->command) {
            $this->command->info("StaffOtkSeeder selesai: {$usersInserted} pengguna baru ditambahkan ({$usersSkipped} pengguna sudah ada & dilewati), {$pegawaisInserted} data pegawai baru ditambahkan.");
        }
    }
}