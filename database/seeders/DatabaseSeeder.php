<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('uk_UA');

        // Create 50 authors
        $authors = collect();
        for ($i = 0; $i < 50; $i++) {
            $authors->push(Author::create([
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'nationality' => ['Українець', 'Українка', 'Американець', 'Англієць', 'Німець', 'Француз'][array_rand(['Українець', 'Українка', 'Американець', 'Англієць', 'Німець', 'Француз'])],
                'birth_date' => $faker->dateTimeBetween('-80 years', '-20 years'),
                'biography' => $faker->text(500),
            ]));
        }

        // Create books for each author
        foreach ($authors as $author) {
            $booksCount = rand(2, 8); // Each author has 2-8 books
            for ($i = 0; $i < $booksCount; $i++) {
                Book::create([
                    'author_id' => $author->id,
                    'title' => $faker->sentence(rand(2, 6)),
                    'description' => $faker->paragraphs(rand(2, 4), true),
                    'isbn' => $faker->unique()->isbn13,
                    'pages' => rand(150, 800),
                    'published_date' => $faker->dateTimeBetween('-40 years', 'now'),
                    'genre' => ['Фантастика', 'Детектив', 'Роман', 'Поетія', 'Історична література', 'Драма', 'Комедія'][array_rand(['Фантастика', 'Детектив', 'Роман', 'Поетія', 'Історична література', 'Драма', 'Комедія'])],
                    'language' => 'Українська',
                ]);
            }
        }
    }
}

