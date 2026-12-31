# Marketplace listing text

Text for the Moodle Marketplace listing of `paygw_fawry`, matching version 1.3.0, which is not released yet. Paste it in once 1.3.0 is listed. The Marketplace has no API for listing text (its API only uploads new versions), so paste it in by hand.

## Short description

Take payments in Egyptian pounds through Fawry: the buyer gets a reference number, pays it at a Fawry outlet, and Moodle delivers the purchase.

## Full description

Fawry Payment adds Fawry to Moodle's payment gateways, for paid enrolment and anything else that uses Moodle payments, in Egyptian pounds.

**How buyers pay.** Choose Fawry, get a reference number that is valid for 3 days, and pay it at a Fawry outlet.

**What happens next.** Fawry notifies your site and Moodle delivers the purchase once. If delivery fails, it is retried. A scheduled task also checks orders with Fawry, so a lost notice does not lose a payment.

**For administrators.** A separate merchant code and key for each payment account, a test mode, an optional surcharge, and an orders report with filters, download and status checks, which you can also give to other staff through a permission.

**Requirements:** Moodle 4.5 or later and a Fawry merchant account.

**Good to know:** automated tests pass on Moodle 4.5 to 5.2, but they don't contact Fawry, and no payment has been tried with Fawry itself. Make a small test payment first. Refunds are done in Fawry. There are no screens for the Moodle app.
