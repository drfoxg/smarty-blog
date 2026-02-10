<?php

declare(strict_types=1);

namespace Database\Seeders;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        (new CategorySeeder())->run();
        (new PostSeeder())->run();

        echo "\nСидинг завершён!\n";
    }
}
