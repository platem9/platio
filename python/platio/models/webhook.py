"""Модель webhook-уведомления."""

from __future__ import annotations

from pydantic import BaseModel


class WebhookPayload(BaseModel):
    """Payload вебхука от Platio.

    Приходит POST JSON на callback URL магазина.
    """

    id: int
    amount: str
    currency: str
    uuid: str
    payment_status: str

    @property
    def is_success(self) -> bool:
        """Платёж успешно завершён."""
        return self.payment_status == "success"

    @property
    def is_canceled(self) -> bool:
        """Платёж отменён."""
        return self.payment_status == "cancel"
