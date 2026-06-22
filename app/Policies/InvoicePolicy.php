<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

/**
 * Invoices are staff-only artefacts. Cashiers and admins manage day-to-day
 * invoicing; voiding (which reverses a financial document) is restricted to
 * admins. Customer access to their own invoices is added with the portal later.
 */
class InvoicePolicy
{
    public function before(User $user): ?bool
    {
        return $user->is_active ? null : false;
    }

    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $user->isStaff();
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->isStaff() && $invoice->status->isEditable();
    }

    public function issue(User $user, Invoice $invoice): bool
    {
        return $user->isStaff() && $invoice->status->isEditable();
    }

    public function pay(User $user, Invoice $invoice): bool
    {
        return $user->isStaff();
    }

    public function download(User $user, Invoice $invoice): bool
    {
        return $user->isStaff() && $invoice->hasPdf();
    }

    public function void(User $user, Invoice $invoice): bool
    {
        return $user->isAdmin();
    }
}
