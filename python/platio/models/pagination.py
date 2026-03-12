"""Модели пагинации."""

from __future__ import annotations

from pydantic import BaseModel


class CursorPaginationMeta(BaseModel):
    """Метаданные курсорной пагинации."""

    per_page: int
    next_cursor: str | None = None
    prev_cursor: str | None = None
    has_more: bool


class PagePaginationMeta(BaseModel):
    """Метаданные постраничной пагинации."""

    current_page: int
    last_page: int
    per_page: int
    total: int
