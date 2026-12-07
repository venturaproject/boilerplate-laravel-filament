<?php

declare(strict_types=1);

namespace App\Infrastructure\ApiResource\Pagination;

/**
 * Extrae datos de paginación desde el contexto de Api Platform.
 */
final class PaginationContextExtractor
{
    /**
     * @param  array<string, mixed>  $context
     * @return array{int, int, int} [page, itemsPerPage, offset]
     */
    public static function extract(array $context): array
    {
        $filters = $context['filters'] ?? [];
        $filters = is_array($filters) ? $filters : [];

        $pageRaw = $filters['page'] ?? 1;
        $page = max(1, is_numeric($pageRaw) ? (int) $pageRaw : 1);

        /** @var int $defaultItemsPerPage */
        $defaultItemsPerPage = config('gestion.api.pagination_results');
        $itemsPerPageRaw = $filters['itemsPerPage'] ?? $defaultItemsPerPage;
        $itemsPerPage = is_numeric($itemsPerPageRaw) ? (int) $itemsPerPageRaw : $defaultItemsPerPage;

        return [$page, $itemsPerPage, ($page - 1) * $itemsPerPage];
    }
}
