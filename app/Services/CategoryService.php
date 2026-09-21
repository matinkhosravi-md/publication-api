<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Category\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Kalnoy\Nestedset\Collection;

class CategoryService extends BaseService
{

    /**
     * CategoryService constructor.
     *
     * @param CategoryRepositoryInterface $repository
     */
    public function __construct(CategoryRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    /**
     * @return Collection
     */
    public function getRootCategories(): Collection
    {
        return $this->repository->getRootCategories();
    }

    /**
     * @param string $category
     *
     * @return Collection|null
     */
    public function getCategoryChildren(string $category): ?Collection
    {
        return $this->repository->getCategoryChildren($category);
    }

    /**
     * @param string $category
     *
     * @return Category|null
     */
    public function findCategoryParent(string $category): ?Category
    {
        return $this->repository->findCategoryParent($category);
    }

    /**
     * @param string $category
     *
     * @return Collection|null
     */
    public function getCategoryDescendants(string $category): ?Collection
    {
        return $this->repository->getCategoryDescendants($category);
    }

    /**
     * @param string $category
     *
     * @return mixed
     */
    public function getCategoryAncestors(string $category)
    {
        return $this->repository->getCategoryAncestors($category);
    }


    /**
     * @param string $key
     * @param string $type
     * @return mixed
     */
    public function search(string $key , string $type)
    {
        return $this->repository->search($key , $type);
    }

    /**
     * @param $id
     * @return Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public function filterByField($id)
    {
        return $this->repository->filterByField($id);
    }

    public function readAll()
    {
        return $this->repository->readAll();
    }
}
