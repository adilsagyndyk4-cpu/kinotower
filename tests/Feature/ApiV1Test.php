<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function apiFilm(string $name, Country $country): Film
{
    return Film::create([
        'name' => $name,
        'country_id' => $country->id,
        'duration' => 90,
        'year_of_issue' => 2024,
        'age' => 12,
        'link_video' => 'https://example.com/video',
    ]);
}

test('public catalog returns the specified structures, filters, sorting and pagination', function () {
    $country = Country::factory()->create();
    $genre = Category::factory()->create();
    $child = Category::factory()->create(['parent_id' => $genre->id]);
    $user = User::factory()->create();
    $first = apiFilm('Alpha', $country);
    $second = apiFilm('Beta', $country);
    $first->categories()->attach($child);
    $first->ratings()->create(['user_id' => $user->id, 'ball' => 2]);
    $second->ratings()->create(['user_id' => $user->id, 'ball' => 5]);
    $first->reviews()->create(['user_id' => $user->id, 'message' => 'Visible review', 'is_approved' => true]);
    $first->reviews()->create(['user_id' => $user->id, 'message' => 'Pending review']);
    apiFilm('Deleted', $country)->delete();

    $this->getJson('/api/v1/films?size=1&sortBy=rating&sortDir=desc')
        ->assertOk()->assertJsonPath('page', 1)->assertJsonPath('size', 1)
        ->assertJsonPath('total', 2)->assertJsonPath('films.0.id', $second->id);
    $this->getJson("/api/v1/films?category={$child->id}&country={$country->id}&search=alp")
        ->assertOk()->assertJsonPath('total', 1)->assertJsonPath('films.0.id', $first->id);
    $this->getJson('/api/v1/films?page=3&size=1')->assertOk()
        ->assertJsonPath('size', 0)->assertJsonPath('total', 2)->assertJsonCount(0, 'films');
    $this->getJson('/api/v1/films?size=0&sortBy=unknown')->assertUnprocessable()
        ->assertJsonValidationErrors(['size', 'sortBy']);
    $this->getJson("/api/v1/films/{$first->id}")->assertOk()
        ->assertJsonPath('country.id', $country->id)->assertJsonPath('categories.0.id', $child->id)
        ->assertJsonPath('ratingAvg', 2)->assertJsonPath('reviewCount', 2)
        ->assertJsonPath('link_img', null)->assertJsonPath('created_at', $first->created_at->toISOString());
    $this->get('/api/v1/films/99999')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
    $this->getJson('/api/v1/films/99999/reviews')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
    $this->getJson("/api/v1/films/{$first->id}/reviews")->assertOk()->assertJsonCount(1, 'reviews')
        ->assertJsonPath('reviews.0.user.fio', $user->fio);
    $this->getJson('/api/v1/categories')->assertOk()->assertJsonPath('categories.1.parentCategory.id', $genre->id)
        ->assertJsonPath('categories.1.filmCount', 1);
    $this->getJson('/api/v1/countries')->assertOk()->assertJsonPath('countries.0.filmCount', 2);
    $this->getJson('/api/v1/genders')->assertOk()->assertJsonPath('genders.0.id', $user->gender_id);
});

