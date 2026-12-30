#!/usr/bin/env bash
# End-to-end smoke test. Usage: BASE_URL=http://127.0.0.1:8000 tests/smoke.sh
# Creates and deletes its own records, so run it against a test database.
set -u
BASE="${BASE_URL:-http://127.0.0.1:8000}"
JAR="$(mktemp)"; trap 'rm -f "$JAR"' EXIT
FAILED=0
check() { if [ "$2" = "$3" ]; then echo "ok   $1"; else echo "FAIL $1 (expected $2, got $3)"; FAILED=1; fi; }
status() { curl -s -o /dev/null -w '%{http_code}' -b "$JAR" -c "$JAR" "$@"; }
body() { curl -s -b "$JAR" -c "$JAR" "$@"; }
contains() { if body "$BASE/$2" | grep -q "$3"; then echo yes; else echo no; fi; }
last_id() { body "$BASE/$1/index.php" | grep -oE 'name="id" value="[0-9]+"' | head -1 | grep -oE '[0-9]+'; }

for page in index.php customers/index.php measurements/index.php orders/index.php; do
    check "GET $page" 200 "$(status "$BASE/$page")"
done
TOKEN="$(body "$BASE/customers/create.php" | grep -oE 'name="csrf_token" value="[a-f0-9]+"' | grep -oE '[a-f0-9]{64}')"
NAME="Smoke Test $$"

check "create without token is refused" 403 "$(status -d "full_name=$NAME&phone=1" "$BASE/customers/create.php")"
check "create customer" 302 "$(status -d "csrf_token=$TOKEN&full_name=$NAME&phone=0200000000&gender=Male" "$BASE/customers/create.php")"
CID="$(last_id customers)"
check "customer is listed" yes "$(contains x customers/index.php "$NAME")"
check "edit customer" 302 "$(status -d "csrf_token=$TOKEN&full_name=$NAME edited&phone=0200000000" "$BASE/customers/edit.php?id=$CID")"
check "create measurement" 302 "$(status -d "csrf_token=$TOKEN&customer_id=$CID&garment_type=Shirt&chest=38.5" "$BASE/measurements/create.php")"
check "measurement is listed" yes "$(contains x measurements/index.php '38.50')"
ORDER="csrf_token=$TOKEN&customer_id=$CID&clothing_type=Kaftan&order_date=2026-01-02&delivery_date=2026-01-20&status=Pending"
check "overpayment is rejected" 200 "$(status -d "$ORDER&total_cost=100&amount_paid=150" "$BASE/orders/create.php")"
check "create order" 302 "$(status -d "$ORDER&total_cost=300&amount_paid=120" "$BASE/orders/create.php")"
OID="$(last_id orders)"
check "balance is calculated" yes "$(contains x "orders/view.php?id=$OID" '180.00')"
check "edit order" 302 "$(status -d "$ORDER&total_cost=300&amount_paid=300" "$BASE/orders/edit.php?id=$OID")"
check "delete by link is refused" 405 "$(status "$BASE/customers/delete.php?id=$CID")"
check "delete without token is refused" 403 "$(status -d "id=$CID" "$BASE/customers/delete.php")"
check "delete customer" 302 "$(status -d "csrf_token=$TOKEN&id=$CID" "$BASE/customers/delete.php")"
check "connected order is removed" yes "$(contains x "orders/view.php?id=$OID" 'Order not found')"
exit $FAILED
