<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            DB::table('course')->insert([
                [
                    'course_title' => 'Php',
                    'course_content' => 'Php Eğitim İçeriği',
                    'course_must' => 1,
                ],
                [
                    'course_title' => 'Bootstrap',
                    'course_content' => 'Bootstrap Eğitim İçeriği',
                    'course_must' => 2,
                ],
                [
                    'course_title' => 'JS',
                    'course_content' => 'JS Eğitim İçeriği',
                    'course_must' => 3,
                ],
                [
                    'course_title' => 'Laravel 12',
                    'course_content' => 'Laravel 12 Eğitim İçeriği',
                    'course_must' => 4,
                ]
            ]);
    }
}
