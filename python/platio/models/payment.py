"""Модели платежей."""

from __future__ import annotations

from pydantic import BaseModel


class PaymentItem(BaseModel):
    """Позиция платежа (для чека)."""

    id: int | None = None
    description: str
    quantity: float
    price: float
    vat_code: int
    payment_subject: int
    payment_mode: int
    measurement_unit: int | None = None


class Receipt(BaseModel):
    """Фискальный чек."""

    id: int
    type: str
    status: str
    created_at: str | None = None


class Payment(BaseModel):
    """Платёж (краткая информация)."""

    id: int
    shop_id: int
    shop_title: str | None = None
    uuid: str | None = None
    external_id: str | None = None
    client: str | None = None
    amount: str
    currency: str
    status: int
    status_text: str | None = None
    payment_method: str | None = None
    description: str | None = None
    created_at: str | None = None
    paid_date: str | None = None


class PaymentDetail(Payment):
    """Платёж (детальная информация)."""

    commission: str | None = None
    card_brand: str | None = None
    card_number: str | None = None
    website_url: str | None = None
    hold_time: int | None = None
    language: str | None = None
    representation_type: int | None = None
    items: list[PaymentItem] = []
    receipts: list[Receipt] = []


class CreatePaymentRequest(BaseModel):
    """Запрос на создание платежа."""

    shop_id: int
    amount: float
    currency: str
    description: str
    client: str | None = None
    external_id: str | None = None
    website_url: str | None = None
    hold_time: int | None = None
    language: str | None = None
    representation_type: int | None = None
    expires_at: str | None = None
    items: list[PaymentItem] | None = None
