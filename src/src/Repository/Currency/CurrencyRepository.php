<?php

declare(strict_types=1);

namespace App\Repository\Currency;

use App\Dto\DataTableQuery;
use App\Entity\Currency\Currency;
use App\Entity\Currency\CurrencyRate;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CurrencyRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
    )
    {
        parent::__construct($registry, Currency::class);
    }

    public function findForDataTable(DataTableQuery $query): array
    {
        return [
            'data' => $this->findFilteredRecords($query),
            'count_filtered' => $this->countFiltered($query->search),
            'count_all' => $this->countAll(),
        ];
    }

    private function findFilteredRecords(DataTableQuery $query): array
    {
        $qb = $this->createFilteredQueryBuilder($query->search)
            ->select('c.id AS id')
            ->addSelect('c.name AS name')
            ->addSelect('c.code AS code')
            ->addSelect('latest.value AS value');

        $subQb = $this->getEntityManager()->createQueryBuilder()
            ->select('MAX(rate_max.date)')
            ->from(CurrencyRate::class, 'rate_max')
            ->where('rate_max.currency = c');

        $qb->leftJoin('c.rates', 'latest', 'WITH', sprintf('latest.date = (%s)', $subQb->getDQL()));

        $orderBy = match ($query->orderColumn) {
            'code' => 'c.code',
            'value' => 'latest.value',
            default => 'c.name',
        };

        return $qb
            ->orderBy($orderBy, $query->orderDirection)
            ->addOrderBy('c.id', 'ASC')
            ->setFirstResult($query->start)
            ->setMaxResults($query->length)
            ->getQuery()
            ->getArrayResult();
    }

    private function createFilteredQueryBuilder(string $search)
    {
        $search = mb_strtolower(trim($search));
        $qb = $this->createQueryBuilder('c');

        if ($search === '') {
            return $qb;
        }

        return $qb
            ->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('LOWER(c.name)', ':search'),
                    $qb->expr()->like('LOWER(c.code)', ':search'),
                )
            )
            ->setParameter('search', '%' . $search . '%');
    }

    private function countAll(): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function countFiltered(string $search): int
    {
        $qb = $this->createFilteredQueryBuilder($search)
            ->select('COUNT(c.id)');

        return (int) $qb->getQuery()->getSingleScalarResult();
    }
}
