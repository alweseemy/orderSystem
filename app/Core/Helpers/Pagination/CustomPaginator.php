<?php

declare(strict_types=1);

namespace App\Core\Helpers\Pagination;

use Illuminate\Pagination\LengthAwarePaginator;

final class CustomPaginator extends LengthAwarePaginator
{
    public function __construct($items, $total, $perPage, $currentPage = null, array $options = [])
    {
        parent::__construct($items, $total, $perPage, $currentPage, $options);
    }

    public function toArray(): array
    {
        return [
            'ok' => true,
            'code' => $this->options['code'],
            'message' => $this->options['message'],
            'direct' => $this->options['direct'],
            'pageNumber' => $this->currentPage() - 1,
            'totalPages' => ceil($this->total / $this->perPage()),
            'totalDataCount' => $this->total(),
            'timestamp' => $this->options['timestamp'] ?? null,
            'correlation_id' => $this->options['correlation_id'] ?? null,
            'data' => $this->items->toArray(),
        ];
    }
}
