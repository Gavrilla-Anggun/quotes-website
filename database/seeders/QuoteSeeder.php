<?php

namespace Database\Seeders;

use App\Models\Quote;
use Illuminate\Database\Seeder;

class QuoteSeeder extends Seeder
{
    public function run()
    {
        $quotes = [
            [
                'content' => 'The only way to do great work is to love what you do.',
                'author' => 'Steve Jobs',
                'category' => 'motivasi'
            ],
            [
                'content' => 'Life is what happens when you\'re busy making other plans.',
                'author' => 'John Lennon',
                'category' => 'kehidupan'
            ],
            [
                'content' => 'The future belongs to those who believe in the beauty of their dreams.',
                'author' => 'Eleanor Roosevelt',
                'category' => 'inspirasi'
            ],
            [
                'content' => 'Success is not final, failure is not fatal: it is the courage to continue that counts.',
                'author' => 'Winston Churchill',
                'category' => 'sukses'
            ],
            [
                'content' => 'To love and be loved is to feel the sun from both sides.',
                'author' => 'David Viscott',
                'category' => 'cinta'
            ],
            [
                'content' => 'In the middle of difficulty lies opportunity.',
                'author' => 'Albert Einstein',
                'category' => 'inspirasi'
            ],
        ];

        foreach ($quotes as $quote) {
            Quote::create($quote);
        }
    }
}