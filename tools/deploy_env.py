"""Load local deployment credentials from the ignored project-root .env file."""

from __future__ import annotations

import json
import os
from pathlib import Path


def load_deploy_env() -> None:
    env_path = Path(__file__).resolve().parents[1] / ".env"
    if not env_path.is_file():
        return

    for raw_line in env_path.read_text(encoding="utf-8").splitlines():
        line = raw_line.strip()
        if not line or line.startswith("#") or "=" not in line:
            continue
        key, value = line.split("=", 1)
        key = key.strip()
        value = value.strip()
        if value.startswith('"'):
            try:
                value = json.loads(value)
            except json.JSONDecodeError as error:
                raise RuntimeError(f"Invalid quoted value for {key} in .env") from error
        elif value.startswith("'") and value.endswith("'"):
            value = value[1:-1]
        if key:
            os.environ.setdefault(key, value)


def get_deploy_credential(name: str) -> str:
    load_deploy_env()
    value = os.environ.get(name, "")
    if not value:
        raise RuntimeError(f"Missing {name}; fill it in the ignored project-root .env file")
    return value
