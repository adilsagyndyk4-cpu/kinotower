<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Мужской', 'Женский'] as $v) {
            Gender::firstOrCreate(['name' => $v]);
        }foreach (['Казахстан', 'Россия', 'США', 'Великобритания', 'Франция', 'Япония', 'Южная Корея', 'Индия', 'Германия', 'Италия'] as $v) {
            Country::firstOrCreate(['name' => $v]);
        }foreach (['Боевик', 'Драма', 'Комедия', 'Триллер', 'Фантастика', 'Ужасы', 'Приключения', 'Мелодрама', 'Детектив', 'Мультфильм'] as $v) {
            Category::firstOrCreate(['name' => $v]);
        } Admin::firstOrCreate(['email' => env('ADMIN_EMAIL', 'admin@kinotower.local')], ['name' => 'Администратор', 'password' => env('ADMIN_PASSWORD', 'ChangeMe123!')]);
    }
}
