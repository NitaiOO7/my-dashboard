# Sports Dashboard and Telegram Bot

This Laravel app includes a Telegram sports assistant for cricket and football.

## Telegram Bot

Webhook endpoint:

```text
POST /api/telegram/webhook
```

Configure Telegram to send updates to:

```text
https://your-domain.com/api/telegram/webhook
```

## Environment

Add these keys to `.env`:

```dotenv
TELEGRAM_BOT_TOKEN=
CRICKET_API_KEY=
CRICKET_CURRENT_MATCHES_URL=https://api.cricapi.com/v1/currentMatches
FOOTBALL_API_KEY=
FOOTBALL_API_BASE_URL=https://api.football-data.org/v4
FOOTBALL_COMPETITION=PL
```

Credentials are loaded through `config/services.php`.

## Commands

```text
/start
help
today
india-men
india-women
australia-men
england-men
pakistan-men
bangladesh-men
sri-lanka-men
south-africa-men
new-zealand-men
football today
football live
football finished
```

Dynamic cricket team commands use the `{country}-{gender}` pattern, so commands such as `england-women`, `south-africa-men`, or `new-zealand-women` are parsed without adding new controller code.

## Architecture

Business logic lives outside controllers:

```text
app/Services/CricketService.php
app/Services/FootballService.php
app/Telegram/TelegramCommandHandler.php
app/Http/Controllers/TelegramWebhookController.php
routes/api.php
```

Both sports services use Laravel's HTTP client, cache external responses for 60 seconds, and log outgoing API requests and failures. Telegram updates and replies are logged by the command handler.

## Error Handling

The bot returns friendly messages for API failures, rate limits, and connection problems:

```text
Unable to fetch live matches.
Please try again later.

Daily API limit reached.
Please try again tomorrow.

Unable to connect to sports server.
```

## Development

Run tests:

```bash
composer test
```
