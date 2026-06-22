<?php

namespace App\Observers;

use App\Helpers\AuditLogger;
use App\Models\Category;

class CategoryObserver
{
    public function created(Category $category): void
    {
        AuditLogger::log('create', 'categories', $category->id, null, $category->toArray());
    }

    public function updated(Category $category): void
    {
        AuditLogger::log('update', 'categories', $category->id, $category->getOriginal(), $category->getChanges());
    }

    public function deleted(Category $category): void
    {
        AuditLogger::log('delete', 'categories', $category->id, $category->toArray(), null);
    }
}
