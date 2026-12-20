# Debts and Receivables

Lakasir module that turns a credit sale into a receivable and tracks the
payments made against it.

## Requirements

- PHP 8.3+
- `lakasir/lakasir-module`

## What it does

- Listens to `TransactionSucceed` and creates a receivable when the selling's
  payment method is flagged `is_credit`.
- Splits the selling total into `total_receivable` / `rest_receivable` and
  copies the line items into `receivable_items`.
- Records the paid portion of a sale as the first `receivable_payments` row.
- Debits the receivable on each payment and flips `status` to paid once the
  payments cover the total.
- Ships policies for `read receivable` and full `receivable payment` access.

## Manifest

`lakasir.json` declares the module contract:

| Key | Value |
| --- | --- |
| slug | `debts-and-receivables` |
| owns_tables | `debts` |
| reads | `members`, `sellings`, `products`, `payment_methods`, `receivables`, `receivable_items`, `receivable_payments` |
| routes | `panel` |
| permissions | `read receivable`, `read/create/update/delete receivable payment` |

The receivable tables are owned by the application; the module only reads and
writes them through the models in `src/Models`.

## Layout

```
src/Models          Receivable, ReceivableItem, ReceivablePayment, Debt, Member
src/Services        ReceivableService, ReceivablePaymentService
src/Listeners       CreateReceivableIfCredit
src/Policies        ReceivablePolicy, ReceivablePaymentPolicy
database/migrations debts + receivable renames
routes/web.php      panel route
lang/{en,id}        module title translations
```

## Usage

Install the archive from the host panel's Modules page, or copy the tree into
`modules/debts-and-receivables`. Migrations run through the module ledger:

```bash
php artisan lakasir-module:migrate debts-and-receivables
```

## Release

Pushing a `v*` tag runs `.github/workflows/release.yml`: it stamps the tag into
`lakasir.json`, builds `debts-and-receivables-<tag>.zip`, verifies the archive
unpacks and installs, and attaches it to the GitHub release.

```bash
git tag v1.0.0
git push origin v1.0.0
```
