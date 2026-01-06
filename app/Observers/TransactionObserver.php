<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Services\ActivityLoggerService;

class TransactionObserver
{
    protected ActivityLoggerService $logger;
    protected array $originalAttributes = [];

    public function __construct(ActivityLoggerService $logger)
    {
        $this->logger = $logger;
    }

    /**
     * Handle the Transaction "creating" event.
     * Store original attributes before create.
     */
    public function creating(Transaction $transaction): void
    {
        // Nothing to do before create
    }

    /**
     * Handle the Transaction "created" event.
     */
    public function created(Transaction $transaction): void
    {
        $category = $transaction->category;
        $description = "Membuat transaksi baru: {$transaction->type} - {$category->name} sebesar {$transaction->formatted_amount}";

        $this->logger->logCreate($transaction, $description);
    }

    /**
     * Handle the Transaction "updating" event.
     * Store original attributes before update.
     */
    public function updating(Transaction $transaction): void
    {
        $this->originalAttributes[$transaction->id] = $transaction->getOriginal();
    }

    /**
     * Handle the Transaction "updated" event.
     */
    public function updated(Transaction $transaction): void
    {
        $originalAttributes = $this->originalAttributes[$transaction->id] ?? [];

        if (!empty($originalAttributes)) {
            $this->logger->logUpdate($transaction, $originalAttributes);
            unset($this->originalAttributes[$transaction->id]);
        }
    }

    /**
     * Handle the Transaction "deleting" event.
     */
    public function deleting(Transaction $transaction): void
    {
        $category = $transaction->category;
        $description = "Menghapus transaksi: {$transaction->type} - {$category->name} sebesar {$transaction->formatted_amount}";

        $this->logger->logDelete($transaction, $description);
    }
}
