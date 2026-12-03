<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, kelompok otot, alat, instruksi singkat]
        $exercises = [
            ['Barbell Bench Press', 'Dada', 'Barbell', 'Berbaring di bangku, turunkan barbell ke tengah dada secara terkontrol, lalu dorong ke atas hingga lengan lurus.'],
            ['Incline Dumbbell Press', 'Dada', 'Dumbbell', 'Atur bangku miring 30-45 derajat, dorong dumbbell ke atas dan turunkan perlahan hingga siku sejajar badan.'],
            ['Push-up', 'Dada', 'Berat badan', 'Posisi plank dengan tangan selebar bahu, turunkan dada mendekati lantai lalu dorong kembali.'],
            ['Cable Fly', 'Dada', 'Kabel', 'Tarik kedua kabel ke depan dada dengan siku sedikit menekuk, tahan sejenak lalu kembali perlahan.'],
            ['Deadlift', 'Punggung', 'Barbell', 'Pinggul mundur, punggung netral, angkat barbell dengan mendorong lantai menggunakan kaki hingga berdiri tegak.'],
            ['Pull-up', 'Punggung', 'Berat badan', 'Gantung pada palang, tarik badan hingga dagu melewati palang, turun terkontrol.'],
            ['Lat Pulldown', 'Punggung', 'Mesin kabel', 'Tarik bar ke arah dada bagian atas sambil menarik tulang belikat ke bawah, lalu kembali perlahan.'],
            ['Barbell Row', 'Punggung', 'Barbell', 'Condongkan badan dengan punggung netral, tarik barbell ke arah perut bagian bawah.'],
            ['Seated Cable Row', 'Punggung', 'Mesin kabel', 'Duduk tegak, tarik handle ke perut dengan menjepit tulang belikat, kembali perlahan.'],
            ['Overhead Press', 'Bahu', 'Barbell', 'Berdiri, dorong barbell dari bahu ke atas kepala hingga lengan lurus, kencangkan perut.'],
            ['Dumbbell Lateral Raise', 'Bahu', 'Dumbbell', 'Angkat dumbbell ke samping hingga setinggi bahu dengan siku sedikit menekuk, turunkan perlahan.'],
            ['Face Pull', 'Bahu', 'Kabel', 'Tarik tali kabel ke arah wajah dengan siku tinggi, putar lengan bawah ke luar di akhir gerakan.'],
            ['Barbell Curl', 'Bisep', 'Barbell', 'Berdiri tegak, tekuk siku untuk mengangkat barbell tanpa mengayun badan, turunkan perlahan.'],
            ['Hammer Curl', 'Bisep', 'Dumbbell', 'Pegang dumbbell dengan telapak saling berhadapan, tekuk siku ke atas lalu turunkan terkontrol.'],
            ['Triceps Pushdown', 'Trisep', 'Kabel', 'Siku dirapatkan di sisi badan, dorong bar ke bawah hingga lengan lurus, kembali perlahan.'],
            ['Skull Crusher', 'Trisep', 'Barbell / EZ-bar', 'Berbaring, tekuk siku menurunkan bar ke arah dahi, lalu luruskan lengan kembali.'],
            ['Dips', 'Trisep', 'Berat badan', 'Tahan tubuh pada bar paralel, turunkan badan hingga siku sekitar 90 derajat, dorong ke atas.'],
            ['Back Squat', 'Kaki', 'Barbell', 'Barbell di punggung atas, turun hingga paha sejajar lantai dengan lutut searah jari kaki, berdiri kembali.'],
            ['Front Squat', 'Kaki', 'Barbell', 'Barbell di bahu depan, siku tinggi, turun dengan badan tegak lalu berdiri kembali.'],
            ['Romanian Deadlift', 'Kaki', 'Barbell', 'Pinggul mundur dengan lutut sedikit menekuk dan punggung netral hingga hamstring terasa teregang, lalu berdiri.'],
            ['Leg Press', 'Kaki', 'Mesin', 'Dorong platform dengan seluruh telapak kaki, jangan kunci lutut di posisi atas, turun terkontrol.'],
            ['Walking Lunge', 'Kaki', 'Dumbbell / berat badan', 'Melangkah ke depan, turunkan lutut belakang mendekati lantai, dorong untuk melangkah berikutnya.'],
            ['Leg Curl', 'Kaki', 'Mesin', 'Tekuk lutut menarik beban ke arah bokong, tahan sejenak, kembali perlahan.'],
            ['Standing Calf Raise', 'Betis', 'Mesin / dumbbell', 'Naik ke ujung jari kaki setinggi mungkin, tahan sejenak, turun hingga betis teregang.'],
            ['Hip Thrust', 'Bokong', 'Barbell', 'Punggung atas bersandar di bangku, dorong pinggul ke atas hingga tubuh lurus, tahan, lalu turunkan.'],
            ['Plank', 'Perut', 'Berat badan', 'Tumpu pada lengan bawah dan ujung kaki, jaga tubuh lurus dan perut kencang selama durasi target.'],
            ['Hanging Leg Raise', 'Perut', 'Berat badan', 'Gantung pada palang, angkat kaki hingga sejajar pinggul tanpa mengayun, turunkan perlahan.'],
            ['Cable Crunch', 'Perut', 'Kabel', 'Berlutut menghadap kabel, lengkungkan badan ke bawah dengan mengencangkan perut, kembali perlahan.'],
            ['Treadmill Run', 'Kardio', 'Treadmill', 'Lari dengan kecepatan stabil sesuai kemampuan; catat durasi pada kolom catatan sesi.'],
            ['Jump Rope', 'Kardio', 'Tali skipping', 'Lompat ringan dengan tumpuan ujung kaki dan putaran tali dari pergelangan tangan.'],
        ];

        foreach ($exercises as [$name, $group, $equipment, $instructions]) {
            Exercise::updateOrCreate(
                ['name' => $name],
                [
                    'muscle_group' => $group,
                    'equipment' => $equipment,
                    'instructions' => $instructions,
                ]
            );
        }
    }
}
