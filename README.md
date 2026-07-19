# blossom-php-kanjicards-modernization-training-set

Legacy PHP kanji/vocab flashcard app used as a **Blossom** training set for modernization and possible language migration.

## Purpose

This repository is training material for Blossom. The goal is to refactor the app into something more modern — and, if appropriate, change the programming language entirely (for example, a desktop application in C++, C3, or Java).

## Naming

| Piece | Meaning |
| --- | --- |
| `blossom` | Training product / pipeline this set belongs to |
| `php` | **Source** language of the legacy codebase (not the required target) |
| `kanjicards` | App domain (kanji / vocab flashcards) |
| `modernization-training-set` | Intended use: modernization exercises |

The `php` segment describes where the code starts. Targets such as C++, C3, or Java desktop apps still fit this name; only rename if you want the *destination* stack called out in the repo title.

Suggested GitHub description:

> Legacy PHP kanji/vocab flashcard app used as a Blossom training set for modernization and possible language migration.

## What’s in the codebase

Classic PHP flashcard-style app (public entrypoints for kanji, vocab, kana/word cards, results, etc.), plus supporting includes, scripts, and image assets.

## Intended modernization directions

- Refactor structure and practices toward a modern architecture
- Optionally migrate off PHP to another language
- Optionally reframe as a desktop application (e.g. C++, C3, or Java)

Exact target stack is open; this set is meant to support those explorations under Blossom.
