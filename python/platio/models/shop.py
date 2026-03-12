"""Модели магазинов."""

from __future__ import annotations

from pydantic import BaseModel


class Shop(BaseModel):
    """Магазин пользователя."""

    id: int
    title: str
    url: str | None = None
    status: int
    status_text: str
    allow_payments: bool
    allow_payouts: bool


class UpdatePaymentSettingsRequest(BaseModel):
    """Запрос на обновление настроек уведомлений о платежах."""

    callback_payment_url: str | None = None
    callback_events: dict[str, bool] | None = None


class UpdatePayoutSettingsRequest(BaseModel):
    """Запрос на обновление настроек уведомлений о выплатах."""

    callback_payout_url: str | None = None
    callback_events: dict[str, bool] | None = None
