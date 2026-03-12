"""Тесты моделей Platio SDK."""

from pydantic import ValidationError as PydanticValidationError

from platio.models import (
    Balance,
    BreakdownItem,
    CreatePaymentRequest,
    CreatePayoutRequest,
    CursorPaginationMeta,
    DailyStat,
    Notification,
    PagePaginationMeta,
    Payment,
    PaymentDetail,
    PaymentItem,
    Payout,
    PayoutDetail,
    PeriodInfo,
    Receipt,
    Shop,
    Statistics,
    StatisticsBreakdown,
    StatisticsKpi,
    UpdatePaymentSettingsRequest,
    UpdatePayoutSettingsRequest,
    WebhookPayload,
)


class TestShop:
    def test_parse(self) -> None:
        shop = Shop.model_validate(
            {
                "id": 1,
                "title": "Мой магазин",
                "url": "https://myshop.com",
                "status": 1,
                "status_text": "Работает",
                "allow_payments": True,
                "allow_payouts": True,
            }
        )
        assert shop.id == 1
        assert shop.title == "Мой магазин"
        assert shop.allow_payments is True


class TestBalance:
    def test_parse(self) -> None:
        balance = Balance.model_validate(
            {
                "shop_id": 1,
                "currency": "rub",
                "type": "Основной",
                "balance": "15000.50",
                "hold": "2000.00",
                "available": "13000.50",
            }
        )
        assert balance.shop_id == 1
        assert balance.balance == "15000.50"


class TestPayment:
    def test_parse(self) -> None:
        payment = Payment.model_validate(
            {
                "id": 123,
                "shop_id": 1,
                "shop_title": "Мой магазин",
                "uuid": "a1b2c3d4",
                "external_id": "order-123",
                "client": "client@email.com",
                "amount": "1500.00",
                "currency": "rub",
                "status": 3,
                "status_text": "Обработан",
                "payment_method": "card",
                "description": "Оплата заказа",
                "created_at": "2026-03-10T12:00:00Z",
                "paid_date": "2026-03-10T12:05:00Z",
            }
        )
        assert payment.id == 123
        assert payment.amount == "1500.00"
        assert payment.payment_method == "card"

    def test_nullable_fields(self) -> None:
        payment = Payment.model_validate(
            {
                "id": 1,
                "shop_id": 1,
                "amount": "100.00",
                "currency": "rub",
                "status": 0,
            }
        )
        assert payment.payment_method is None
        assert payment.paid_date is None


class TestPaymentDetail:
    def test_parse_with_items(self) -> None:
        detail = PaymentDetail.model_validate(
            {
                "id": 123,
                "shop_id": 1,
                "amount": "1500.00",
                "currency": "rub",
                "status": 3,
                "commission": "45.00",
                "card_brand": "visa",
                "card_number": "4111****1111",
                "language": "ru",
                "items": [
                    {
                        "id": 1,
                        "description": "Товар 1",
                        "quantity": 2,
                        "price": 750.00,
                        "vat_code": 1,
                        "payment_subject": 1,
                        "payment_mode": 1,
                    }
                ],
                "receipts": [
                    {
                        "id": 1,
                        "type": "sell",
                        "status": "success",
                        "created_at": "2026-03-10T12:00:00Z",
                    }
                ],
            }
        )
        assert detail.commission == "45.00"
        assert len(detail.items) == 1
        assert detail.items[0].description == "Товар 1"
        assert len(detail.receipts) == 1


class TestPaymentItem:
    def test_parse(self) -> None:
        item = PaymentItem.model_validate(
            {
                "description": "Товар",
                "quantity": 1,
                "price": 100.0,
                "vat_code": 1,
                "payment_subject": 1,
                "payment_mode": 1,
            }
        )
        assert item.description == "Товар"
        assert item.measurement_unit is None


class TestReceipt:
    def test_parse(self) -> None:
        receipt = Receipt.model_validate(
            {
                "id": 1,
                "type": "sell",
                "status": "success",
            }
        )
        assert receipt.type == "sell"
        assert receipt.created_at is None


class TestPayout:
    def test_parse(self) -> None:
        payout = Payout.model_validate(
            {
                "id": 45,
                "shop_id": 1,
                "shop_title": "Мой магазин",
                "amount": "50000.00",
                "currency": "rub",
                "status": 2,
                "status_text": "Выплачена",
                "recipient": "ООО Ромашка",
                "payment_account": "40702810900000001234",
                "bank_name": "Сбербанк",
                "created_at": "2026-03-09T10:00:00Z",
            }
        )
        assert payout.id == 45
        assert payout.recipient == "ООО Ромашка"


class TestPayoutDetail:
    def test_parse(self) -> None:
        detail = PayoutDetail.model_validate(
            {
                "id": 45,
                "shop_id": 1,
                "amount": "50000.00",
                "currency": "rub",
                "status": 2,
                "bic": "044525225",
                "inn": "7707083893",
                "payment_purpose": "Перечисление",
                "commission": "500.00",
                "paid_date": "2026-03-09T14:00:00Z",
            }
        )
        assert detail.bic == "044525225"
        assert detail.commission == "500.00"


