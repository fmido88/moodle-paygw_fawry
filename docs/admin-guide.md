# Fawry Payment: guide for site administrators

This guide covers installing Fawry Payment, setting it up and daily care. It assumes you manage a Moodle site but don't write code.

- Permissions, every setting, tasks, web services and troubleshooting are in the [advanced guide](advanced-guide.md).
- People who pay have their own [user guide](user-guide.md). You can send them that link.

## What it does

Fawry Payment adds Fawry to Moodle's payment options. A buyer gets a Fawry reference number, pays it at a Fawry outlet, and Moodle then delivers what they bought, for example the course enrolment.

Payments are in **Egyptian pounds (EGP)** only.

**Before you rely on it:** the plugin's automated tests don't contact Fawry, and no payment has been tried with Fawry itself, neither live nor on its test server. Make a small test payment before you offer it to everyone.

## Before you start

- Moodle 4.5 or later.
- A Fawry merchant account. You need its **merchant code** and **secure hash key**.
- A site Fawry can reach over HTTPS, so it can send payment notices.
- Cron running every minute, for the task that checks pending orders.
- Something to sell, priced in EGP, such as a course with *Enrolment on payment*.

## Install

1. Download the plugin as a ZIP file.
2. Go to *Site administration → Plugins → Install plugins*, upload the ZIP and follow the steps.

To install by hand instead, copy the folder to `payment/gateway/fawry` (on Moodle 5.1 or later, `public/payment/gateway/fawry`) and visit *Site administration → Notifications*.

## Set it up

1. Go to *Site administration → Plugins → Payment gateways → Manage payment gateways* and check that **Fawry Payment** is enabled.
2. Go to *Site administration → General → Payments → Payment accounts*. Create an account, or open one you have.
3. Beside the account, choose **Fawry Payment**, then fill in:

   | Field | What to enter |
   |---|---|
   | **Enable** | Tick it. |
   | **Test mode (Fawry staging)** | Tick it only while testing with staging details. |
   | **Merchant code** | From your Fawry merchant account. |
   | **Secure hash key** | From your Fawry merchant account. Keep it secret. |
   | **Callback URL** | Copy this address into your Fawry merchant account. |

4. Save.
5. Use that payment account where you sell, for example in a course's *Enrolment on payment* method, with the currency set to EGP.

![Fawry settings of a payment account](images/admin-payment-account.png)

To add a fee to every Fawry payment, set **Surcharge (percentage)** at *Site administration → Plugins → Payment gateways → Fawry Payment*. It's a percentage added to the price.

![Fawry plugin settings](images/admin-settings.png)

Tick **Report link in navigation** on the same page to add a **Fawry report** link to the main navigation for people allowed to view the report.

## Who can do what

- Anyone signed in can pay, and can only open their own orders.
- Site administrators, and roles given **View Fawry reports**, can open the orders report. It lists everyone's orders.

## Daily care

Open *Site administration → Reports → Fawry order report* to see orders. Staff who can't open site administration use the **Fawry report** navigation link.

![Fawry order report](images/admin-report.png)

- You can filter and download the list.
- To ask Fawry about one order, open the menu (the three dots) at the end of its row and choose **Check status**. To check several, tick them and press **Check status of selected**. If Fawry says an order is paid, Moodle delivers it.
- The **Amount** column shows what the item costs today with the surcharge, not necessarily what was paid.

| Status | Meaning |
|---|---|
| `new`, `unpaid`, `pending` | Waiting for payment. |
| `success` | Paid and delivered. |
| `undelivered` | Paid, but delivery failed. It is tried again automatically. |
| `expired`, `canceled`, `refunded`, `failed` | As reported by Fawry. |

**Refunds:** the plugin doesn't send refunds. Refund through Fawry. A refunded status doesn't remove the enrolment or other purchase, so do that yourself if needed.

## The Moodle app

The plugin has no screens of its own in the Moodle app. Pay through the website in a browser.

## Removing the plugin

Uninstalling removes the plugin's list of orders, including reference numbers. Download the report first if you need it. What people already bought stays.
