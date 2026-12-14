# Wiki Package — Reference Manual

How the package actually works today. This file only tracks current behaviour.

## Page names that `((...))` links can use

`((Page Name))` and `((Page Name|link text))` only become links when the page name matches the
**Wiki Link Format** setting (Administration → Wiki; default *English*). A page can be saved with
any title, but a name outside the format is left on the page as typed text.

| Format | First character | Middle | Last character |
|---|---|---|---|
| English | letter, digit, `_` | letters, digits, `_`, space, `.` `,` `:` `!` `&` `-` `'`, bracketed parts | letter, digit, `_`, `.` `:` `!`, or a bracketed part |
| Latin | as English, plus accented characters | | |
| Complete | anything except `\|` `(` `)` | anything except `\|` | anything except `\|` `(` `)` |

In English and Latin, brackets must be a matched pair and cannot be nested or start the name:
`((Notes (V1)))` links, `((Half (open))` does not.

In every format:

- the name is at least two characters;
- `#anchor` may follow the name (`((Page#section))`);
- matching an existing page ignores case.

With the default *English* format these are **not** allowed: `+`, `/`, `?`, `"`, accented
letters, and a name ending in `,` `&` `-` or `'`.

To link to a page whose name does not fit, either rename it or use an ordinary link with the
page's address. The page edit form warns when a title cannot be used in a `((...))` link.

## `BitPage::store()` — transaction safety

`BitPage::store()` wraps its body (`storeInTrans()`, split out specifically so this works) in a
`StartTrans()`/`try`/`CompleteTrans()`/`catch`/`RollbackTrans()` block — any exception escaping
the save (e.g. from a nested `LibertyMime::store()`) rolls the transaction back explicitly
rather than leaving it open. This is additionally backstopped by the kernel-level transaction
shutdown safety net (see `kernel/MANUAL.md`) for anything that reaches a fatal
error rather than a catchable exception — the two are complementary, not redundant: the
try/catch handles the common case cleanly with a real error message in `mErrors`, the kernel net
catches whatever a request-ending fatal skips past.

**Diagnostic** — if a page ever returns "page not found" and a stuck Firebird transaction is
suspected, check directly rather than guessing:
```sql
SELECT t.MON$TRANSACTION_ID, t.MON$TIMESTAMP,
       s.MON$SQL_TEXT, s.MON$STATE
FROM MON$TRANSACTIONS t
LEFT JOIN MON$STATEMENTS s ON s.MON$TRANSACTION_ID = t.MON$TRANSACTION_ID
WHERE t.MON$STATE = 1;
```
