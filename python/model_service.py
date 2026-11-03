#!/usr/bin/env python3
"""Small, dependency-free scoring adapter used by the PHP transaction API.

The production research pipeline can replace this adapter with a serialized
XGBoost/SHAP model without changing the PHP API contract. The default model is
an interpretable calibrated ensemble proxy so the prototype runs on a clean
Python installation as well.
"""
from __future__ import annotations

import json
import math
import os
import sys

FEATURE_LABELS = {
    "distance_from_home_km": "Distance from home",
    "merchant_risk_score": "Merchant risk score",
    "new_device_flag": "New device",
    "velocity_1h": "1-hour transaction velocity",
    "new_merchant_flag": "New merchant",
    "tx_count_24h": "24-hour transaction count",
    "is_foreign": "Foreign transaction",
    "amount": "Transaction amount",
    "hour": "Unusual transaction hour",
    "time_since_last_tx": "Time since last transaction",
    "avg_amount_7d": "Average amount over 7 days",
    "account_age_days": "Account age",
}

WEIGHTS = {
    "amount": 0.25,
    "hour": 0.08,
    "time_since_last_tx": -0.08,
    "tx_count_24h": 0.18,
    "avg_amount_7d": 0.10,
    "distance_from_home_km": 0.35,
    "merchant_risk_score": 0.40,
    "new_device_flag": 0.35,
    "new_merchant_flag": 0.25,
    "velocity_1h": 0.25,
    "is_foreign": 0.25,
    "account_age_days": -0.08,
}


def score(features: dict) -> dict:
    raw = -2.0
    explanations = []
    for name, weight in WEIGHTS.items():
        value = float(features.get(name, 0))
        impact = value * weight
        raw += impact
        explanations.append(
            {
                "feature": name,
                "label": FEATURE_LABELS.get(name, name),
                "impact": round(impact, 4),
                "direction": "increases risk" if impact >= 0 else "reduces risk",
            }
        )
    probability = 1.0 / (1.0 + math.exp(-raw))
    explanations.sort(key=lambda item: abs(item["impact"]), reverse=True)
    return {
        "score": round(max(0.0, min(1.0, probability)), 6),
        "explanations": explanations[:5],
        "engine": "python-calibrated-ensemble",
    }


def main() -> None:
    for line in sys.stdin:
        if not line.strip():
            continue
        try:
            request = json.loads(line)
            print(json.dumps(score(request.get("features", {}))), flush=True)
        except Exception as exc:  # keep the API contract even for malformed input
            print(json.dumps({"error": str(exc), "score": 0.0, "explanations": []}), flush=True)


if __name__ == "__main__":
    main()

