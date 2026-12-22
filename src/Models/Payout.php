<?php

// GENERATED from spec/v1.yaml by `composer generate`. Do not edit.

declare(strict_types=1);

namespace KetaPay\Models;

/**
 * Payout
 *
 * @property-read string $id
 * @property-read string $object
 * @property-read bool $livemode
 * @property-read string $escrow_id
 * @property-read string $milestone_id
 * @property-read int $amount
 * @property-read string $status `awaiting_verification`: no longer used for new payouts. KetaPay doesn't hold a platform's sellers for its own verification, since the platform vets its customers; only a payout held before that change can still show it. `awaiting_account`: in the seller's KetaPay balance until they confirm a payout account. `processing`: transfer started. `sent`: reached the bank. `failed`: rejected by the bank and back in the seller's balance.
 * @property-read string|null $bank_name
 * @property-read string|null $account_number_last4
 * @property-read string|null $sent_at
 * @property-read string|null $failure_reason
 * @property-read string|null $verification_url Where the seller verifies, only while the payout is `awaiting_verification` (a payout held before KetaPay stopped holding platform sellers). Null in every other status, which is every new payout. To offer KetaPay's verification to a seller, create a link with `POST /verification_links`.
 */
final class Payout extends \KetaPay\KetaPayObject
{
    protected const MATCH = ['object' => 'payout'];
}
