<?php

namespace Platio\Sdk\Model;

class PayoutDetail extends Payout
{
    public function __construct(
        int $id,
        int $shop_id,
        string $shop_title,
        string $amount,
        string $currency,
        int $status,
        string $status_text,
        string $recipient,
        string $payment_account,
        string $bank_name,
        string $created_at,
        public readonly string $bic,
        public readonly string $inn,
        public readonly string $payment_purpose,
        public readonly ?string $commission,
        public readonly ?string $paid_date
    ) {
        parent::__construct(
            $id,
            $shop_id,
            $shop_title,
            $amount,
            $currency,
            $status,
            $status_text,
            $recipient,
            $payment_account,
            $bank_name,
            $created_at
        );
    }

    public static function fromArray(array $data): self
    {
        $payout = new Payout(
            $data['id'],
            $data['shop_id'],
            $data['shop_title'],
            $data['amount'],
            $data['currency'],
            $data['status'],
            $data['status_text'],
            $data['recipient'],
            $data['payment_account'],
            $data['bank_name'],
            $data['created_at']
        );

        return new self(
            $payout->id,
            $payout->shop_id,
            $payout->shop_title,
            $payout->amount,
            $payout->currency,
            $payout->status,
            $payout->status_text,
            $payout->recipient,
            $payout->payment_account,
            $payout->bank_name,
            $payout->created_at,
            $data['bic'],
            $data['inn'],
            $data['payment_purpose'],
            $data['commission'] ?? null,
            $data['paid_date'] ?? null
        );
    }
}