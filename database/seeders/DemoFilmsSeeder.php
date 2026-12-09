<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoFilmsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $country = Country::firstOrCreate(['name' => 'Нидерланды']);
            $gender = Gender::firstOrCreate(['name' => 'Женский']);
            $users = collect(['Анна Демо', 'Мария Демо', 'Елена Демо'])->map(function ($name, $i) use ($gender) {
                return User::firstOrCreate(['email' => 'demo'.($i + 1).'@kinotower.local'], [
                    'fio' => $name, 'gender_id' => $gender->id, 'password' => Str::random(32),
                ]);
            });
            $films = [
                ['Big Buck Bunny', 2008, 10, 0, 'https://upload.wikimedia.org/wikipedia/commons/c/c5/Big_buck_bunny_poster_big.jpg', 'https://www.youtube.com/watch?v=YE7VzlLtp-4', ['Мультфильм', 'Комедия'], 'Добрая и забавная история с красивой анимацией.'],
                ['Sintel', 2010, 15, 12, 'https://upload.wikimedia.org/wikipedia/commons/8/8f/Sintel_poster.jpg', 'https://www.youtube.com/watch?v=eRsGyueVLvQ', ['Мультфильм', 'Приключения', 'Драма'], 'Впечатляющий короткометражный фильм и трогательный сюжет.'],
                ['Cosmos Laundromat', 2015, 12, 12, 'https://upload.wikimedia.org/wikipedia/commons/c/c5/CosmosLaundromatPoster.jpg', 'https://www.youtube.com/watch?v=YUVfHKbaC6A', ['Мультфильм', 'Фантастика', 'Комедия'], 'Необычная история с интересной визуальной частью.'],
                ['Spring', 2019, 8, 6, 'https://upload.wikimedia.org/wikipedia/commons/2/25/Spring2019AlphaPosterBlender.jpg', 'https://www.youtube.com/watch?v=WhWc3b3KhnY', ['Мультфильм', 'Приключения'], 'Атмосферная история с красивыми пейзажами.'],
            ];
            foreach ($films as $i => [$name, $year, $duration, $age, $image, $video, $genres, $message]) {
                $film = Film::firstOrCreate(['name' => $name, 'year_of_issue' => $year], [
                    'country_id' => $country->id, 'duration' => $duration, 'age' => $age,
                    'link_img' => $image, 'link_video' => $video,
                ]);
                $ids = collect($genres)->map(fn ($genre) => Category::firstOrCreate(['name' => $genre])->id);
                $film->categories()->syncWithoutDetaching($ids);
                foreach ($users->take(2) as $j => $user) {
                    Review::firstOrCreate(['film_id' => $film->id, 'user_id' => $user->id], [
                        'message' => $j === 0 ? '[Демо] '.$message : '[Демо] Интересно посмотреть, рекомендую для проверки админки.',
                        'is_approved' => $j === 0,
                    ]);
                    Rating::firstOrCreate(['film_id' => $film->id, 'user_id' => $user->id], ['ball' => 2 + (($i + $j) % 4)]);
                }
            }
        });
    }
}
