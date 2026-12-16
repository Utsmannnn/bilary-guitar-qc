<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (QC & Pakar)
        // 1. Akun Pengguna (QC, Pakar, & Admin)
        DB::table('users')->insert([
            [
                'name' => 'Tim QC Bilary',
                'email' => 'qc@bilaryguitar.com',
                'role' => 'qc',
                'password' => Hash::make('password123'),
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Master Luthier (Pakar)',
                'email' => 'pakar@bilaryguitar.com',
                'role' => 'pakar',
                'password' => Hash::make('password123'),
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Administrator Sistem',
                'email' => 'admin@bilaryguitar.com',
                'role' => 'admin',
                'password' => Hash::make('password123'),
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // 2. Data Kerusakan (P01 - P08)
        DB::table('kerusakan')->insert([
            [
                'kode' => 'P01',
                'nama' => 'High Fret (Ketinggian Fret Tidak Rata)',
                'kategori' => 'Perbaikan Mandiri',
                'sop_perbaikan' => "1. Tandai puncak fret yang menonjol menggunakan marker hitam khusus fretwork.\n2. Ketok perlahan menggunakan palu kuningan dengan alas fret press caul untuk memastikan kaki fret duduk rapat.\n3. Ratakan dengan leveling beam (amplas grit 600–800) secara memanjang hingga marker hilang, lalu bentuk ulang mahkota dengan crowning file.\n4. Poles fret dengan kertas amplas grit 1000, 1500, hingga 2000 dan pasta autosol hingga mencapai mirror finish.",
            ],
            [
                'kode' => 'P02',
                'nama' => 'Nut Slot Terlalu Dalam / Rendah',
                'kategori' => 'Perbaikan Mandiri',
                'sop_perbaikan' => "1. Kendurkan senar pada jalur nut yang terlalu dalam.\n2. Bersihkan alur slot nut dari debu.\n3. Isi celah dengan campuran serbuk tulang/baking soda dan lem super (CA glue) secukupnya.\n4. Kikir ulang kedalaman slot menggunakan nut slotting file sesuai ukuran gauge senar.",
            ],
            [
                'kode' => 'P03',
                'nama' => 'Kelengkungan Leher Abnormal (Back-Bow / Up-Bow)',
                'kategori' => 'Perbaikan Mandiri',
                'sop_perbaikan' => "1. Ukur celah relief leher pada fret ke-7 dengan feeler gauge (tekan fret 1 dan fret terakhir).\n2. Jika Back-Bow (terlalu cembung/ceper), putar kunci L truss rod berlawanan arah jarum jam (1/4 putaran).\n3. Jika Up-Bow (terlalu cekung/tinggi), putar kunci L truss rod searah jarum jam (1/4 putaran).\n4. Diamkan 15 menit agar kayu menyesuaikan tegangan lalu cek ulang tuning.",
            ],
            [
                'kode' => 'P04',
                'nama' => 'Cacat Finishing & Detailing Ringan (Surface Defect)',
                'kategori' => 'Perbaikan Mandiri',
                'sop_perbaikan' => "1. Lakukan wet sanding ringan menggunakan amplas air grit 2000 pada area kulit jeruk tipis.\n2. Aplikasikan kompon cair (swirl remover / rubbing compound) dengan mesin polisher atau pad mikrofiber.\n3. Bersihkan sisa kompon dan perapian garis tepi binding sebelum masuk rak display.",
            ],
            [
                'kode' => 'P05',
                'nama' => 'Neck Twisted (Leher Terpuntir / Melintir)',
                'kategori' => 'Retur Supplier',
                'sop_perbaikan' => "UNIT DITOLAK (REJECT): Cacat struktural kayu leher terpuntir tidak dapat diperbaiki dengan penyetelan standar. Dokumentasikan garis kelurusan fretboard dan ajukan klaim retur/tukar unit baru ke supplier.",
            ],
            [
                'kode' => 'P06',
                'nama' => 'Keretakan Dudukan Leher (Neck Pocket Crack)',
                'kategori' => 'Retur Supplier',
                'sop_perbaikan' => "UNIT DITOLAK (REJECT): Terdapat retakan struktural pada sambungan neck pocket yang berisiko mematahkan konstruksi gitar. Segera kemas ulang dan ajukan klaim garansi pabrik ke supplier.",
            ],
            [
                'kode' => 'P07',
                'nama' => 'Truss Rod Dol / Macet Total',
                'kategori' => 'Retur Supplier',
                'sop_perbaikan' => "UNIT DITOLAK (REJECT): Batang besi pengatur kelengkungan leher rusak/dol dari pabrik. Ajukan pengembalian unit (retur) ke supplier karena memerlukan pembongkaran fretboard total.",
            ],
            [
                'kode' => 'P08',
                'nama' => 'Cacat Cat & Finishing Berat (Major Paint Defect)',
                'kategori' => 'Retur Supplier',
                'sop_perbaikan' => "UNIT DITOLAK (REJECT): Cat terkelupas hingga kayu mentah atau lelehan cat tebal memerlukan proses pengecatan ulang (refinish) total yang tidak ekonomis. Ajukan retur ke supplier.",
            ],
        ]);

        // 3. Data Gejala (G01 - G15)
        DB::table('gejala')->insert([
            ['kode' => 'G01', 'nama' => 'Suara buzzing (senar bergetar mengenai fret) hanya muncul pada fret tertentu saat ditekan'],
            ['kode' => 'G02', 'nama' => 'Senar terbuka (open string) bergetar menabrak fret pertama saat dipetik tanpa ditekan'],
            ['kode' => 'G03', 'nama' => 'Jarak senar ke fret (action) terlalu ceper dan menimbulkan nada mati (dead note) di fret rendah (fret 1–3)'],
            ['kode' => 'G04', 'nama' => 'Jarak senar ke fret terlalu tinggi di area tengah leher (fret 7–12) sehingga tidak nyaman dimainkan'],
            ['kode' => 'G05', 'nama' => 'Alat fret rocker bergoyang (tidak menapak rata) saat diletakkan di atas 3 fret berurutan'],
            ['kode' => 'G06', 'nama' => 'Celah senar di fret pertama saat senar ditekan pada fret ketiga menunjukkan jarak 0 mm (menempel total)'],
            ['kode' => 'G07', 'nama' => 'Baut truss rod terasa longgar/berputar tanpa tahanan, atau macet keras dan tidak bisa diputar sama sekali'],
            ['kode' => 'G08', 'nama' => 'Garis kelurusan fretboard sisi senar 1 (treble) dan sisi senar 6 (bass) tidak sejajar/asimetris saat dibidik'],
            ['kode' => 'G09', 'nama' => 'Ketinggian action senar bass dan treble berbeda sangat jauh secara tidak wajar dan tidak bisa diimbangi setelan saddle'],
            ['kode' => 'G10', 'nama' => 'Terdapat garis retakan pada sudut pertemuan bodi dan sambungan leher (neck joint / neck pocket)'],
            ['kode' => 'G11', 'nama' => 'Permukaan cat bodi terasa kasar, bergelombang, atau menyerupai tekstur kulit jeruk (orange peel)'],
            ['kode' => 'G12', 'nama' => 'Terdapat goresan halus (swirl marks) atau sisa kabut kompon yang belum tuntas di permukaan bodi'],
            ['kode' => 'G13', 'nama' => 'Garis tepian binding atau sambungan cat (bevel edge) tidak rapi, bergerigi, atau terdapat cat yang meluber'],
            ['kode' => 'G14', 'nama' => 'Cat bodi terkelupas (paint chip/peeling) hingga mengekspos kayu mentah, atau retak seribu parah bawaan pabrik'],
            ['kode' => 'G15', 'nama' => 'Terdapat lelehan cat tebal (paint run/sagging) yang mengeras di sudut bodi gitar'],
        ]);

        // 4. Data Aturan & Bobot Pakar (R01 - R15)
        DB::table('aturan')->insert([
            ['kode_rule' => 'R01', 'kode_kerusakan' => 'P01', 'kode_gejala' => 'G01', 'cf_pakar' => 0.80],
            ['kode_rule' => 'R02', 'kode_kerusakan' => 'P01', 'kode_gejala' => 'G05', 'cf_pakar' => 0.85],
            ['kode_rule' => 'R03', 'kode_kerusakan' => 'P02', 'kode_gejala' => 'G02', 'cf_pakar' => 0.85],
            ['kode_rule' => 'R04', 'kode_kerusakan' => 'P02', 'kode_gejala' => 'G06', 'cf_pakar' => 0.80],
            ['kode_rule' => 'R05', 'kode_kerusakan' => 'P03', 'kode_gejala' => 'G03', 'cf_pakar' => 0.75],
            ['kode_rule' => 'R06', 'kode_kerusakan' => 'P03', 'kode_gejala' => 'G04', 'cf_pakar' => 0.75],
            ['kode_rule' => 'R07', 'kode_kerusakan' => 'P04', 'kode_gejala' => 'G11', 'cf_pakar' => 0.70],
            ['kode_rule' => 'R08', 'kode_kerusakan' => 'P04', 'kode_gejala' => 'G12', 'cf_pakar' => 0.80],
            ['kode_rule' => 'R09', 'kode_kerusakan' => 'P04', 'kode_gejala' => 'G13', 'cf_pakar' => 0.60],
            ['kode_rule' => 'R10', 'kode_kerusakan' => 'P05', 'kode_gejala' => 'G08', 'cf_pakar' => 0.90],
            ['kode_rule' => 'R11', 'kode_kerusakan' => 'P05', 'kode_gejala' => 'G09', 'cf_pakar' => 0.85],
            ['kode_rule' => 'R12', 'kode_kerusakan' => 'P06', 'kode_gejala' => 'G10', 'cf_pakar' => 0.95],
            ['kode_rule' => 'R13', 'kode_kerusakan' => 'P07', 'kode_gejala' => 'G07', 'cf_pakar' => 0.95],
            ['kode_rule' => 'R14', 'kode_kerusakan' => 'P08', 'kode_gejala' => 'G14', 'cf_pakar' => 0.90],
            ['kode_rule' => 'R15', 'kode_kerusakan' => 'P08', 'kode_gejala' => 'G15', 'cf_pakar' => 0.75],
        ]);
    }
}