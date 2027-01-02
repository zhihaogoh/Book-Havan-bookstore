<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Admin;
use App\Models\Author;
use App\Models\Books;

use App\Models\Books_image;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Orders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $users = [
            [
                'first_name' => 'ABC',
                'last_name' => 'abc',
                'email' => 'Abc@gmail.com',
                'password' => 'Abc@12345',
            ],
            [
                'first_name' => 'DEF',
                'last_name' => 'def',
                'email' => 'Def@gmail.com',
                'password' => 'Def@12345',
            ],
            [
                'first_name' => 'GHI',
                'last_name' => 'ghi',
                'email' => 'Ghi@gmail.com',
                'password' => 'Ghi@12345',
            ],
            [
                'first_name' => 'JKL',
                'last_name' => 'jkl',
                'email' => 'Jkl@gmail.com',
                'password' => 'Jkl@12345',
                'user_role' => 'admin'
            ]
        ];

        $seededUsers = [];
        foreach ($users as $user) {
            $seededUsers[$user['email']] = User::firstOrCreate(['email' => $user['email']], $user);
        }

        $addresses = [
            [
                'user_id' => $seededUsers['Abc@gmail.com']->id,
                'recipient_name' => 'Jane Smith',
                'recipent_phone' => '0987654321',
                'address_1' => '456 Elm St',
                'address_2' => '',
                'city' => 'Los Angeles',
                'state' => 'CA',
                'postal_code' => '90001',
                'country' => 'USA',
                'status' => 0
            ]
        ];

        foreach ($addresses as $address) {
            Address::firstOrCreate($address);
        }

        $categories = [
            [
                'categories_name' => 'Fiction',
                'slug' => 'fiction'
            ],
            [
                'categories_name' => 'Non Fiction',
                'slug' => 'non fiction'
            ],
            [
                'categories_name' => 'Rommace',
                'slug' => 'rommace'
            ],
            [
                'categories_name' => 'History',
                'slug' => 'history'
            ]
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        };

        $authors = [
            [
                'author_name' => 'James Clear',
                'author_bio' => 'James Clear'
            ],
            [
                'author_name' => 'Morgan Housel',
                'author_bio' => 'Morgan Housel'
            ],
            [
                'author_name' => 'Mark Mansonl',
                'author_bio' => 'Mark Manson'
            ],
            [
                'author_name' => 'Stephen R. Covey',
                'author_bio' => 'Stephen R. Covey'
            ],
            [
                'author_name' => 'Daniel Kahneman',
                'author_bio' => 'Daniel Kahneman'
            ],
            [
                'author_name' => 'Jane Austen',
                'author_bio' => 'Jane Austen',
            ],
            [
                'author_name' => 'Charlotte Brontë',
                'author_bio' => 'Charlotte Brontë',
            ],
            [
                'author_name' => 'Emily Brontë',
                'author_bio' => 'Emily Brontë',
            ],
            [
                'author_name' => 'George Orwell',
                'author_bio' => 'George Orwell',
            ],
            [
                'author_name' => 'Aldous Huxley',
                'author_bio' => 'Aldous Huxley',
            ],
            [
                'author_name' => 'Ray Bradbury',
                'author_bio' => 'Ray Bradbury',
            ],
            [
                'author_name' => 'Margaret Atwood',
                'author_bio' => 'Margaret Atwood',
            ]
        ];

        foreach ($authors as $author) {
            Author::firstOrCreate(['author_name' => $author['author_name']], $author);
        };

        $books = [
            [
                'book_name' => 'Atomic Habits',
                'author_id' => 1,
                'book_publisher' => 'Avery',
                'book_description' => 'A book about building good habits.',
                'book_price' => 59.90,
                'book_pages' => '320 Pages',
                'book_language' => 'English',
                'book_quantity' => 100,
                'book_isbn' => '9780735211292',
                'categories_id' => 1,
                'discount_percentage' => 0,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'The Psychology of Money',
                'author_id' => 2,
                'book_publisher' => 'Harriman House',
                'book_description' => 'A book about money and human behaviour.',
                'book_price' => 49.90,
                'book_pages' => '256 pages',
                'book_language' => 'English',
                'book_quantity' => 10,
                'book_isbn' => '9780857197689',
                'categories_id' => 2,
                'discount_percentage' => 0,
                'stock_on_hand' => 10,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'The Subtle Art of Not Giving a F*ck',
                'author_id' => 3,
                'book_publisher' => 'Harper',
                'book_description' => 'A book about living a better life by caring less.',
                'book_price' => 39.90,
                'book_pages' => '224 pages',
                'book_language' => 'English',
                'book_quantity' => 10,
                'book_isbn' => '9780062457714',
                'categories_id' => 3,
                'discount_percentage' => 10,
                'stock_on_hand' => 10,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'The 7 Habits of Highly Effective People',
                'author_id' => 4,
                'book_publisher' => 'Free Press',
                'book_description' => 'A book about personal and professional effectiveness.',
                'book_price' => 69.90,
                'book_pages' => '384 pages',
                'book_language' => 'English',
                'book_quantity' => 100,
                'book_isbn' => '9780743269513',
                'categories_id' => 4,
                'discount_percentage' => 50,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'Thinking, Fast and Slow',
                'author_id' => 5,
                'book_publisher' => 'Farrar, Straus and Giroux',
                'book_description' => 'A book about the two systems of thinking.',
                'book_price' => 79.90,
                'book_pages' => '512 pages',
                'book_language' => 'English',
                'book_quantity' => 100,
                'book_isbn' => '9780743269153',
                'categories_id' => 2,
                'discount_percentage' => 50,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'Pride and Prejudice',
                'author_id' => 6,
                'book_publisher' => 'Havan Sample Publishing',
                'book_description' => 'Pride and Prejudice',
                'book_price' => 24.90,
                'book_pages' => '160 pages',
                'book_language' => 'English',
                'book_quantity' => 100,
                'book_isbn' => '9780009000010',
                'categories_id' => 1,
                'discount_percentage' => 10,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'Sense and Sensibility',
                'author_id' => 6,
                'book_publisher' => 'Havan Sample Publishing',
                'book_description' => 'Sense and Sensibility by Jane Austen. A classic fiction title for the Havan Bookstore collection.',
                'book_price' => 37.90,
                'book_pages' => '184 pages',
                'book_language' => 'English',
                'book_quantity' => 12,
                'book_isbn' => '9780009000027',
                'categories_id' => 1,
                'discount_percentage' => 10,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'Emma',
                'author_id' => 6,
                'book_publisher' => 'Havan Sample Publishing',
                'book_description' => 'Emma by Jane Austen. A classic fiction title for the Havan Bookstore collection.',
                'book_price' => 50.90,
                'book_pages' => '208 pages',
                'book_language' => 'English',
                'book_quantity' => 19,
                'book_isbn' => '9780009000034',
                'categories_id' => 1,
                'discount_percentage' => 10,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'Persuasion',
                'author_id' => 6,
                'book_publisher' => 'Havan Sample Publishing',
                'book_description' => 'Persuasion by Jane Austen. A classic fiction title for the Havan Bookstore collection.',
                'book_price' => 63.90,
                'book_pages' => '232 pages',
                'book_language' => 'English',
                'book_quantity' => 26,
                'book_isbn' => '9780009000041',
                'categories_id' => 1,
                'discount_percentage' => 50,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'Jane Eyre',
                'author_id' => 7,
                'book_publisher' => 'Havan Sample Publishing',
                'book_description' => 'Jane Eyre by Charlotte Brontë. A classic fiction,
    title for the Havan Bookstore collection.',
                'book_price' => 76.90,
                'book_pages' => '256 pages',
                'book_language' => 'English',
                'book_quantity' => 33,
                'book_isbn' => '9780009000058',
                'categories_id' => 1,
                'discount_percentage' => 10,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'Wuthering Heights',
                'author_id' => 8,
                'book_publisher' => 'Havan Sample Publishing',
                'book_description' => 'Wuthering Heights by Emily Brontë. A classic fiction title for the Havan Bookstore collection.',
                'book_price' => 89.90,
                'book_pages' => '280 pages',
                'book_language' => 'English',
                'book_quantity' => 40,
                'book_isbn' => '9780009000065',
                'categories_id' => 1,
                'discount_percentage' => 10,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => '1984',
                'author_id' => 9,
                'book_publisher' => 'Havan Sample Publishing',
                'book_description' => '1984 by George Orwell. A dystopian fiction title for the Havan Bookstore collection.',
                'book_price' => 79.90,
                'book_pages' => '400 pages',
                'book_language' => 'English',
                'book_quantity' => 19,
                'book_isbn' => '9780009000019',
                'categories_id' => 2,
                'discount_percentage' => 10,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'Animal Farm',
                'author_id' => 9,
                'book_publisher' => 'Havan Sample Publishing',
                'book_description' => 'Animal Farm by George Orwell. A dystopian fiction title for the Havan Bookstore collection.',
                'book_price' => 92.90,
                'book_pages' => '424 pages',
                'book_language' => 'English',
                'book_quantity' => 26,
                'book_isbn' => '9780009000026',
                'categories_id' => 2,
                'discount_percentage' => 10,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => 'Brave New World',
                'author_id' => 10,
                'book_publisher' => 'Havan Sample Publishing',
                'book_description' => 'Brave New World by Aldous Huxley. A dystopian fiction title for the Havan Bookstore collection.',
                'book_price' => 30.90,
                'book_pages' => '424 pages',
                'book_language' => 'English',
                'book_quantity' => 33,
                'book_isbn' => '9780009000033',
                'categories_id' => 2,
                'discount_percentage' => 10,
                'stock_on_hand' => 100,
                'stock_reserved' => 0,
                'status' => 1
            ],
            [
                'book_name' => "Fahrenheit 451",
                "author_id" => 11,
                "book_publisher" => "Havan Sample Publishing",
                "book_description" => "Fahrenheit 451 by Ray Bradbury. A dystopian fiction title for the Havan Bookstore collection.",
                "book_price" => 43.90,
                "book_pages" => "472 pages",
                "book_language" => "English",
                "book_quantity" => 40,
                "book_isbn" => "9780009000040",
                "categories_id" => 2,
                "discount_percentage" => 10,
                "stock_on_hand" => 100,
                "stock_reserved" => 0,
                "status" => 1
            ],
            [
                "book_name" => "The Handmaid's Tale",
                "author_id" => 12,
                "book_publisher" => "Havan Sample Publishing",
                "book_description" => "The Handmaid's Tale by Margaret Atwood. A dystopian fiction title for the Havan Bookstore collection.",
                "book_price" => 56.90,
                "book_pages" => "448 pages",
                "book_language" => "English",
                "book_quantity" => 47,
                "book_isbn" => "9780009000057",
                "categories_id" => 2,
                "discount_percentage" => 10,
                "stock_on_hand" => 100,
                "stock_reserved" => 0,
                "status" => 1
            ]

        ];
        foreach ($books as $book) {
            Books::updateOrCreate(['book_isbn' => $book['book_isbn']], $book);
        }

        $booksImages = [
            [
                'book_id' => 1,
                'path' => 'images/atomic_habits.jpg',
                'sort_order' => 1
            ],
            [
                'book_id' => 2,
                'path' => 'images/psychology_of_money.jpg',
                'sort_order' => 1
            ],
            [
                'book_id' => 3,
                'path' => 'images/subtle_art_of_not_giving_a_fuck.jpg',
                'sort_order' => 1
            ],
            [
                'book_id' => 4,
                'path' => 'images/7_habits_of_highly_effective_people.jpg',
                'sort_order' => 1
            ],
            [
                'book_id' => 5,
                'path' => 'images/thinking_fast_and_slow.jpg',
                'sort_order' => 1
            ]
        ];

        foreach ($booksImages as $bookImage) {
            Books_image::updateOrCreate(['path' => $bookImage['path']], $bookImage);
        }
        $admins = [
            [
                'first_name' => 'Goh',
                'last_name' => 'Zhihao',
                'email' => 'zhihaogoh719@gmail.com',
                'password' => 'unDa2i,y',
                'status' => '0',
                'admin_role' => 'super_admin',
                'phone_number' => '01110841073'
            ],
            [
                'first_name' => 'Def',
                'last_name' => 'def',
                'email' => 'Def@gmail.com',
                'password' => 'Def@12345',
                'status' => '0',
                'admin_role' => 'admin',
                'phone_number' => '01110841072'
            ]
        ];

        foreach ($admins as $admin) {
            Admin::updateOrCreate(['email' => $admin['email']], $admin);
        }
    }
}
