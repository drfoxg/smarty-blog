<?php

declare(strict_types=1);

namespace App\Helpers;

class Pagination
{
    private int $currentPage;
    private int $totalPages;
    private int $totalItems;
    private int $perPage;

    public function __construct(int $totalItems, int $perPage, int $currentPage)
    {
        $this->totalItems = $totalItems;
        $this->perPage    = $perPage;
        $this->totalPages = max(1, (int) ceil($totalItems / $perPage));
        $this->currentPage = max(1, min($currentPage, $this->totalPages));
    }

    public function getOffset(): int
    {
        return ($this->currentPage - 1) * $this->perPage;
    }

    /**
     * Возвращает массив для шаблона Smarty.
     */
    public function toArray(): array
    {
        return [
            'currentPage'  => $this->currentPage,
            'totalPages'   => $this->totalPages,
            'totalItems'   => $this->totalItems,
            'perPage'      => $this->perPage,
            'hasPrevious'  => $this->currentPage > 1,
            'hasNext'      => $this->currentPage < $this->totalPages,
            'previousPage' => $this->currentPage - 1,
            'nextPage'     => $this->currentPage + 1,
            'pages'        => $this->getPages(),
        ];
    }

    private function getPages(int $maxVisible = 5): array
    {
        if ($this->totalPages <= $maxVisible) {
            return range(1, $this->totalPages);
        }

        $half = (int) floor($maxVisible / 2);

        if ($this->currentPage <= $half + 1) {
            return range(1, $maxVisible);
        }

        if ($this->currentPage >= $this->totalPages - $half) {
            return range($this->totalPages - $maxVisible + 1, $this->totalPages);
        }

        return range($this->currentPage - $half, $this->currentPage + $half);
    }
}
