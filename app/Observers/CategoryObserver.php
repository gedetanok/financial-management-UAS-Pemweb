<?php

namespace App\Observers;

use App\Models\Category;
use App\Services\ActivityLoggerService;

class CategoryObserver
{
    protected ActivityLoggerService $logger;
    protected array $originalAttributes = [];

    public function __construct(ActivityLoggerService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Handle the Category "created" event.
     */
    public function created(Category $category): void
    {
        $description = "Membuat kategori baru: {$category->name} ({$category->type})";
        $this->logger->logCreate($category, $description);
    }

    /**
     * Handle the Category "updating" event.
     */
    public function updating(Category $category): void
    {
        $this->originalAttributes[$category->id] = $category->getOriginal();
    }

    /**
     * Handle the Category "updated" event.
     */
    public function updated(Category $category): void
    {
        $originalAttributes = $this->originalAttributes[$category->id] ?? [];

        if (!empty($originalAttributes)) {
            $this->logger->logUpdate($category, $originalAttributes);
            unset($this->originalAttributes[$category->id]);
        }
    }

    /**
     * Handle the Category "deleting" event.
     */
    public function deleting(Category $category): void
    {
        $description = "Menghapus kategori: {$category->name} ({$category->type})";
        $this->logger->logDelete($category, $description);
    }
}
