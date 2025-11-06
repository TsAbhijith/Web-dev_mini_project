<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'description' => 'A novel about the serious issues of rape and racial inequality.',
                'price' => 10.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/4/4f/To_Kill_a_Mockingbird_%28first_edition_cover%29.jpg',
            ],
            [
                'title' => 'Nineteen Eighty-Four',
                'author' => 'George Orwell',
                'description' => 'A dystopian social science fiction novel and cautionary tale.',
                'price' => 12.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/c/c3/1984_first_edition_cover.jpg',
            ],
            [
                'title' => 'The Lord of the Rings',
                'author' => 'J.R.R. Tolkien',
                'description' => 'An epic high-fantasy novel.',
                'price' => 25.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/en/e/e9/First_Single_Volume_Edition_of_The_Lord_of_the_Rings.gif',
            ],
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'description' => 'A novel about the American dream.',
                'price' => 8.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/7/7a/The_Great_Gatsby_Cover_1925_Retouched.jpg',
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'description' => 'A novel about teenage angst and alienation.',
                'price' => 9.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/8/89/The_Catcher_in_the_Rye_%281951%2C_first_edition_cover%29.jpg',
            ],
            [
                'title' => 'Jane Eyre',
                'author' => 'Charlotte Brontë',
                'description' => 'A novel about the experiences of its eponymous heroine, including her growth to adulthood and her love for Mr. Rochester.',
                'price' => 7.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/9/9b/Jane_Eyre_title_page.jpg',
            ],
            [
                'title' => 'Wuthering Heights',
                'author' => 'Emily Brontë',
                'description' => 'A novel about the destructive effect that jealousy and vengefulness have, both on the jealous or vengeful individuals and on their communities.',
                'price' => 8.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/6/64/Wuthering_Heights_title_page.jpg',
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'description' => 'A romantic novel of manners.',
                'price' => 6.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/1/17/PrideAndPrejudiceTitlePage.jpg',
            ],
            [
                'title' => 'Great Expectations',
                'author' => 'Charles Dickens',
                'description' => 'A novel about the personal growth and personal development of an orphan nicknamed Pip.',
                'price' => 9.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/47/Great_Expectations_first_edition_title_page.jpg/1200px-Great_Expectations_first_edition_title_page.jpg',
            ],
            [
                'title' => 'Animal Farm',
                'author' => 'George Orwell',
                'description' => 'A satirical allegorical novella.',
                'price' => 7.99,
                'stock' => 100,
                'image' => 'https://upload.wikimedia.org/wikipedia/commons/f/fb/Animal_Farm_-_1st_edition.jpg',
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
