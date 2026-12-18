<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Reset the three tables (the users table is not touched)
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Borrowing::truncate();
        Book::truncate();
        Member::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // title, author, isbn, category, total copies
        $books = [
            ['Clean Code', 'Robert C. Martin', '9780132350884', 'Programming', 3],
            ['Old Atlas', 'Unknown', '9780000000002', 'Geography', 1],
            ['Introduction to Algorithms', 'Thomas H. Cormen', '9780000000003', 'Computer Science', 2],
            ['Database System Concepts', 'Abraham Silberschatz', '9780000000004', 'Computer Science', 2],
            ['Software Engineering', 'Ian Sommerville', '9780000000005', 'Computer Science', 3],
            ['Atomic Habits', 'James Clear', '9780000000006', 'Self-Development', 2],
            ['Islam and Secularism', 'Syed Muhammad Naquib Al-Attas', '9780000000007', 'Islamic Studies', 2],
            ['Python Crash Course', 'Eric Matthes', '9780000000008', 'Programming', 2],
            ['Sapiens', 'Yuval Noah Harari', '9780000000009', 'History', 2],
            ['The Alchemist', 'Paulo Coelho', '9780000000010', 'Fiction', 3],
            ['Laskar Pelangi', 'Andrea Hirata', '9780000000011', 'Fiction', 2],
            ['Network Fundamentals', 'Mark Dye', '9780000000012', 'Computer Science', 2],
        ];

        foreach ($books as [$title, $author, $isbn, $category, $copies]) {
            Book::create([
                'title' => $title, 'author' => $author, 'isbn' => $isbn,
                'category' => $category, 'copies_available' => $copies,
            ]);
        }

        // name, member_no, email, phone
        $members = [
            ['Aisyah', 'M001', 'aisyah@example.com', '0123456789'],
            ['Muhammad Haziq', 'M002', 'haziq@example.com', '0134567890'],
            ['Nur Farhana', 'M003', 'farhana@example.com', '0145678901'],
            ['Ahmad Irfan', 'M004', 'irfan@example.com', '0156789012'],
            ['Siti Aminah', 'M005', 'aminah@example.com', '0167890123'],
            ['Adam Hakimi', 'M006', 'hakimi@example.com', '0178901234'],
            ['Nurul Huda', 'M007', 'huda@example.com', '0189012345'],
            ['Farid Hamdan', 'M008', 'farid@example.com', '0190123456'],
        ];

        foreach ($members as [$name, $no, $email, $phone]) {
            Member::create([
                'name' => $name, 'member_no' => $no, 'email' => $email, 'phone' => $phone,
            ]);
        }

        // book title, member no, borrowed X days ago, returned Y days ago (null = still borrowed)
        $loans = [
            ['Clean Code', 'M003', 10, null],
            ['Old Atlas', 'M002', 20, null],
            ['Introduction to Algorithms', 'M004', 45, null], // overdue
            ['Database System Concepts', 'M005', 60, 35],
            ['Atomic Habits', 'M001', 25, 5],
            ['Islam and Secularism', 'M006', 8, null],
            ['Python Crash Course', 'M007', 40, 12],
            ['Sapiens', 'M008', 3, null],
        ];

        foreach ($loans as [$title, $memberNo, $borrowedAgo, $returnedAgo]) {
            $book = Book::where('title', $title)->first();
            $member = Member::where('member_no', $memberNo)->first();
            $borrowDate = now()->subDays($borrowedAgo);

            Borrowing::create([
                'book_id'     => $book->id,
                'member_id'   => $member->id,
                'borrow_date' => $borrowDate->toDateString(),
                'due_date'    => $borrowDate->copy()->addDays(30)->toDateString(),
                'return_date' => $returnedAgo === null ? null : now()->subDays($returnedAgo)->toDateString(),
                'status'      => $returnedAgo === null ? 'Borrowed' : 'Returned',
            ]);

            if ($returnedAgo === null) {
                $book->decrement('copies_available');
            }
        }
    }
}