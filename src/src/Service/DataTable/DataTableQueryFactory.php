<?php

declare(strict_types=1);

namespace App\Service\DataTable;

use App\Dto\DataTableQuery;
use Symfony\Component\HttpFoundation\Request;

class DataTableQueryFactory
{
    public function fromRequest(Request $request, array $sortableColumns): DataTableQuery
    {
        $order = $request->query->all('order')[0] ?? null;

        return new DataTableQuery(
            search: trim((string) ($request->query->all('search')['value'] ?? '')),
            orderColumn: $sortableColumns[(int) ($order['column'] ?? 0)] ?? reset($sortableColumns),
            orderDirection: strtolower((string) ($order['dir'] ?? 'asc')) === 'desc' ? 'desc' : 'asc',
            start: max(0, $request->query->getInt('start', 0)),
            length: max(1, $request->query->getInt('length', 10)),
            draw: $request->query->getInt('draw', 0),
        );
    }
}
