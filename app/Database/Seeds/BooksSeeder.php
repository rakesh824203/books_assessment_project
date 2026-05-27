<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BooksSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $books = [
            ['title' => 'The Pragmatic Programmer',  'author' => 'Andrew Hunt',      'price' => 499.00, 'published_date' => '1999-10-30'],
            ['title' => 'Clean Code',                'author' => 'Robert C. Martin', 'price' => 599.00, 'published_date' => '2008-08-01'],
            ['title' => 'You Don\'t Know JS',        'author' => 'Kyle Simpson',     'price' => 350.00, 'published_date' => '2015-12-26'],
            ['title' => 'Refactoring',               'author' => 'Martin Fowler',    'price' => 799.00, 'published_date' => '2018-11-19'],
            ['title' => 'Designing Data-Intensive Applications', 'author' => 'Martin Kleppmann', 'price' => 899.00, 'published_date' => '2017-03-16'],
            ['title' => 'Atomic Habits',             'author' => 'James Clear',      'price' => 299.00, 'published_date' => '2018-10-16'],
            ['title' => 'Sapiens',                   'author' => 'Yuval Noah Harari','price' => 450.00, 'published_date' => '2014-09-04'],
            ['title' => 'The Lean Startup',          'author' => 'Eric Ries',        'price' => 399.00, 'published_date' => '2011-09-13'],
            ['title' => 'PHP Objects, Patterns and Practice', 'author' => 'Matt Zandstra', 'price' => 700.00, 'published_date' => '2016-12-29'],
            ['title' => 'Eloquent JavaScript',       'author' => 'Marijn Haverbeke', 'price' => 320.00, 'published_date' => '2018-12-04'],
            ['title' => 'Cracking the Coding Interview', 'author' => 'Gayle Laakmann McDowell', 'price' => 650.00, 'published_date' => '2015-07-01'],
            ['title' => 'Head First Design Patterns','author' => 'Eric Freeman',     'price' => 720.00, 'published_date' => '2004-10-25'],
        ];

        foreach ($books as &$b) {
            $b['cover_image'] = null;
            $b['_deleted']    = 0;
            $b['created_at']  = $now;
            $b['updated_at']  = $now;
        }

        $this->db->table('books')->insertBatch($books);
    }
}
