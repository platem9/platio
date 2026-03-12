"""Модели выплат."""

from __future__ import annotations

from pydantic import BaseModel


class Payout(BaseModel):
    """Выплата (краткая информация)."""

    id: int
    shop_id: int
    shop_title: str | None = None
    amount: str
    currency: str
    status: int
    status_text: str | None = None
    recipient: str | None = None
    payment_account: str | None = None
    bank_name: str | None = None
    created_at: str | None = None


class PayoutDetail(Payout):
    """Выплата (детальная информация)."""

    bic: str | None = None
    inn: str | None = None
    payment_purpose: str | None = None
    commission: str | None = None
    paid_date: str | None = None


class CreatePayoutRequest(BaseModel):
    """Запрос на создание выплаты."""

    shop_id: int
    amount: float
    currency: str
    bic: str
    inn: str
    bank_name: str
    recipient: str
    payment_account: str
