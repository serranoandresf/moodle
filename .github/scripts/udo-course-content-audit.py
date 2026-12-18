#!/usr/bin/env python3
"""Structural curriculum audit for the six UDO English level builders."""
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[2]
LEVELS = ("a1", "a2", "b1", "b2", "c1", "c2")
REQUIRED_HEADINGS = {
    "learning objectives": re.compile(r"objetivos?|learning outcomes?", re.I),
    "vocabulary / lexical focus": re.compile(
        r"vocab|collocation|rhetorical devices|idiom|lexical", re.I
    ),
    "grammar / language focus": re.compile(
        r"grammar|gramática|language|register|narrative perspective|"
        r"rhetorical devices|paraphras|collocation|modal", re.I
    ),
    "reading input": re.compile(r"reading", re.I),
    "listening input": re.compile(r"listening|dialogue", re.I),
    "guided practice": re.compile(r"practice|práctica", re.I),
}


def audit_level(level: str) -> int:
    path = ROOT / f"udo-english-{level}.php"
    source = path.read_text(encoding="utf-8")
    matches = list(re.finditer(r"<h2[^>]*>\s*Unit\s+\d+", source, re.I))
    if len(matches) != 6:
        raise AssertionError(f"{level.upper()}: expected 6 unit sections, found {len(matches)}")

    for index, match in enumerate(matches):
        end = matches[index + 1].start() if index + 1 < len(matches) else len(source)
        chunk = source[match.start():end]
        headings = re.findall(r"<h[3-4][^>]*>(.*?)</h[3-4]>", chunk, re.I | re.S)
        readable_headings = " | ".join(re.sub(r"<[^>]+>", "", heading) for heading in headings)
        missing = [
            label for label, pattern in REQUIRED_HEADINGS.items()
            if not pattern.search(readable_headings)
        ]
        if missing:
            unit = re.search(r"Unit\s+\d+", match.group(0), re.I).group(0)
            raise AssertionError(
                f"{level.upper()} {unit}: missing heading coverage: {', '.join(missing)}"
            )

    print(
        f"PASS: {level.upper()} has six units, each with objectives, lexical/language focus, "
        "reading, listening and guided practice."
    )
    return len(matches)


def main() -> None:
    total = sum(audit_level(level) for level in LEVELS)
    assert total == 36
    print(f"PASS: all {total} UDO English units passed the structural curriculum audit.")


if __name__ == "__main__":
    main()
