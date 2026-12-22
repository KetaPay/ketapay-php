<?php

// GENERATED from spec/v1.yaml by `composer generate`. Do not edit.

declare(strict_types=1);

namespace KetaPay\Models;

/**
 * Refund
 *
 * @property-read string $id
 * @property-read string $object
 * @property-read bool $livemode
 * @property-read string $escrow_id
 * @property-read string $milestone_id
 * @property-read int $amount
 * @property-read string $destination Where the money goes. `bank_account`: back to the bank account the buyer paid from, or one they chose on KetaPay's refund page. `card`: back to the card, once card payments open. `ketapay_balance`: a refund made before refunds went back to the bank.
 * @property-read string $status `processing`: on its way to the buyer's bank. `sent`: the bank has it. `failed`: it couldn't go back on its own; the money is safe with KetaPay and the buyer has been emailed to choose an account, after which it is `processing` again.
 * @property-read string|null $last4 Last 4 digits of the card or bank account
 * @property-read string|null $sent_at
 * @property-read string|null $failure_reason
 */
final class Refund extends \KetaPay\KetaPayObject
{
    protected const MATCH = ['object' => 'refund'];
}
