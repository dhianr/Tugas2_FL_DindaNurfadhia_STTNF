<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'name' => 'Bumi Manusia',
            'description' => ' Javanese student struggles against Dutch colonial social structures.',
            'price'=> '112000',
            'stock' => '50',
            'cover_photo' => 'bumi_manusia.jpg'
        ]);

        Book::create([
            'name' => 'Crime and Punishment',
            'description' => 'A deep dive into the mental anguish and moral dilemmas of Rodion Raskolnikov.',
            'price'=> '115000',
            'stock' => '20',
            'cover_photo' => 'crime.jpg'
        ]);

        Book::create([
            'name' => 'The Black Cat',
            'description' => 'A chilling tale of guilt, superstition, and the psychological descent into madness.',
            'price'=> '99000',
            'stock' => '6',
            'cover_photo' => 'blackcat.jpg'
        ]);

        Book::create([
            'name' => 'Bumi Series',
            'description' => 'A teenager with special powers who enters another world and embarks on an exciting adventure.',
            'price'=> '78000',
            'stock' => '40',
            'cover_photo' => 'bumi.jpg'
        ]);


        Book::create([
            'name' => 'Laut Bercerita',
            'description' => 'A haunting tale of student activists during the Indonesian New Orba era.',
            'price'=> '168000',
            'stock' => '30',
            'cover_photo' => 'lautbercerita.jpg'
        ]);
        
    }
}
