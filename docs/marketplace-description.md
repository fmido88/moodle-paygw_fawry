# Marketplace listing text

Text for the Moodle Marketplace listing of `paygw_fawry`, matching release 1.2.5. On 30 December 2026 the listing showed 1.2.0 while 1.2.5 was being tested, so paste this in once 1.2.5 is listed. The Marketplace has no API for listing text (its API only uploads new versions), so paste it in by hand.

## Short description

Take payments in Egyptian pounds through Fawry: the buyer gets a reference number, pays it at a Fawry outlet, and Moodle delivers the purchase.

## Full description

Fawry Payment adds Fawry to Moodle's payment gateways, for paid enrolment and anything else that uses Moodle payments, in Egyptian pounds.

**How buyers pay.** Choose Fawry, get a reference number that is valid for 3 days, and pay it at a Fawry outlet.

**What happens next.** Fawry notifies your site and Moodle delivers the purchase once. If delivery fails, it is retried. A scheduled task also checks pending orders with Fawry.

**For administrators.** A separate merchant code and key for each payment account, a test mode, an optional surcharge, and an orders report with filters, download and status checks.

**Requirements:** Moodle 4.5 or later and a Fawry merchant account.

**Good to know:** automated tests pass on Moodle 4.5 to 5.2, but they don't contact Fawry, and no payment has been tried with Fawry itself. Make a small test payment first. Refunds are done in Fawry. There are no screens for the Moodle app.
