![Card and Crypto Payment Gateway with Instant Payouts](.wordpress-org/banner-1544x500.png)

# Card and Crypto Payment Gateway with Instant Payouts

Take card, Apple Pay, Google Pay and crypto in WooCommerce with no account or approval, and get every payment paid out to your wallet.

- Guide and screenshots: https://cryptopayr.com/plugin/card-and-crypto-payment-gateway-with-instant-payouts
- Documentation: https://cryptopayr.com/docs-reseller#wordpress
- Download: https://cryptopayr.com/assets/downloads/card-and-crypto-payment-gateway-with-instant-payouts.zip

## Description
Card and Crypto Payment Gateway with Instant Payouts gives your WooCommerce store one payment method for everything: cards, Apple Pay, Google Pay, other wallets and 100+ cryptocurrencies. Customers choose on a secure payment page, and the money is paid out to your own wallet.

**No account. No approval. No waiting.** Install the plugin, enter your email and the wallet you want to be paid to, and you can take payments the same minute. There is no sign-up form, no identity check and no application to wait on.

**Your money goes straight to your wallet.** Payments are paid out to the wallet you set, automatically, once they are confirmed. Very small amounts wait until they reach the minimum payout for your coin (usually a couple of dollars), then go out together. You don't log in anywhere to ask for a payout.

### What your customers get
* Pay by Visa or Mastercard, Apple Pay, Google Pay, Revolut, Coinbase, Binance Pay and more, depending on where they are.
* US customers can also pay with PayPal, Cash App or Robinhood. Canadian customers can pay with Interac e-Transfer.
* Or pay in Bitcoin, USDT, USDC, Ethereum, Litecoin, Solana and 100+ more coins, with a QR code and the exact amount.
* They come straight back to your store when the payment is done.

### What you get
* Payments sent on to your own wallet automatically (USDC, Bitcoin, Ethereum, Litecoin, Solana and more), small amounts once they reach your coin's minimum payout.
* Our service fee: 7% per payment. You choose whether the customer pays it on top or you pay it. Card and wallet providers add their own fee to card payments, paid the same way.
* The payout to your wallet carries the network's transaction fee, taken from the amount sent.
* Orders marked paid by themselves as soon as the payment is confirmed.
* Part payments handled for you: the order notes say exactly what arrived, and an order paid short is put on hold for you to decide.
* Works with any store currency that has an exchange rate, from $5 to $10,000 per order (or the same in your currency).
* Works with the classic checkout and the block checkout, and with High-Performance Order Storage.
* No chargebacks on payments you receive.

### Only want one of them?
Use **Instant Approval Credit Card Payment Gateway for WooCommerce** for card payments only, or **Crypto Payment Gateway with Instant Payouts** for crypto on your own checkout page.

## Installation
1. Install and activate the plugin (WooCommerce must be active).
2. Go to **WooCommerce → Settings → Payments → Card and Crypto Payment Gateway with Instant Payouts**.
3. Enter your email, choose the coin and network you want to be paid in, and paste your wallet address.
4. Tick **Enable** and save.
5. Place a small test order to see the whole payment from start to finish.

## Frequently Asked Questions
### Do I need an account?
No. Your email and a wallet address are all it takes. Your payments are kept under your email.

### When do I get paid?
Each payment is sent on to your wallet automatically once it is confirmed. Very small amounts wait until they reach the minimum payout for your coin (usually a couple of dollars), then go out together.

### What does it cost?
Our service fee is 7% of each payment. In the settings you choose whether the customer pays it on top of the order or it comes out of your payout. Card and wallet providers add their own fee to card payments, paid the same way. The payout to your wallet carries the network's transaction fee, taken from the amount sent.

### Which wallet can I be paid to?
The settings list every coin and network that payouts can go to, for example USDC on Polygon, BNB Smart Chain or Ethereum, Bitcoin, Ethereum, Litecoin, Solana, TRON and Monero. Use a wallet you control and double-check the address: a payout to a wrong address can't be reversed.

### How are orders confirmed?
When a payment is made, the store is told about it and checks the payment for itself before marking the order paid. If that message never reaches your store (for example on a test site that isn't online), the store checks its open orders every few minutes, and again when the customer comes back from paying.

### What if a customer pays too little?
The order note shows how much arrived. If the payment window closes before the rest arrives, the order goes on hold so you can collect the rest or refund the customer. You can also choose to complete such orders automatically.

### How do refunds work?
The money is already in your wallet, so you refund the customer from your wallet directly.

### Is there a minimum or maximum order?
From $5 to $10,000 per order, or the same amount in your store's currency.

## External services
This plugin uses the CryptoPayr payments service (https://cryptopayr.com) to take payments and to send your money on to your wallet. It can't work without it.

What is sent, and when:

* **When a customer places an order** with this payment method, your store sends the payment service: the order number, the order total and currency, your email (to keep your payments together; never shown to customers), the wallet address and coin you set for payouts, who pays the service fee, and your store's addresses for the return page and payment notices. If **Customer email** is on (the default), the customer's billing email is sent too, because card and wallet providers need it for the receipt.
* **While a payment is open**, your store asks the payment service for its status (when the payment notice arrives, when the customer comes back, and every few minutes for open orders of the last two days).
* **When the customer pays**, they are taken to the payment page at cryptopayr.com. Paying by card or wallet, they continue to the provider they choose, which handles their card or account details; paying in crypto, they get the address and amount there. Your store never sees card details.
* **When you open this payment method's settings**, your store asks the payment service which coins and networks payouts can go to.

Nothing is sent before you open the settings or switch the payment method on. While it is switched off, the plugin contacts nobody.

The payment service sends your store a payment notice when a payment arrives. Each notice is signed, and your store checks the payment with the service before it changes an order.

CryptoPayr terms of service: https://cryptopayr.com/legal/terms
CryptoPayr privacy policy: https://cryptopayr.com/legal/privacy

## Screenshots
![Customers pick card, wallet or crypto on a secure payment page.](.wordpress-org/screenshot-1.png)
*Customers pick card, wallet or crypto on a secure payment page.*

![Settings: your email, payout coin and wallet.](.wordpress-org/screenshot-2.png)
*Settings: your email, payout coin and wallet.*

![The method at checkout.](.wordpress-org/screenshot-3.png)
*The method at checkout.*

![Order notes show every payment.](.wordpress-org/screenshot-4.png)
*Order notes show every payment.*

## Changelog
### 1.0.0
* First release.

## Upgrade Notice
### 1.0.0
First release.

## License

GPLv2 or later. See [LICENSE](LICENSE).
