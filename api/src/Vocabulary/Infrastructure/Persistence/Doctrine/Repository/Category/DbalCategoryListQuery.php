<?php

declare(strict_types=1);

namespace App\Vocabulary\Infrastructure\Persistence\Doctrine\Repository\Category;

use App\Shared\Infrastructure\Doctrine\DbalRow;
use App\Vocabulary\Domain\Category\Service\Query\CategoryListQuery;
use App\Vocabulary\Domain\Category\UseCase\List\Model\CategoryListItem;
use Doctrine\DBAL\Connection;

final readonly class DbalCategoryListQuery implements CategoryListQuery
{
    public function __construct(private Connection $connection)
    {
    }

    public function list(): array
    {
        $rows = $this->connection->fetchAllAssociative(
            'SELECT c.code, c.label, COUNT(w.id) AS word_count
             FROM category c
             LEFT JOIN word w ON w.category_code = c.code
             GROUP BY c.code, c.label
             ORDER BY c.code',
        );

        return array_map(
            static fn (array $row): CategoryListItem => new CategoryListItem(
                DbalRow::string($row, 'code'),
                DbalRow::string($row, 'label'),
                DbalRow::int($row, 'word_count'),
            ),
            $rows,
        );
    }
}
