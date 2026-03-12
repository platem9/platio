"""Конфигурация Platio SDK."""

from __future__ import annotations

from dataclasses import dataclass, field


@dataclass(frozen=True)
class Config:
    """Настройки подключения к Platio API.

    Attributes:
        base_url: Базовый URL API.
        token: Bearer-токен авторизации.
        timeout: Таймаут HTTP-запросов в секундах.
    """

    token: str
    base_url: str = field(default="https://platio.by/api/v3")
    timeout: int = field(default=30)
