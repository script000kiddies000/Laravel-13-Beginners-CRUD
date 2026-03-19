<?php

use App\Models\Category;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('displays the categories index page', function () {
    Category::factory(3)->create();

    $this->actingAs($this->user)
        ->get(route('categories.index'))
        ->assertSuccessful()
        ->assertSee('Categories');
});

it('displays the create category form', function () {
    $this->actingAs($this->user)
        ->get(route('categories.create'))
        ->assertSuccessful()
        ->assertSee('Create Category');
});

it('stores a new category', function () {
    $this->actingAs($this->user)
        ->post(route('categories.store'), ['title' => 'Technology'])
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseHas('categories', ['title' => 'Technology']);
});

it('validates title is required when storing', function () {
    $this->actingAs($this->user)
        ->post(route('categories.store'), ['title' => ''])
        ->assertSessionHasErrors('title');
});

it('displays the edit category form', function () {
    $category = Category::factory()->create(['title' => 'Science']);

    $this->actingAs($this->user)
        ->get(route('categories.edit', $category))
        ->assertSuccessful()
        ->assertSee('Science');
});

it('updates an existing category', function () {
    $category = Category::factory()->create(['title' => 'Old Title']);

    $this->actingAs($this->user)
        ->put(route('categories.update', $category), ['title' => 'New Title'])
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseHas('categories', ['title' => 'New Title']);
});

it('validates title is required when updating', function () {
    $category = Category::factory()->create();

    $this->actingAs($this->user)
        ->put(route('categories.update', $category), ['title' => ''])
        ->assertSessionHasErrors('title');
});

it('deletes a category', function () {
    $category = Category::factory()->create();

    $this->actingAs($this->user)
        ->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'));

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

it('requires authentication to access categories', function () {
    $this->get(route('categories.index'))
        ->assertRedirect(route('login'));
});
