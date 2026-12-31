# Fawry Payment: advanced guide

For administrators who need permissions, settings, technical behaviour and troubleshooting. Start with the [admin guide](admin-guide.md). Buyers have the [user guide](user-guide.md).

## Permissions

| Capability | Default | What it allows |
|---|---|---|
| `paygw/fawry:viewreport` (View Fawry reports) | No role | Opening the orders report, which lists everyone's orders, and asking Fawry for the status of any order. A check that finds an order paid also delivers it. |

Set it in a role assigned at site level. In the report, only site administrators can filter by username, email or phone; others get the identity fields their role may see.

## Settings

Site settings (*Site administration → Plugins → Payment gateways → Fawry Payment*):

| Name | Config name | Default | What it does |
|---|---|---|---|
| Surcharge (percentage) | `paygw_fawry/surcharge` | 0 | Percentage added to the price of every Fawry payment. Change it to pass fees on to buyers. |
| Report link in navigation | `paygw_fawry/referenceinnav` | Off | Adds a **Fawry report** link to the main navigation for people with the capability above. Turn it on if staff who aren't administrators use the report. |

Payment account settings (per account): test mode, merchant code, secure hash key. The merchant code and key are required to enable the gateway.

## How a payment works

1. The buyer chooses Fawry. The plugin creates an order, or reuses the buyer's unfinished order for the same item from the last 24 hours.
2. It asks Fawry for a reference number, valid for 3 days, and shows it with the amount.
3. Fawry calls `/payment/gateway/fawry/callback.php` when the order changes. The notice is accepted only if its signature matches your key.
4. On a paid notice, the plugin saves the payment and delivers the order, once.

The payment page also checks the order on your site every 15 seconds and moves on when it's paid. This check doesn't contact Fawry; the **Check status** button does.

If delivery fails after payment, the order is marked `undelivered` and the payment is kept. It's delivered again by the next paid notice, a status check or the scheduled task.

If Fawry reports less than the price, the plugin records the lower amount. It still asks Moodle to deliver; whether short payment is refused depends on what's being sold.

A late "new", "unpaid", "pending", "expired" or "failed" notice doesn't change a paid order.

## Tasks

| Task | Schedule | What it does |
|---|---|---|
| Check pending orders (`paygw_fawry\task\check_pending`) | Every 4 hours | Orders from the last 10 days marked `new`, `pending` or `unpaid` are checked with Fawry (a `new` order with no reference number only for 4 days). Paid `undelivered` ones are delivered. |

To stop the task, disable it in *Scheduled tasks*.

## Notifications and events

The plugin sends no messages and defines no events. Messages and logs you see after a purchase come from Moodle or from what was bought.

## Web services

Both are for the plugin's own pages (AJAX) and aren't part of any external service.

| Function | What it does |
|---|---|
| `paygw_fawry_check_status` | Returns the stored status of your own order. |
| `paygw_fawry_instant_check` | Asks Fawry for the status of your own order, or any order with `paygw/fawry:viewreport`. |

## Privacy

Sent to Fawry: the buyer's full name, email address, mobile number and user id, the order id, the amount and a description of the order.

Stored in `paygw_fawry_orders`: user, what was bought, payment id, Fawry reference, status and times.

The mobile number comes from, in order: the number typed on the payment page, the profile's two phone fields, then any custom profile field holding an Egyptian mobile number.

## Troubleshooting

| What you see | Cause and fix |
|---|---|
| Fawry isn't offered when paying | The price isn't in EGP, the gateway is off, or it isn't enabled on the payment account. |
| **Enter an Egyptian mobile number to get your reference number.** | No valid number was found. It must be 11 digits starting with 010, 011, 012 or 015. |
| **Error while trying to request reference code**, with a message below | Fawry refused the request; the message is Fawry's. Check the merchant code, key and test mode. |
| **Error while trying to request reference code**, **Unknown error** | No usable answer from Fawry within 30 seconds. Try again later, and check that your server can reach Fawry. |
| **The payment could not be checked with Fawry. Try again in a few minutes.** | The buyer pressed **Check status** and Fawry refused the request or didn't answer. **Check status** in the report shows Fawry's own message. Check the merchant code, key and test mode. |
| Paid orders stay `pending` | Fawry's notices aren't arriving. Check the callback URL in Fawry and that your site is reachable, then use **Check status**. |
| `SIGNATURE NOT MATCH` in Fawry's notice log | The secure hash key on the payment account differs from Fawry's. |
| An order stays `undelivered` | Delivery keeps failing, for example the enrolment method or course was deleted. Run the task by hand to see the error, fix it, and run it again. |

## Upgrading

Back up, install the new version the same way, and run the upgrade. From 1.2.0, note that Moodle 4.5 or later is now required. Orders whose delivery already failed before 1.2.5 aren't repaired automatically.

From 1.2.5: the unused **Check in cron task** setting is removed, and roles that have **View Fawry reports** can now open the report. Check who has that permission.
