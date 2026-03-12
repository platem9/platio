"""Модели уведомлений."""

from __future__ import annotations

from pydantic import BaseModel


class Notification(BaseModel):
    """Уведомление пользователя."""

    id: str
    user_text: str
    read_at: str | None = None
    created_at: str | None = None
