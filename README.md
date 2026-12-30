# Fawry Payment (`paygw_fawry`)

A Moodle payment gateway for [Fawry](https://fawry.com) reference-number payments in Egyptian pounds.

- The buyer gets a reference number and pays it at a Fawry outlet.
- Moodle delivers the purchase once, and retries if delivery fails.
- A scheduled task checks pending orders with Fawry.
- Administrators get an orders report, a test mode and an optional surcharge.

No payment has been tried with Fawry itself. Make a small test payment before you rely on it.

![Fawry reference number and amount](docs/images/student-reference.png)

![Fawry order report](docs/images/admin-report.png)

## Guides

| Guide | For |
|---|---|
| [Admin guide](docs/admin-guide.md) | Installing, setting up and daily care |
| [Advanced guide](docs/advanced-guide.md) | Permissions, settings, tasks, web services, troubleshooting |
| [User guide](docs/user-guide.md) | People who pay |

## Requirements

- Moodle 4.5 to 5.2
- A Fawry merchant account (merchant code and secure hash key)
- Prices in EGP

## Install

Upload the ZIP at *Site administration → Plugins → Install plugins*, or copy the folder to `payment/gateway/fawry` (`public/payment/gateway/fawry` on Moodle 5.1 or later) and visit *Site administration → Notifications*. Then add your Fawry details to a payment account, as the [admin guide](docs/admin-guide.md#set-it-up) shows.

## Privacy

To create a payment, the buyer's name, email address, mobile number and user id are sent to Fawry with the order details. The plugin stores its orders in Moodle and implements the Privacy API.

## License

2023 Mohammad Farouk <phun.for.physics@gmail.com>

GNU GPL version 3 or later. See [LICENSE.md](LICENSE.md).
