<?php
// src/Repository/CategoryRecipeRepository.php

namespace App\Repository;

use App\Entity\CategoryRecipe;
use App\Entity\HmaService;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CategoryRecipe>
 */
class CategoryRecipeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CategoryRecipe::class);
    }

    // ==================== MÉTHODES DE COMPTAGE ====================

    public function countActive(HmaService $hmaService): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->andWhere('c.hma_service = :service')
            ->setParameter('service', $hmaService)
            ->andWhere('c.is_active = :isActive')
            ->setParameter('isActive', true)
            ->andWhere('c.subscription_active = :subActive')
            ->setParameter('subActive', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countSubscriptionInactive(HmaService $hmaService): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->andWhere('c.hma_service = :service')
            ->setParameter('service', $hmaService)
            ->andWhere('c.subscription_active = :subActive')
            ->setParameter('subActive', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countSubscriptionActive(HmaService $hmaService): int
    {
        return (int) $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->andWhere('c.hma_service = :service')
            ->setParameter('service', $hmaService)
            ->andWhere('c.subscription_active = :subActive')
            ->setParameter('subActive', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countFiltered(
        HmaService $hmaService,
        string $status = 'all',
        string $type = 'all',
        string $subStatus = 'all',
        string $search = '',
        ?int $promotionId = null
    ): int {
        $qb = $this->getFilteredQueryBuilder($hmaService, $status, $type, $subStatus, $search, $promotionId);
        return (int) $qb->select('COUNT(c.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    // ==================== MÉTHODES DE RECHERCHE PAGINÉE ====================

    private function getFilteredQueryBuilder(
        HmaService $hmaService,
        string $status = 'all',
        string $type = 'all',
        string $subStatus = 'all',
        string $search = '',
        ?int $promotionId = null
    ): QueryBuilder {
        $qb = $this->createQueryBuilder('c')
            ->andWhere('c.hma_service = :service')
            ->setParameter('service', $hmaService);

        if ($status === 'active') {
            $qb->andWhere('c.is_active = :active')->setParameter('active', true);
        } elseif ($status === 'inactive') {
            $qb->andWhere('c.is_active = :active')->setParameter('active', false);
        }

        if ($type === 'main') {
            $qb->andWhere('c.parent IS NULL');
        } elseif ($type === 'sub') {
            $qb->andWhere('c.parent IS NOT NULL');
        }

        if ($subStatus === 'active') {
            $qb->andWhere('c.subscription_active = :subActive')->setParameter('subActive', true);
        } elseif ($subStatus === 'inactive') {
            $qb->andWhere('c.subscription_active = :subActive')->setParameter('subActive', false);
        }

        if (!empty($search)) {
            $qb->leftJoin('c.parent', 'p')
                ->andWhere('c.name LIKE :search OR c.description LIKE :search OR p.name LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($promotionId) {
            $qb->leftJoin('c.promotionCategoryRecipes', 'pcr')
               ->leftJoin('pcr.promotion', 'promo')
               ->andWhere('promo.id = :promoId')
               ->setParameter('promoId', $promotionId);
        }

        return $qb;
    }

    public function findFilteredPaginated(
        HmaService $hmaService,
        string $status = 'all',
        string $type = 'all',
        string $subStatus = 'all',
        string $search = '',
        int $page = 1,
        int $limit = 12,
        ?int $promotionId = null
    ): Paginator {
        $qb = $this->getFilteredQueryBuilder($hmaService, $status, $type, $subStatus, $search, $promotionId)
            ->orderBy('c.created_at', 'DESC');

        return $this->paginate($qb->getQuery(), $page, $limit);
    }

    private function paginate($query, int $page, int $limit): Paginator
    {
        $paginator = new Paginator($query);
        $paginator->getQuery()
            ->setFirstResult($limit * ($page - 1))
            ->setMaxResults($limit);

        return $paginator;
    }

    // ==================== MÉTHODES HIÉRARCHIQUES ====================

    /**
     * Récupère les catégories racines (sans parent) avec leur nombre de recettes
     */
    public function findHierarchicalCategoriesWithCount(): array
    {
        $categories = $this->findBy(['parent' => null], ['name' => 'ASC']);
        $result = [];

        foreach ($categories as $category) {
            $result[] = $this->buildCategoryNode($category);
        }

        return $result;
    }

    /**
     * Construit un nœud de catégorie avec ses enfants
     */
    private function buildCategoryNode(CategoryRecipe $category): array
    {
        $node = [
            'id' => (int) $category->getId(),                    // ✅ cast en int
            'name' => $category->getName() ?? '',                // ✅ fallback string
            'recipeCount' => $this->countRecipesInCategoryHierarchy($category),
            'level' => $category->getHierarchyLevel(),
            'isParent' => $category->getChildren()->count() > 0,
            'children' => []
        ];

        foreach ($category->getChildren() as $child) {
            if ($child->isActive()) {
                $node['children'][] = $this->buildCategoryNode($child);
            }
        }

        return $node;
    }

    /**
     * Compte le nombre total de recettes dans une catégorie et ses sous-catégories
     */
    private function countRecipesInCategoryHierarchy(CategoryRecipe $category): int
    {
        $ids = $this->getCategoryIdsRecursive($category);
        if (empty($ids)) {
            return 0;
        }

        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select('COUNT(r.id)')
            ->from('App\Entity\Recipe', 'r')
            ->join('r.category', 'c')
            ->where($qb->expr()->in('c.id', $ids));

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * Récupère récursivement tous les IDs d'une catégorie et de ses descendants
     *
     * @return int[]
     */
    private function getCategoryIdsRecursive(CategoryRecipe $category): array
    {
        $ids = [];

        // ✅ Ne pas ajouter null
        $categoryId = $category->getId();
        if ($categoryId !== null) {
            $ids[] = $categoryId;
        }

        foreach ($category->getChildren() as $child) {
            if ($child->isActive()) {
                $ids = array_merge($ids, $this->getCategoryIdsRecursive($child));
            }
        }

        return $ids;
    }

    // ==================== NOUVELLES MÉTHODES POUR LE SELECT HIÉRARCHIQUE ====================

    /**
     * Récupère toutes les catégories avec leur niveau hiérarchique pour l'affichage dans un select
     * Retourne un tableau plat avec l'indentation
     */
    public function getCategoriesForSelect(HmaService $hmaService): array
    {
        $categories = $this->createQueryBuilder('c')
            ->where('c.hma_service = :service')
            ->setParameter('service', $hmaService)
            ->andWhere('c.is_active = true')
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();

        // Organiser les catégories par parent
        $grouped = [];
        foreach ($categories as $category) {
            $categoryId = $category->getId();
            if ($categoryId === null) {
                continue;
            }

            $parentId = $category->getParent() ? $category->getParent()->getId() : null;
            $key = $parentId ?? 'root'; // ✅ clé string pour éviter null
            if (!isset($grouped[$key])) {
                $grouped[$key] = [];
            }
            $grouped[$key][] = $category;
        }

        // Construire la liste plate avec indentation
        $result = [];
        if (isset($grouped['root'])) {
            foreach ($grouped['root'] as $parent) {
                $this->addCategoryWithChildren($result, $parent, $grouped, 0);
            }
        }

        return $result;
    }

    /**
     * Ajoute récursivement une catégorie et ses enfants avec indentation
     */
    private function addCategoryWithChildren(array &$result, CategoryRecipe $category, array $grouped, int $level): void
    {
        $categoryId = $category->getId();
        if ($categoryId === null) {
            return;
        }

        // Compter les recettes dans cette catégorie uniquement (sans les enfants)
        $recipeCount = (int) $this->getEntityManager()->createQueryBuilder()
            ->select('COUNT(r.id)')
            ->from('App\Entity\Recipe', 'r')
            ->where('r.category = :category')
            ->setParameter('category', $category)
            ->getQuery()
            ->getSingleScalarResult();

        $result[] = [
            'id' => $categoryId,
            'name' => $category->getName() ?? '',
            'level' => $level,
            'recipeCount' => $recipeCount,
            'isParent' => isset($grouped[$categoryId]) && count($grouped[$categoryId]) > 0
        ];

        if (isset($grouped[$categoryId])) {
            foreach ($grouped[$categoryId] as $child) {
                if ($child->isActive()) {
                    $this->addCategoryWithChildren($result, $child, $grouped, $level + 1);
                }
            }
        }
    }

    /**
     * Récupère toutes les catégories (plates) pour un select simple
     */
    public function findAllForSelect(HmaService $hmaService): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.id, c.name')
            ->where('c.hma_service = :service')
            ->setParameter('service', $hmaService)
            ->andWhere('c.is_active = true')
            ->orderBy('c.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}