<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            CommentSeeder::class,
        ]);
        
        $data = [
            ['date' => '2024-03-15', 'source' => 'Kompas.com', 'comment' => 'AI bakal ubah cara kerja', 'topic' => 'Job Impact', 'sentiment' => 'Neutral'],
            ['date' => '2024-03-16', 'source' => 'Detik.com', 'comment' => 'Etika AI harus diperhatikan', 'topic' => 'Ethics', 'sentiment' => 'Negative'],
            ['date' => '2024-03-17', 'source' => 'Tempo.co', 'comment' => 'Inovasi AI dorong pertumbuhan ekonomi', 'topic' => 'Innovation', 'sentiment' => 'Positive'],
            ['date' => '2024-03-18', 'source' => 'Kompas.com', 'comment' => 'Pendidikan adaptasi kurikulum AI', 'topic' => 'Education', 'sentiment' => 'Neutral'],
            ['date' => '2024-03-19', 'source' => 'Antara News', 'comment' => 'Kebijakan pemerintah terkait regulasi AI', 'topic' => 'Policy', 'sentiment' => 'Neutral'],
        ];

        foreach ($data as $item) {
            Comment::create([
                'date' => $item['date'],
                'source' => $item['source'],
                'cleaned_comment' => $item['comment'],
                'topic_label' => $item['topic'],
                'sentiment_label' => $item['sentiment'],
            ]);
        }
    }
}
