<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LibrarySeeder extends Seeder
{
    public function run()
    {

        DB::table('library_issues')->insert([
            ['book_id' => 1, 'student_id' => 1, 'issue_date' => '2025-10-01', 'due_date' => '2025-10-10', 'return_date' => '2025-10-09', 'fine' => 0.00, 'status' => 'returned'],
            ['book_id' => 3, 'student_id' => 1, 'issue_date' => '2025-10-11', 'due_date' => '2025-10-20', 'return_date' => null, 'fine' => 0.00, 'status' => 'issued'],
            ['book_id' => 2, 'student_id' => 1, 'issue_date' => '2025-10-05', 'due_date' => '2025-10-15', 'return_date' => '2025-10-17', 'fine' => 10.00, 'status' => 'returned'],
        ]);
    }
}

