"""Модели баланса."""

from __future__ import annotations

from pydantic import BaseModel


class Balance(BaseModel):
    """Баланс магазина."""

    shop_id: int
    currency: str
    type: str
    balance: str
    hold: str
    available: str