test('bearer sessions support registration, profile changes, revocation and account deletion', function () {
    $gender = Gender::factory()->create();
    $profile = ['fio' => 'API Viewer', 'email' => 'viewer@example.test', 'birthday' => '2000-01-15', 'gender_id' => $gender->id];
    $password = str_repeat('secret', 20);
    $this->postJson('/api/v1/auth/signup', [])->assertUnprocessable();
    $signup = $this->postJson('/api/v1/auth/signup', $profile + ['password' => $password])
        ->assertCreated()->assertJsonPath('status', 'success')->assertJsonPath('fio', $profile['fio']);
    $id = $signup->json('id');
    $first = ['Authorization' => 'Bearer '.$signup->json('token')];

    $this->postJson('/api/v1/auth/signup', $profile + ['password' => $password])
        ->assertUnprocessable()->assertJsonValidationErrors('email');
    $this->postJson('/api/v1/auth/signin', ['email' => $profile['email'], 'password' => 'badpass'])
        ->assertUnauthorized()->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
    $signin = $this->postJson('/api/v1/auth/signin', ['email' => $profile['email'], 'password' => $password])->assertOk();
    $second = ['Authorization' => 'Bearer '.$signin->json('token')];

    $this->get("/api/v1/users/$id")->assertUnauthorized()->assertJsonStructure(['message']);
    $this->getJson("/api/v1/users/$id", $first)->assertOk()
        ->assertJsonPath('birthday', '2000-01-15')->assertJsonPath('gender.id', $gender->id)
        ->assertJsonPath('reviewCount', 0)->assertJsonPath('ratingCount', 0);
    $this->getJson('/api/v1/users/99999', $first)->assertNotFound()->assertExactJson(['message' => 'User not found']);
    $this->putJson('/api/v1/users', array_replace($profile, ['fio' => 'Updated Viewer']), $first)
        ->assertOk()->assertExactJson(['status' => 'success']);
    $this->postJson('/api/v1/auth/signout', [], $first)->assertOk()->assertExactJson(['status' => 'success']);
    app('auth')->forgetGuards();
    $this->getJson("/api/v1/users/$id", $first)->assertUnauthorized();
    $this->getJson("/api/v1/users/$id", $second)->assertOk()->assertJsonPath('fio', 'Updated Viewer');

    $this->deleteJson('/api/v1/users', [], $second)->assertNoContent();
    $this->assertSoftDeleted('users', ['id' => $id]);
    $this->assertDatabaseCount('personal_access_tokens', 0);
    app('auth')->forgetGuards();
    $this->getJson("/api/v1/users/$id", $second)->assertUnauthorized();
});

test('members create, list and delete reviews and ratings with ownership and validation', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create(['gender_id' => $owner->gender_id]);
    $film = apiFilm('Film', Country::factory()->create());
    $headers = ['Authorization' => 'Bearer '.$owner->createToken('test')->plainTextToken];
    $base = "/api/v1/users/{$owner->id}";

    $this->postJson("$base/reviews", ['film_id' => $film->id, 'message' => 'Bad'], $headers)
        ->assertUnprocessable()->assertJsonValidationErrors('message');
    $review = $this->postJson("$base/reviews", ['film_id' => $film->id, 'message' => 'Pending review'], $headers)
        ->assertCreated()->assertJsonPath('is_approved', 0)->assertJsonPath('film.id', $film->id);
    $reviewId = $review->json('id');
    $this->getJson("$base/reviews", $headers)->assertOk()->assertJsonPath('reviews.0.id', $reviewId);
    $this->getJson("/api/v1/films/{$film->id}/reviews")->assertJsonCount(0, 'reviews');

    $this->postJson("$base/ratings", ['film_id' => $film->id, 'ball' => 6], $headers)
        ->assertUnprocessable()->assertJsonValidationErrors('ball');
    $score = ['film_id' => $film->id, 'ball' => 5];
    $rating = $this->postJson("$base/ratings", $score, $headers)->assertCreated()->assertJsonPath('score', 5);
    $ratingId = $rating->json('id');
    $this->postJson("$base/ratings", $score, $headers)->assertUnauthorized()
        ->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);
    $this->getJson("$base/ratings", $headers)->assertOk()->assertJsonPath('ratings.0.id', $ratingId);

    $this->postJson("/api/v1/users/{$other->id}/ratings", $score, $headers)->assertForbidden();
    $this->deleteJson("/api/v1/users/{$other->id}/reviews/$reviewId", [], $headers)->assertForbidden();
    $this->getJson('/api/v1/users/99999/reviews', $headers)->assertNotFound()->assertExactJson(['message' => 'User not found']);
    $this->deleteJson("$base/reviews/99999", [], $headers)->assertNotFound()->assertExactJson(['message' => 'Review not found']);
    $this->deleteJson("$base/ratings/99999", [], $headers)->assertNotFound()->assertExactJson(['message' => 'Rating not found']);
    $this->deleteJson("$base/reviews/$reviewId", [], $headers)->assertNoContent();
    $this->deleteJson("$base/ratings/$ratingId", [], $headers)->assertNoContent();
    $this->assertSoftDeleted('reviews', ['id' => $reviewId]);
    $this->assertDatabaseMissing('ratings', ['id' => $ratingId]);
});
