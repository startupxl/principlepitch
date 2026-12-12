<?php
declare(strict_types=1);
/**
 * Simple pages (Privacy Policy, Terms) edited in Admin → Legal pages and stored in `items` (type 'page').
 * The copy below is the launch default: it renders until the owner saves an edit. It is a plain-language draft
 * for legal review, not legal advice. Keep the privacy wording in line with the "Is my data private?" FAQ.
 */
const PAGE_DEFAULT_DATE = '2026-12-12';

function page_defaults(): array {
    return [
        'privacy' => [
            'title' => 'Privacy Policy',
            'nav'   => 'Privacy Policy',
            'desc'  => 'How Principle Pitch handles your data: what we collect, why, who processes it and your choices. Your workspaces are never used to train AI models.',
            'body'  => <<<'MD'
**In short:** Your workspaces are yours. We never use your data to train AI models. When you use an AI feature, the text you choose is sent to our AI provider to generate the reply, and it isn't used to train their models either.

## Who we are

Principle Pitch ("we", "us") runs this website, principlepitch.com, and the Principle Pitch app at app.principlepitch.com. For any question about this policy or your data, email [hello@principlepitch.com](mailto:hello@principlepitch.com).

## What we collect

- **Account details:** your email address, your name if you give it, and the details needed to sign you in.
- **Your workspaces:** what you enter into frameworks, so we can save it and show it back to you.
- **Billing details for paid plans:** handled by our payment processor. We never see or store your full card number.
- **Messages you send us,** for example by email.
- **Technical logs:** such as IP address, browser type and the pages requested, which keep the service secure and working.
- **Website analytics,** only if you accept them (see Cookies below).

## How we use it

- To run the service: sign you in, save your workspaces, and compute scores and recommendations from what you enter.
- To run the AI features you choose to use on a paid plan.
- To bill paid plans, answer your questions and send essential service messages.
- To keep the service secure and fix problems.
- To understand how this website is used overall, if you allow analytics.

We don't sell your personal data, and we don't use your workspaces for advertising.

## AI features

The AI coach and AI-assist actions are available on Pro and Team plans only. When you use one, the text you choose is sent to our AI provider to generate the reply. It is used only for that, and it isn't used to train their models. We never use your workspaces to train AI models. Anything AI-generated is labelled as a starting point for you to edit.

## Who processes your data for us

We use a small number of service providers to run Principle Pitch: hosting and database services that store your account and workspaces, our AI provider for AI features on paid plans, a payment processor for paid plans and, only if you accept analytics, Google Analytics and Microsoft Clarity on this website. They may use your data only to provide their service to us.

## Cookies

This website loads no analytics until you click **Accept** on the cookie banner. If you accept, Google Analytics and Microsoft Clarity measure how the site is used so we can improve it. Your choice is stored in your browser for 6 months. You can change it at any time with **Cookie preferences** at the bottom of every page.

## How long we keep data

We keep your account and workspaces while your account is open. If you ask us to delete your account, we delete it and your workspaces, except for records we must keep by law, such as invoices.

## Your rights

Depending on where you live (for example under the GDPR in the EU and UK, India's Digital Personal Data Protection Act or California's CCPA), you can ask to access, correct, export or delete your personal data, or object to how we use it. Email [hello@principlepitch.com](mailto:hello@principlepitch.com). You can also complain to your local data protection authority.

## Children

Principle Pitch isn't meant for children under 16, and we don't knowingly collect their data.

## Security

We use encrypted connections (HTTPS) and limit access to your data to what's needed to run the service. No system is perfectly secure, so please use a strong, unique password.

## Changes to this policy

If we change this policy, we'll update the date at the top. For significant changes, we'll also tell account holders by email or in the app.
MD,
        ],
        'terms' => [
            'title' => 'Terms of Service',
            'nav'   => 'Terms of Service',
            'desc'  => 'The terms for using Principle Pitch: your account, plans and billing, AI features on paid plans, your content, acceptable use and liability.',
            'body'  => <<<'MD'
**In short:** You own what you create. Use the service lawfully and fairly. Paid plans renew each billing period until you cancel. AI features come with Pro and Team only, and their output is a starting point, not professional advice.

## Agreement

By creating an account or using Principle Pitch (principlepitch.com and app.principlepitch.com), you agree to these terms and to our [Privacy Policy](/privacy). If you use Principle Pitch for an organisation, you confirm you may accept these terms on its behalf.

## Your account

Keep your sign-in details safe and give accurate information. You're responsible for what happens in your account. If you think someone else has access, email [hello@principlepitch.com](mailto:hello@principlepitch.com) straight away.

## Plans and billing

- **Free** costs nothing and doesn't include AI features.
- **Pro** and **Team** are paid subscriptions, billed in advance for each billing period at the prices shown in our [pricing section](/#pricing).
- AI-assist allowances reset each billing cycle. Add-on packs are available on Pro and Team.
- You can cancel at any time from your account settings. Cancelling stops future renewals.
- We'll tell you before a price change affects your subscription.

## AI features

The AI coach and AI-assist actions are part of the Pro and Team plans only. AI output can be wrong or incomplete: treat it as a starting point and check it before you rely on it. Principle Pitch, its frameworks and its AI output are not legal, financial or other professional advice.

## Your content

You keep all rights to what you put in your workspaces. You let us store, process and display it only to run the service for you, including sending text you choose to our AI provider when you use an AI feature. We never use your content to train AI models.

## Acceptable use

Don't use Principle Pitch to break the law or infringe anyone's rights; upload malware or try to break, overload or get around the service's security; access other people's accounts or data; copy, scrape or resell the service; or create harmful or illegal content with AI features. We may suspend accounts that do.

## Availability and changes

We work to keep Principle Pitch available and accurate, but we can't promise it will always be uninterrupted or error-free. We may improve, change or remove features over time.

## Ending your account

You can stop using Principle Pitch and cancel at any time. We may suspend or close an account that breaks these terms.

## Liability

Principle Pitch is provided "as is". As far as the law allows, we aren't liable for indirect or consequential losses, and our total liability for any claim is limited to what you paid us in the 12 months before it. Nothing in these terms limits liability that the law doesn't allow us to limit.

## Changes to these terms

We may update these terms. We'll change the date at the top, and we'll tell account holders about significant changes before they take effect.

## Contact

Questions about these terms: [hello@principlepitch.com](mailto:hello@principlepitch.com).
MD,
        ],
    ];
}

/**
 * A simple page: saved row (items, type 'page') over the launch default.
 * @return array{slug:string,title:string,nav:string,desc:string,body:string,updated:string,published:bool,saved:bool}|null
 */
function site_page(string $slug): ?array {
    $def = page_defaults()[$slug] ?? null;
    if (!$def) return null;
    $p = ['slug' => $slug, 'title' => $def['title'], 'nav' => $def['nav'], 'desc' => $def['desc'], 'body' => $def['body'],
          'updated' => PAGE_DEFAULT_DATE, 'published' => true, 'saved' => false];
    $test = $GLOBALS['PP_TEST_PAGES'][$slug] ?? null;   // test hook: acts as a saved DB row
    if ($test !== null) return array_replace($p, $test, ['saved' => true]);
    try {
        $row = q("SELECT title,summary,body,status,updated_at FROM items WHERE type='page' AND slug=?", [$slug])->fetch();
        if ($row) $p = array_replace($p, ['title' => $row['title'], 'desc' => (string)$row['summary'], 'body' => (string)$row['body'],
            'updated' => substr((string)$row['updated_at'], 0, 10), 'published' => $row['status'] === 'published', 'saved' => true]);
    } catch (Throwable $e) {}
    return $p;
}

/** Published simple pages, in footer order. */
function published_pages(): array {
    return array_values(array_filter(array_map('site_page', array_keys(page_defaults())), fn($p) => $p && $p['published']));
}

/** "2026-12-12" -> "12 December 2026" (unchanged if it doesn't parse). */
function human_date(string $ymd): string {
    $t = DateTimeImmutable::createFromFormat('!Y-m-d', $ymd);
    return $t ? $t->format('j F Y') : $ymd;
}