class TestNotification:
    def test_parse(self) -> None:
        notif = Notification.model_validate(
            {
                "id": "9a789c0b-1234-5678-90ab-cdef12345678",
                "user_text": "Успешная выплата на сумму 1000.00 RUB",
                "read_at": None,
                "created_at": "2026-03-12T10:00:00Z",
            }
        )
        assert notif.id == "9a789c0b-1234-5678-90ab-cdef12345678"
        assert notif.read_at is None


class TestCursorPaginationMeta:
    def test_parse(self) -> None:
        meta = CursorPaginationMeta.model_validate(
            {
                "per_page": 20,
                "next_cursor": "eyJpZCI6MTIzfQ",
                "prev_cursor": None,
                "has_more": True,
            }
        )
        assert meta.per_page == 20
        assert meta.has_more is True
        assert meta.prev_cursor is None


class TestPagePaginationMeta:
    def test_parse(self) -> None:
        meta = PagePaginationMeta.model_validate(
            {
                "current_page": 1,
                "last_page": 10,
                "per_page": 20,
                "total": 195,
            }
        )
        assert meta.total == 195


class TestStatistics:
    def test_parse(self) -> None:
        stats = Statistics.model_validate(
            {
                "kpi": {
                    "turnover": 150000.0,
                    "income": 145000.0,
                    "payments_total": 100,
                },
                "daily_stats": [
                    {
                        "date": "12.03.2026",
                        "created_count": 10,
                        "processed_count": 8,
                        "total_amount": 15000.0,
                    }
                ],
                "withdrawals": [],
                "period": {"from": "2026-03-01", "to": "2026-03-12", "timezone": "Europe/Moscow"},
                "shop": {"id": 1, "name": "Мой магазин"},
            }
        )
        assert stats.kpi is not None
        assert stats.kpi.turnover == 150000.0
        assert len(stats.daily_stats) == 1
        assert stats.period is not None
        assert stats.period.from_ == "2026-03-01"


class TestStatisticsBreakdown:
    def test_parse(self) -> None:
        breakdown = StatisticsBreakdown.model_validate(
            {
                "by_status": [{"label": "Обработан", "count": 50, "amount": 75000.0}],
                "by_method": [{"label": "card", "count": 30, "amount": 45000.0}],
                "period": {"from": "2026-03-01", "to": "2026-03-12"},
                "shop": {"id": 1},
            }
        )
        assert len(breakdown.by_status) == 1
        assert breakdown.by_status[0].label == "Обработан"
        assert len(breakdown.by_method) == 1


class TestCreatePaymentRequest:
    def test_serialize(self) -> None:
        req = CreatePaymentRequest(
            shop_id=1,
            amount=1500.0,
            currency="rub",
            description="Оплата заказа",
            client="client@email.com",
        )
        data = req.model_dump(exclude_none=True)
        assert data["shop_id"] == 1
        assert data["amount"] == 1500.0
        assert "hold_time" not in data

    def test_required_fields(self) -> None:
        try:
            CreatePaymentRequest.model_validate({})  # type: ignore[arg-type]
            assert False, "Должна быть ошибка валидации"
        except PydanticValidationError:
            pass


class TestCreatePayoutRequest:
    def test_serialize(self) -> None:
        req = CreatePayoutRequest(
            shop_id=1,
            amount=50000.0,
            currency="rub",
            bic="044525225",
            inn="7707083893",
            bank_name="Сбербанк",
            recipient="ООО Ромашка",
            payment_account="40702810900000001234",
        )
        data = req.model_dump()
        assert data["bic"] == "044525225"
        assert data["recipient"] == "ООО Ромашка"


class TestUpdatePaymentSettingsRequest:
    def test_serialize(self) -> None:
        req = UpdatePaymentSettingsRequest(
            callback_payment_url="https://example.com/callback",
            callback_events={"payment_succeeded": True, "payment_canceled": True},
        )
        data = req.model_dump(exclude_none=True)
        assert data["callback_payment_url"] == "https://example.com/callback"
        assert data["callback_events"]["payment_succeeded"] is True


class TestUpdatePayoutSettingsRequest:
    def test_serialize(self) -> None:
        req = UpdatePayoutSettingsRequest(
            callback_payout_url="https://example.com/payout-callback",
        )
        data = req.model_dump(exclude_none=True)
        assert "callback_events" not in data


class TestWebhookPayload:
    def test_is_success(self) -> None:
        payload = WebhookPayload(
            id=1, amount="100.00", currency="rub", uuid="u1", payment_status="success"
        )
        assert payload.is_success is True
        assert payload.is_canceled is False

    def test_is_canceled(self) -> None:
        payload = WebhookPayload(
            id=2, amount="200.00", currency="rub", uuid="u2", payment_status="cancel"
        )
        assert payload.is_success is False
        assert payload.is_canceled is True
