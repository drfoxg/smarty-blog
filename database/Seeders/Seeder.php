<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Core\Database;

abstract class Seeder
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    abstract public function run(): void;

    protected function truncate(string $table): void
    {
        $this->db->query("SET FOREIGN_KEY_CHECKS = 0");
        $this->db->query("TRUNCATE TABLE {$table}");
        $this->db->query("SET FOREIGN_KEY_CHECKS = 1");
    }
}
