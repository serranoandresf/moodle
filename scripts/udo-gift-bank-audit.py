#!/usr/bin/env python3
"""Lightweight GIFT structural screen. Never prints question text or answers.

This is an audit aid, not a replacement for Moodle's own GIFT parser.
"""
from __future__ import annotations
import argparse
import collections
import hashlib
import json
import pathlib
import re
import sys

QUESTION = re.compile(r"(?m)^::([^\\n]+?)::")


def get_answer_block(source: str) -> str | None:
    start = None
    escaped = False
    for i, ch in enumerate(source):
        if ch == "\\\\" and not escaped:
            escaped = True
            continue
        if ch == "{" and not escaped:
            start = i + 1
            break
        escaped = False
    if start is None:
        return None
    escaped = False
    for j in range(start, len(source)):
        ch = source[j]
        if ch == "\\\\" and not escaped:
            escaped = True
            continue
        if ch == "}" and not escaped:
            return source[start:j]
        escaped = False
    return None


def inspect(path: pathlib.Path) -> dict:
    raw = path.read_bytes()
    source = raw.decode("utf-8-sig")
    matches = list(QUESTION.finditer(source))
    ids = []
    types = collections.Counter()
    options = collections.Counter()
    correct_markers = collections.Counter()
    key_positions = collections.Counter()
    anomalies = []
    for index, match in enumerate(matches):
        ids.append(match.group(1).strip())
        stop = matches[index + 1].start() if index + 1 < len(matches) else len(source)
        block = get_answer_block(source[match.end():stop])
        if block is None:
            anomalies.append({"item": index + 1, "issue": "missing_or_unclosed_answer_block"})
            continue
        stripped = block.strip()
        if re.fullmatch(r"[TF]", stripped, re.I):
            types["truefalse"] += 1
            options[2] += 1
            correct_markers[1] += 1
            key_positions["T" if stripped.upper() == "T" else "F"] += 1
            continue
        separators = re.findall(r"(?<!\\\\)([~=])", block)
        if not separators:
            anomalies.append({"item": index + 1, "issue": "no_answer_separator"})
            continue
        types["multiple_choice"] += 1
        options[len(separators)] += 1
        correct_n = separators.count("=")
        correct_markers[correct_n] += 1
        if correct_n == 1:
            key_positions[str(separators.index("=") + 1)] += 1
        if correct_n != 1 or len(separators) != 4:
            anomalies.append({
                "item": index + 1,
                "issue": "nonstandard_mcq_structure",
                "option_count": len(separators),
                "correct_markers": correct_n,
            })
    return {
        "file": path.name,
        "sha256": hashlib.sha256(raw).hexdigest(),
        "questions": len(matches),
        "unique_ids": len(set(ids)),
        "duplicate_ids": len(ids) - len(set(ids)),
        "types": dict(types),
        "options_per_item": {str(k): v for k, v in sorted(options.items())},
        "correct_markers_per_item": {str(k): v for k, v in sorted(correct_markers.items())},
        "correct_option_positions": dict(sorted(key_positions.items())),
        "anomalies": anomalies,
    }


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("files", nargs="+", type=pathlib.Path)
    parser.add_argument("--json", action="store_true")
    args = parser.parse_args()
    results = []
    for path in args.files:
        if not path.is_file():
            print(f"ERROR: not a file: {path}", file=sys.stderr)
            return 2
        try:
            results.append(inspect(path))
        except (OSError, UnicodeDecodeError) as exc:
            print(f"ERROR: {path}: {exc}", file=sys.stderr)
            return 2
    if args.json:
        print(json.dumps(results, ensure_ascii=False, indent=2))
    else:
        for result in results:
            print(
                f"{result['file']}: questions={result['questions']} "
                f"unique_ids={result['unique_ids']} "
                f"options={result['options_per_item']} "
                f"correct_markers={result['correct_markers_per_item']} "
                f"positions={result['correct_option_positions']} "
                f"anomalies={len(result['anomalies'])} "
                f"sha256={result['sha256']}"
            )
            for anomaly in result["anomalies"]:
                print("  HOLD", anomaly)
    return 1 if any(r["anomalies"] or r["duplicate_ids"] for r in results) else 0


if __name__ == "__main__":
    raise SystemExit(main())
