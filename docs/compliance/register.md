# Compliance register: Principle Pitch, 16 December 2026

Covers principlepitch.com (`marketing-site/`) and app.principlepitch.com (separate codebase: `Apps/PP`, repo `startupxl/principlepitch`).
The Next.js app in this repo's `src/` is not what's live. Follows the `launch-compliance-standard` skill. A draft, not legal advice.

| # | Item | Status | Public text | Evidence in product or records | Open question or reason |
|---|---|---|---|---|---|
| 1 | Privacy policy | Done | /privacy | Written from the live app's code: `server/schema.sql`, `openai.js`, `paypal.js`, `client/src/firebase.js` | Lawyer's review |
| 2 | Terms & conditions | Done in code | /terms | Sign-up and Google sign-in show the terms (18+); accepted version stored in `consents` (Apps/PP `07f3946`) | Deploy the `compliance-fixes` branch |
| 3 | GDPR compliance | Gap | /privacy, Your rights | By email only | No request log. Check whether an EU/UK representative is needed |
| 4 | Cookie consent | Done | /cookies | Nothing loads before Accept (tested); Cookie preferences in the footer | – |
| 5 | Legal basis | Done | /privacy, Why we use it | – | Lawyer to confirm each basis |
| 6 | Marketing consent | N/A | /privacy, Marketing emails | No marketing email or newsletter code exists | Build opt-in and unsubscribe before the first newsletter |
| 7 | Data deletion | Done in code | /privacy, Delete your account or data | Account & privacy page: cancels PayPal, deletes every row, then the Firebase user (Apps/PP `07f3946`) | Deploy it. Single workspaces still deleted by email. Then add the in-app option to /privacy |
| 8 | Data retention | Gap | /privacy, How long we keep data | – | Nothing purges old data. Set Google Analytics retention to 14 months or less. Check Hostinger's log period |
| 9 | Data processing agreements | Gap | /privacy, Where your data goes | – | Accept and file DPAs: Hostinger, Google (Firebase, Analytics), OpenAI. File PayPal and Clarity terms |
| 10 | Third-party disclosure | Done | /privacy, Who receives your data | Matches the code | Confirm the Hostinger server country |
| 11 | Data security | Gap | /privacy, Security; /.well-known/security.txt | HTTPS; Firebase handles passwords; every workspace route checks the owner | **The live app stores data in a JSON file, not MySQL** (`/api/health`). Move script ready: `server/migrate-json-to-mysql.js`. Backups not confirmed |
| 12 | Data breach procedure | Gap | /privacy, If there's a data breach | [breach-procedure.md](breach-procedure.md) | Director to fill in the [CONFIRM] lines |
| 13 | Intellectual property | Gap | /terms, Our content and intellectual property | – | No trademark search on "Principle Pitch" on file |
| 14 | Open-source licences | Gap | /credits; `/assets/fonts/LICENSES-OFL.txt` | Main licences are MIT and Apache-2.0 | The app doesn't ship its libraries' licence notices; no full dependency scan of the app |
| 15 | Payments & subscriptions | Done in code | /refunds, /shipping, /terms | PayPal subscribe and cancel; access kept to period end; renewal, tax and refund links on the billing page (Apps/PP `07f3946`) | Deploy it, then configure PayPal |

## Before billing goes live

The policies promise these. The live app doesn't do them yet, and nobody can be charged until PayPal is configured.

1. ~~Keep paid access until the period ends.~~ Fixed in Apps/PP branch `compliance-fixes` (`07f3946`).
2. ~~No AI on Free.~~ Fixed in the same commit.
3. ~~Show the terms, total price, renewal and refund link next to the subscribe buttons.~~ Fixed in the same commit.
4. **Move to MySQL with backups** before taking money: steps in Apps/PP `DEPLOY.md`, section 4.
5. **Deploy the branch.** None of the above is live until it's merged and deployed.

## Commitments to confirm

Drafted in the policies, not yet confirmed by the owner:

- Replies to privacy requests, and account deletion, within one month.
- Users must be 18 or older.
- Billing mistakes refunded if reported within 30 days; no other refunds unless the law requires them.
- Invoices kept for eight financial years (check with the accountant).
