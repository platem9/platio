"""Тесты конфигурации."""

from platio.config import Config


class TestConfig:
    def test_default_values(self) -> None:
        cfg = Config(token="test-token")
        assert cfg.token == "test-token"
        assert cfg.base_url == "https://platio.by/api/v3"
        assert cfg.timeout == 30

    def test_custom_values(self) -> None:
        cfg = Config(
            token="my-token",
            base_url="https://custom.api/v3",
            timeout=60,
        )
        assert cfg.token == "my-token"
        assert cfg.base_url == "https://custom.api/v3"
        assert cfg.timeout == 60

    def test_frozen(self) -> None:
        cfg = Config(token="t")
        try:
            cfg.token = "other"  # type: ignore[misc]
            assert False, "Config должен быть frozen"
        except AttributeError:
            pass
