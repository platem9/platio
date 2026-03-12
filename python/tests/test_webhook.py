"""Тесты WebhookHandler."""

import json
from types import SimpleNamespace

from platio.models.webhook import WebhookPayload
from platio.webhook import WebhookHandler


class TestWebhookHandler:
    PAYLOAD_SUCCESS = {
        "id": 123,
        "amount": "1500.00",
        "currency": "rub",
        "uuid": "order-123",
        "payment_status": "success",
    }

    PAYLOAD_CANCEL = {
        "id": 456,
        "amount": "2000.00",
        "currency": "rub",
        "uuid": "order-456",
        "payment_status": "cancel",
    }

    def test_parse_string(self) -> None:
        handler = WebhookHandler()
        payload = handler.parse(json.dumps(self.PAYLOAD_SUCCESS))
        assert isinstance(payload, WebhookPayload)
        assert payload.id == 123
        assert payload.amount == "1500.00"
        assert payload.currency == "rub"
        assert payload.uuid == "order-123"
        assert payload.payment_status == "success"

    def test_parse_bytes(self) -> None:
        handler = WebhookHandler()
        raw = json.dumps(self.PAYLOAD_CANCEL).encode("utf-8")
        payload = handler.parse(raw)
        assert payload.id == 456
        assert payload.payment_status == "cancel"

    def test_is_success(self) -> None:
        handler = WebhookHandler()
        payload = handler.parse(json.dumps(self.PAYLOAD_SUCCESS))
        assert payload.is_success is True
        assert payload.is_canceled is False

    def test_is_canceled(self) -> None:
        handler = WebhookHandler()
        payload = handler.parse(json.dumps(self.PAYLOAD_CANCEL))
        assert payload.is_success is False
        assert payload.is_canceled is True

    def test_parse_from_request_flask_style(self) -> None:
        """Имитация Flask-запроса (request.data)."""
        handler = WebhookHandler()
        request = SimpleNamespace(data=json.dumps(self.PAYLOAD_SUCCESS).encode())
        payload = handler.parse_from_request(request)
        assert payload.id == 123
        assert payload.is_success is True

    def test_parse_from_request_django_style(self) -> None:
        """Имитация Django-запроса (request.body)."""
        handler = WebhookHandler()
        request = SimpleNamespace(body=json.dumps(self.PAYLOAD_CANCEL).encode())
        payload = handler.parse_from_request(request)
        assert payload.id == 456
        assert payload.is_canceled is True

    def test_parse_invalid_json(self) -> None:
        handler = WebhookHandler()
        try:
            handler.parse("not-a-json")
            assert False, "Должно быть исключение"
        except (json.JSONDecodeError, ValueError):
            pass
