<?php

namespace Platio\Sdk\Model;

class PaymentDetail extends Payment
{
    public function __construct(
        int $id,
        int $shop_id,
        string $shop_title,
        string $uuid,
        string $external_id,
        string $client,
        string $amount,
        string $currency,
        int $status,
        string $status_text,
        ?string $payment_method,
        string $description,
        string $created_at,
        ?string $paid_date,
        public readonly ?string $commission,
        public readonly ?string $card_brand,
        public readonly ?string $card_number,
        public readonly ?string $website_url,
        public readonly ?int $hold_time,
        public readonly string $language,
        public readonly ?int $representation_type,
        public readonly array $items,
        public readonly array $receipts
    ) {
        parent::__construct(
            $id,
            $shop_id,
            $shop_title,
            $uuid,
            $external_id,
            $client,
            $amount,
            $currency,
            $status,
            $status_text,
            $payment_method,
            $description,
            $created_at,
            $paid_date
        );
    }

    public static function fromArray(array $data): self
    {
        $payment = new Payment(
            $data['id'],
            $data['shop_id'],
            $data['shop_title'],
            $data['uuid'],
            $data['external_id'] ?? '',
            $data['client'],
            $data['amount'],
            $data['currency'],
            $data['status'],
            $data['status_text'],
            $data['payment_method'] ?? null,
            $data['description'],
            $data['created_at'],
            $data['paid_date'] ?? null
        );

        return new self(
            $payment->id,
            $payment->shop_id,
            $payment->shop_title,
            $payment->uuid,
            $payment->external_id,
            $payment->client,
            $payment->amount,
            $payment->currency,
            $payment->status,
            $payment->status_text,
            $payment->payment_method,
            $payment->description,
            $payment->created_at,
            $payment->paid_date,
            $data['commission'] ?? null,
            $data['card_brand'] ?? null,
            $data['card_number'] ?? null,
            $data['website_url'] ?? null,
            $data['hold_time'] ?? null,
            $data['language'] ?? 'ru',
            $data['representation_type'] ?? null,
            array_map(fn($item) => PaymentItem::fromArray($item), $data['items'] ?? []),
            array_map(fn($receipt) => Receipt::fromArray($receipt), $data['receipts'] ?? [])
        );
    }
}