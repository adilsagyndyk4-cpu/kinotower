<?php

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
test('admin routes require authentication and login works', function () {
    $admin = Admin::factory()->create(['email' => 'admin@example.com', 'password' => 'secret123']);
    $this->get('/admin/films')->assertRedirect('/admin/login');
    $this->post('/admin/login', ['email' => $admin->email, 'password' => 'secret123'])->assertRedirect('/admin/films');
    $this->get('/admin/films')->assertOk();
    $this->post('/admin/logout')->assertRedirect('/admin/login');
});
test('countries and categories support CRUD', function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
    foreach (['countries' => 'Страна', 'categories' => 'Жанр'] as $route => $name) {
        $this->get('/admin/'.$route)->assertOk();
        $this->get('/admin/'.$route.'/create')->assertOk();
        $this->post('/admin/'.$route, ['name' => $name])->assertRedirect();
        $model = $route === 'countries' ? Country::first() : Category::first();
        $this->put('/admin/'.$route.'/'.$model->id, ['name' => $name.' новый'])->assertRedirect();
        $this->assertDatabaseHas($route, ['id' => $model->id, 'name' => $name.' новый']);
        $this->delete('/admin/'.$route.'/'.$model->id)->assertRedirect();
    }
});
test('film genres filters and moderation work', function () {
    $this->actingAs(Admin::factory()->create(), 'admin');
    $country = Country::factory()->create();
    $category = Category::factory()->create();
    $this->post('/admin/films', ['name' => 'Тестовый фильм', 'country_id' => $country->id, 'duration' => 100, 'year_of_issue' => 2024, 'age' => 12, 'link_video' => 'https://example.com/video'])->assertRedirect();
    $film = Film::first();
    $this->post('/admin/films/'.$film->id.'/categories', ['category_id' => $category->id])->assertRedirect();
    $this->get('/admin/films?category='.$category->id.'&country='.$country->id)->assertOk()->assertSee('Тестовый фильм');
    $this->get('/admin/films/'.$film->id)->assertOk();
    $this->get('/admin/films/'.$film->id.'/categories')->assertOk();
    $user = User::factory()->create();
    $review = Review::create(['film_id' => $film->id, 'user_id' => $user->id, 'message' => 'Отлично']);
    $rating = Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 9]);
    $this->get('/admin/reviews?film='.$film->id)->assertSee('Отлично');
    $this->patch('/admin/reviews/'.$review->id.'/approved')->assertRedirect();
    expect($review->fresh()->is_approved)->toBeTrue();
    $this->delete('/admin/reviews/'.$review->id)->assertRedirect();
    $this->delete('/admin/ratings/'.$rating->id)->assertRedirect();
    $this->delete('/admin/users/'.$user->id)->assertRedirect();
    $this->patch('/admin/users/'.$user->id.'/restore')->assertRedirect();
    expect($user->fresh()->trashed())->toBeFalse();
    $this->delete('/admin/films/'.$film->id.'/categories/'.$category->id)->assertRedirect();
    $this->delete('/admin/films/'.$film->id)->assertRedirect();
});

test('invalid catalog data is rejected on create and update', function () {
    $this->actingAs(Admin::factory()->create(), 'admin');

    $country = Country::factory()->create();
    $this->putJson(route('admin.countries.update', $country), ['name' => str_repeat('a', 51)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('name');
    expect($country->fresh()->name)->toBe($country->name);

    $this->postJson(route('admin.films.store'), ['link_video' => 'ftp://example.com/video'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'country_id', 'duration', 'year_of_issue', 'age', 'link_video']);
    $this->assertDatabaseCount('films', 0);
});
