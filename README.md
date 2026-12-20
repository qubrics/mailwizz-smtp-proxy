<p align="center">
  <picture>
    <source
      media="(prefers-color-scheme: dark)"
      srcset="https://raw.githubusercontent.com/qubrics/mailwizz-smtp-proxy/main/.github/assets/logo-dark.svg"
    />
    <source
      media="(prefers-color-scheme: light)"
      srcset="https://raw.githubusercontent.com/qubrics/mailwizz-smtp-proxy/main/.github/assets/logo-light.svg"
    />
    <img
      width="180"
      alt="Qubrics for MailWizz"
      src="https://raw.githubusercontent.com/qubrics/mailwizz-smtp-proxy/main/.github/assets/logo-light.svg"
    />
  </picture>
</p>

# Qubrics for MailWizz

Manage your lists in [MailWizz](https://www.mailwizz.com/) and send campaigns and autoresponders through the [Qubrics Sending API](https://qubrics.com). Qubrics routes accepted messages through your active sending accounts within the limits you set for your team.

[Qubrics](https://qubrics.com) | [Documentation](https://qubrics.com/docs) | [Contact support](mailto:contact@qubrics.com)

## What the extension does

- Sends MailWizz campaign and transactional messages through one Qubrics delivery server.
- Preserves MailWizz campaign and subscriber identifiers in the return path so feedback can be correlated.
- Adds a stable idempotency key so Qubrics can deduplicate matching campaign retries within the same team and idempotency window when its deduplication store is available.
- Verifies signed Qubrics webhooks and matches feedback to the MailWizz delivery server that sent the campaign message.
- Records campaign bounces and applies MailWizz complaint handling to the matching subscriber.

An API response with `queued` status means Qubrics accepted the message for processing. It does not guarantee final delivery or inbox placement.

```mermaid
graph LR
    A[MailWizz] -->|Sending API| B[Qubrics]
    B --> C[Sending account 1]
    B --> D[Sending account 2]
    B --> E[Sending account 3]
    C --> F[Recipients]
    D --> F
    E --> F
    B -->|Signed feedback| A
```

## Requirements

- MailWizz 2.0.34 or later.
- A Qubrics team with at least one active sending account.
- A send-capable mailbox key beginning with `smx_mbx_`.
- A publicly reachable MailWizz frontend URL using HTTPS, so Qubrics can deliver webhook events.

## Install and configure

### 1. Install the extension

1. [Download the latest release](https://github.com/qubrics/mailwizz-smtp-proxy/releases/latest/download/sendmux-web-api.zip).
2. In the MailWizz backend, open **Extend → Extensions → Upload extension**.
3. Upload the archive and enable **Qubrics Sending API**.

### 2. Add sending accounts and create a key

1. In Qubrics, open **Accounts → Add account**.
2. Add a supported account, complete its connection details and run the available connection test.
3. Set the sender details, such as from email, from name and reply-to address.
4. Configure fixed sending limits or ranges for the per-second, per-minute, per-hour and per-day windows you use.
5. Open **API Keys**, create a send-capable mailbox key and copy the reveal-once value beginning with `smx_mbx_`.

### 3. Create the MailWizz delivery server

1. In MailWizz, open **Delivery servers → Create new**.
2. Select **Qubrics Web API**.
3. Paste the `smx_mbx_` value into **Sending Key** and complete the required sender fields.
4. Save the server. On this first save, it remains inactive until its signed webhook is connected.

### 4. Connect signed bounce and complaint feedback

1. Reopen the saved MailWizz delivery server and use its **Info** button to copy the exact webhook URL. Its format is `https://your-mailwizz-domain.example/dswh/sendmux-api/{server_id}`.
2. In Qubrics, open **Webhooks → Create webhook** and paste that HTTPS endpoint.
3. Subscribe the webhook to `message.bounced` and `message.complained`.
4. Create the webhook and copy the signing secret beginning with `whsec_`. It is shown once.
5. Back in MailWizz, paste the value into **Webhook signing secret** and save.
6. Test the delivery server, then activate it. MailWizz deliberately marks the server inactive when either credential changes so the new configuration can be retested.

Existing version 0.2 installations must complete this webhook-secret step before feedback processing will resume. Unsigned requests are rejected.

### 5. Send from MailWizz

Create and schedule a regular campaign in MailWizz as usual, selecting the Qubrics delivery server where required by your setup. MailWizz autoresponder campaigns use the same delivery path, so follow-up messages can be triggered by the timing and subscriber actions available in MailWizz.

## Sending limits and ranges

Qubrics accepts either a fixed cap or a minimum-to-maximum range for supported time windows. For example, a range can vary the active cap periodically within the configured bounds. Messages above the current cap wait in the queue until capacity is available.

A range changes the active throughput cap. It is not a random delay applied independently to every message, and it does not by itself improve inbox placement. Start with limits suitable for each sending account and follow the account provider's policies.

## Bounce and complaint handling

| Qubrics event | MailWizz action |
|---|---|
| `message.bounced` with `Permanent` | Records a hard bounce and blacklists the subscriber unless MailWizz classifies the diagnostic as an internal bounce. |
| `message.bounced` with `Transient` | Records a soft bounce. |
| `message.bounced` with `Undetermined` | Records an internal bounce. |
| `message.complained` | Applies MailWizz feedback-loop handling and blacklists the subscriber. |

The extension verifies `X-Qubrics-Signature` (or the older `X-Sendmux-Signature` when that is absent) against the exact request body before reading the event. Feedback is applied only when the campaign, subscriber and webhook delivery server match a current or archived MailWizz delivery record. For the same campaign and subscriber, a stronger bounce classification replaces an earlier one. The extension ignores matching or weaker duplicates. Feedback without MailWizz campaign and subscriber identifiers cannot be applied to a campaign record.

## Qubrics developer tools

At Qubrics, we're building Marketing APIs for AI. Gateway will route requests like data enrichment and email validation to partner APIs at each partner's list price. Hosted covers services we run, starting with agent mailboxes and managed sending. With Connectors, your team connects its own accounts once, starting with Gmail, Outlook and SMTP for sending. Agents will use one API key, one prepaid wallet and the same SDKs, CLI and MCP tools across all three. Email is live today; more categories ship on the roadmap.

- **[Agent mailboxes](https://qubrics.com/product/inboxes/)** let agents receive, search, organise and reply to email. See the [mailbox guide](https://qubrics.com/docs/mailboxes).
- **[Qubrics MCP](https://qubrics.com/docs/ai-integrations/mcp)** connects AI clients to authorised Management, Mailbox and Sending tools. Connect to `https://mcp.qubrics.com/mcp` or install [`qubrics-mcp` from PyPI](https://pypi.org/project/qubrics-mcp/).
- **[Qubrics CLI](https://qubrics.com/docs/developer-tools/cli)** manages sending accounts, mailboxes and email workflows from the terminal. Install [`@qubrics/cli`](https://www.npmjs.com/package/@qubrics/cli) or use [Snap](https://snapcraft.io/qubrics).
- **[Qubrics SDKs](https://qubrics.com/docs/developer-tools/sdks)** include [`@qubrics/sending`](https://www.npmjs.com/package/@qubrics/sending), [`@qubrics/mailbox`](https://www.npmjs.com/package/@qubrics/mailbox) and [`@qubrics/management`](https://www.npmjs.com/package/@qubrics/management). Browse the [SDK, CLI and MCP source](https://github.com/qubrics/qubrics-sdk).

## Frequently asked questions

### Do I need a separate MailWizz bounce server?

The signed webhook handles campaign feedback for this integration. It records matched bounces and complaints in MailWizz, so you can use it in place of a separate bounce server for that feedback. Keep the webhook active and monitor failed webhook deliveries in Qubrics.

### Can Qubrics use multiple sending accounts?

Yes. Add the accounts to Qubrics and configure their individual sender details and limits. Qubrics chooses among eligible active accounts according to your routing configuration.

### Can I reuse the same autoresponder for a repeated send?

Use a separate MailWizz campaign for each intended follow-up. Qubrics uses the retry key to identify one logical send by campaign and subscriber. Adding the same subscriber to the same autoresponder again during the idempotency window is unsupported.

### Why is my new or edited delivery server inactive?

The initial record stays inactive until a webhook secret is saved. MailWizz also deactivates a server after a credential change so you can test it before sending campaigns.

### Which credentials belong in MailWizz?

Use a send-capable mailbox key beginning with `smx_mbx_` in **Sending Key**. Use the reveal-once `whsec_` value from the Qubrics webhook in **Webhook signing secret**. Leave the secret field blank on later edits to keep the stored value.

## License

[FSL-2.0](LICENSE) (Functional Source License 2.0)

[Get started](https://qubrics.com) | [Documentation](https://qubrics.com/docs) | [Contact support](mailto:contact@qubrics.com)
