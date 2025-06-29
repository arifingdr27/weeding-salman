<?php

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WeddingGreetingSeeder2 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $greetings = [
            ['name' => 'Alif Ramadhan', 'presence' => 1, 'person' => 2, 'comment' => 'Wahh selamat ya Fin! Insya Allah aku hadir tanggal 5 nanti!'],
            ['name' => 'Rika Amalia', 'presence' => 1, 'person' => 1, 'comment' => 'Gak sabar nunggu harinya! Semoga acaranya lancar dan bahagia selalu ya!'],
            ['name' => 'Fajar Nugraha', 'presence' => 1, 'person' => 2, 'comment' => 'Selamat bro! Semoga semuanya lancar sampai hari H.'],
            ['name' => 'Tika Sari', 'presence' => 0, 'person' => 1, 'comment' => 'Maaf banget gak bisa hadir, tapi doaku selalu menyertai kalian berdua.'],
            ['name' => 'Eka Wulandari', 'presence' => 1, 'person' => 1, 'comment' => 'Happy banget dapet undangannya! Insya Allah hadir ya!'],
            ['name' => 'Budi Cahyono', 'presence' => 1, 'person' => 2, 'comment' => 'Wah akhirnya nikah juga! Sampai ketemu di hari bahagia kalian!'],
            ['name' => 'Intan Nuraini', 'presence' => 1, 'person' => 2, 'comment' => 'Udah ditandain di kalender! Gak sabar nunggu harinya 😄'],
            ['name' => 'Randy Saputra', 'presence' => 0, 'person' => 1, 'comment' => 'Sayang banget bentrok sama dinas luar, tapi semoga acaranya lancar ya!'],
            ['name' => 'Yuliana Pratiwi', 'presence' => 1, 'person' => 1, 'comment' => 'Cant wait! Selamat yaa kalian berdua, semoga semua berjalan lancar.'],
            ['name' => 'Rangga Wibowo', 'presence' => 1, 'person' => 1, 'comment' => 'Undangannya dapet! Siap datang dan doain yang terbaik buat kalian.'],
            ['name' => 'Dina Kartika', 'presence' => 0, 'person' => 1, 'comment' => 'Gak bisa hadir sayang banget, tapi selamat yaa! Bahagia selalu.'],
            ['name' => 'Zulfan Maulana', 'presence' => 1, 'person' => 3, 'comment' => 'Gas hadir bareng istri dan si kecil! Selamat ya!'],
            ['name' => 'Siska Aulia', 'presence' => 1, 'person' => 2, 'comment' => 'Ditunggu hari bahagianya! Semoga semuanya dimudahkan sampai hari H.'],
            ['name' => 'Rico Herlambang', 'presence' => 1, 'person' => 1, 'comment' => 'Siap hadir bro! Acaranya pasti keren banget nih.'],
            ['name' => 'Yohana Lestari', 'presence' => 1, 'person' => 1, 'comment' => 'Thank you undangannya! Insya Allah hadir, semoga langgeng ya!'],
            ['name' => 'Arif Prakoso', 'presence' => 0, 'person' => 2, 'comment' => 'Maaf gak bisa hadir langsung, tapi ikut bahagia banget liat undangannya.'],
            ['name' => 'Santi Dwi', 'presence' => 1, 'person' => 2, 'comment' => 'Udah gak sabar! Semoga acaranya lancar dan penuh kebahagiaan!'],
            ['name' => 'Hendri Gunawan', 'presence' => 1, 'person' => 1, 'comment' => 'Langsung save the date! Bakal jadi hari yang spesial nih!'],
            ['name' => 'Dewi Maharani', 'presence' => 1, 'person' => 2, 'comment' => 'Wah seneng banget dapet kabar ini. Selamat ya!'],
            ['name' => 'Fikri Andhika', 'presence' => 1, 'person' => 1, 'comment' => 'Fin, congrats ya! Ditunggu di pelaminan 😄'],
            ['name' => 'Anita Savitri', 'presence' => 0, 'person' => 1, 'comment' => 'Titip doa dari jauh, semoga semua berjalan lancar dan penuh berkah.'],
            ['name' => 'Bayu Kristianto', 'presence' => 1, 'person' => 2, 'comment' => 'Siap datang bareng istri! Acaranya pasti seru banget!'],
            ['name' => 'Lilis Suryani', 'presence' => 1, 'person' => 1, 'comment' => 'Alhamdulillah, seneng banget! Gak sabar buat hadir nanti.'],
            ['name' => 'Agung Trianto', 'presence' => 1, 'person' => 1, 'comment' => 'Siap dateng bro! Akhirnya menikah juga, congrats ya!'],
            ['name' => 'Nina Kartikasari', 'presence' => 1, 'person' => 1, 'comment' => 'See you di hari bahagianya ya! Semoga semua sesuai harapan!'],
        ];

        foreach ($greetings as $greeting) {
            DB::table('guests')->insert([
                'name' => $greeting['name'],
                'presence' => $greeting['presence'],
                'person' => $greeting['person'],
                'comment' => $greeting['comment'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
