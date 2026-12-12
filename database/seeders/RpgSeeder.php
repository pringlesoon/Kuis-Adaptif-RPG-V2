<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\{Topic, Question, Badge};
class RpgSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('data/rpg-v3.json')), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($data) {
            foreach ($data['TOPIK'] as $i => $t) {
                $topic = Topic::updateOrCreate(['slug' => $t['id']], [
                    'name' => $t['nama'], 'description' => $t['desc'], 'position' => $i,
                ]);
                foreach ($data['BANK'][$t['id']] as $j => $q) {
                    Question::updateOrCreate(['question_code' => $t['id'].':'.$j], [
                        'topic_id' => $topic->id, 'position' => $j, 'difficulty' => $q[0],
                        'question' => $q[1], 'options' => $q[2], 'correct_index' => $q[3],
                        'explanation' => $q[4], 'hint' => $q[5],
                    ]);
                }
            }
            foreach ($data['BADGES'] as $b) {
                Badge::updateOrCreate(['code' => $b['id']], [
                    'name' => $b['nama'], 'description' => $b['syarat'], 'icon' => $b['ikon'],
                    'color' => $b['warna'], 'background' => $b['latar'],
                ]);
            }
        });
    }
}
