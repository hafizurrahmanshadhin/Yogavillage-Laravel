<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            ['question' => 'What is Laravel?', 'answer' => 'Laravel is a PHP framework for web artisans.', 'status' => 'active'],
            ['question' => 'How do I install Laravel?', 'answer' => 'You can install Laravel using Composer by running "composer create-project --prefer-dist laravel/laravel laravel-app".', 'status' => 'active'],
            ['question' => 'What is Eloquent?', 'answer' => 'Eloquent is Laravels ORM (Object-Relational Mapper) for interacting with the database.', 'status' => 'active'],
            ['question' => 'How do I define a route in Laravel?', 'answer' => 'Routes can be defined in the routes/web.php file using the Route facade.', 'status' => 'active'],
            ['question' => 'What are Laravel migrations?', 'answer' => 'Migrations are like version control for your database, allowing you to define and share the structure of your database.', 'status' => 'active'],
            ['question' => 'How do I use Laravel’s Blade templating engine?', 'answer' => 'Blade templates are stored in the resources/views directory and have a .blade.php extension.', 'status' => 'active'],
            ['question' => 'What is middleware in Laravel?', 'answer' => 'Middleware is used to filter HTTP requests entering your application.', 'status' => 'active'],
            ['question' => 'How can I send emails in Laravel?', 'answer' => 'Laravel provides a clean API for sending emails using the Mail facade.', 'status' => 'active'],
            ['question' => 'What is Laravel’s service container?', 'answer' => 'The service container is a powerful tool for managing class dependencies and performing dependency injection.', 'status' => 'active'],
            ['question' => 'How do I handle form validation in Laravel?', 'answer' => 'Form validation can be handled using request validation or the Validator facade.', 'status' => 'active'],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq); // Make sure you have a Faq model with fillable properties
        }
    }
}
