<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Pocket insurance payments, collected on this site
|--------------------------------------------------------------------------
| One standalone file: plain PHP 7.1 or later. It needs no framework,
| no Composer, no database and no .env.
|
| SET UP
|   1. Upload this file to the site's web root (the folder with the home
|      page's index.php), under any name, e.g.
|          https://shrigodahealthcare.com/make_payment.php
|      POCKET_HOSTED_PAYMENT_URL on the platform is that exact address.
|   2. Paste the shared secret in SETTINGS below. It is the same value as
|      POCKET_HOSTED_PAYMENT_SECRET in the Pocket platform's .env.
|   3. Razorpay Dashboard -> Account & Settings -> Website and app details:
|      this site must be listed. Payments are taken from this site.
|   4. The server must not send "X-Frame-Options" for this file; the file
|      sends its own rule. Run "php artisan pocket:hosted-payment-check" on
|      the platform: it reports anything still missing.
|
| WHAT IT DOES
| The Pocket platform's payment page shows this page in a frame, so the
| customer never leaves the platform's page. This page only opens Razorpay
| Checkout on the platform's Razorpay order - the same window, behaving the
| same way, as the platform's own page showed - and tells the platform's page
| when it is paid or closed. The platform then confirms the payment with
| Razorpay itself, issues the policy and shows the policy copy, as before.
|
|   - The address carries only the Razorpay key id (public), the order id,
|     the amount and the platform page's origin. It is signed with the
|     shared secret and is valid for a limited time.
|   - How Checkout looks (business name, logo, colour, the customer's name
|     and email) is sent by the platform's page with window.postMessage,
|     never in the address, so it stays out of server logs.
|   - Only the platform's page may show this page in a frame
|     (Content-Security-Policy: frame-ancestors), and only it hears the
|     answer.
|   - Razorpay sees only this site: the page's address without the signed
|     order, and this site's origin as the referrer. Nothing it is sent
|     names the platform's domain, so the payment matches the website
|     registered on the Razorpay account.
|
| Signing, the same on both sites: payload = base64url(JSON) and
| signature = hex HMAC-SHA256(secret, "pocket-pay.frame.v1." . payload).
*/

/* ============================ SETTINGS ============================ */
$POCKET_PAY_SETTINGS = [
    // The same value as POCKET_HOSTED_PAYMENT_SECRET on the Pocket platform (at least 32 characters).
    'shared_secret' => '5f0aac8e1013d53ef6503eb6a1090ed2db3dba3b8193a98d2f33371272901245',

    // Optional. The only sites that may show this page, comma separated, e.g. 'bimasuraksha.com,vendor.example'.
    // Leave empty to allow any https site the platform signed for (the signature already proves it is the platform).
    'parent_hosts'  => '',
];
/* ================================================================== */

const POCKET_PAY_FRAME = 'pocket-pay.frame.v1';
const POCKET_PAY_SKEW  = 300;   // seconds the two servers' clocks may differ //

header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');   // Razorpay sees this site's origin, and nothing of the address //

/**
 * A setting: from SETTINGS above; else the server's environment (POCKET_PAY_SHARED_SECRET,
 * POCKET_PAY_PARENT_HOSTS); else a .env file one folder above this one, when there is one.
 */
function pocket_pay_setting(string $key, string $env): string {
    $value = trim((string) ($GLOBALS['POCKET_PAY_SETTINGS'][$key] ?? ''));
    if($value !== '') {
        return $value;
    }

    $value = getenv($env);
    if(is_string($value) && trim($value) !== '') {
        return trim($value);
    }

    static $file = null;
    if($file === null) {
        $file = [];
        $path = dirname(__DIR__) . '/.env';
        if(is_readable($path)) {
            foreach(file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                if(preg_match('/^\s*([A-Z0-9_]+)\s*=\s*(.*)\s*$/', $line, $m)) {
                    $file[$m[1]] = trim((string) preg_replace('/\s+#.*$/', '', $m[2]), " \t\"'");
                }
            }
        }
    }

    return (string) ($file[$env] ?? '');
}

/**
 * What the platform signed, or why it cannot be used.
 *
 * @return array{0: ?array, 1: string}  [the order, ''] or [null, a reason the platform's check command explains]
 */
function pocket_pay_read(string $payload, string $signature): array {
    $secret = pocket_pay_setting('shared_secret', 'POCKET_PAY_SHARED_SECRET');
    if(strlen($secret) < 32) {
        return [null, 'not-set-up'];
    }
    if($payload === '' || strlen($payload) > 4000
        || !hash_equals(hash_hmac('sha256', POCKET_PAY_FRAME . '.' . $payload, $secret), strtolower(trim($signature)))) {
        return [null, 'bad-signature'];
    }

    $json = base64_decode(strtr($payload, '-_', '+/'), true);
    $data = $json === false ? null : json_decode($json, true);
    $now  = time();

    if(!is_array($data) || (int) ($data['v'] ?? 0) !== 1 || empty($data['key']) || empty($data['order_id']) || (int) ($data['amount'] ?? 0) < 100) {
        return [null, 'bad-order'];
    }
    if((int) ($data['exp'] ?? 0) < $now - POCKET_PAY_SKEW || (int) ($data['iat'] ?? 0) > $now + POCKET_PAY_SKEW) {
        return [null, 'expired'];
    }

    /* the page that may show this one and hear its answer: https (http only on this machine, for testing), and on the list when there is one */
    $parts = parse_url((string) ($data['origin'] ?? ''));
    $host  = strtolower((string) ($parts['host'] ?? ''));
    $local = in_array($host, ['localhost', '127.0.0.1'], true);
    $only  = array_filter(array_map('trim', explode(',', strtolower(pocket_pay_setting('parent_hosts', 'POCKET_PAY_PARENT_HOSTS')))));

    if($host === '' || !in_array($parts['scheme'] ?? '', $local ? ['https', 'http'] : ['https'], true) || ($only && !in_array($host, $only, true))) {
        return [null, 'origin-not-allowed'];
    }
    $data['origin'] = strtolower($parts['scheme'] . '://' . $host) . (isset($parts['port']) ? ':' . (int) $parts['port'] : '');

    return [$data, ''];
}

[$order, $problem] = pocket_pay_read((string) ($_GET['p'] ?? ''), (string) ($_GET['s'] ?? ''));

header('Content-Type: text/html; charset=utf-8');
if(!$order) {
    /* nothing to open, and nobody to trust with an answer: say so in the frame */
    header("Content-Security-Policy: frame-ancestors 'self' https:");
    header('X-Pocket-Pay-Error: ' . $problem);
    http_response_code($problem === 'not-set-up' ? 503 : 400);
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Payment</title></head>'
        . '<body style="margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:rgba(15,23,42,.55);font-family:-apple-system,Segoe UI,Roboto,Arial,sans-serif">'
        . '<div style="background:#fff;border-radius:14px;padding:24px 28px;max-width:360px;text-align:center;color:#1e2a3a">'
        . '<strong>This payment window cannot be opened</strong><p style="color:#5a6b80;font-size:14px">It has expired or is not valid. Go back and press Pay again.</p></div></body></html>';
    return;
}

header('Content-Security-Policy: frame-ancestors ' . $order['origin']);

$options = [
    'key'      => (string) $order['key'],
    'order_id' => (string) $order['order_id'],
    'amount'   => (int) $order['amount'],
    'currency' => (string) ($order['currency'] ?? 'INR'),
];
$flags = JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="pocket-pay-version" content="3">
    <title>Payment</title>
    <style>html, body { margin:0; background:transparent; }</style>
</head>
<body>
<script>
/*
| Razorpay records this page's address as the website the payment is made on, and the account allows only its
| registered websites. So the address is cut back to this site's page alone before Checkout loads: the signed
| order in it (already read above) never reaches Razorpay. The platform's page sends no referrer to this one.
*/
var pocketPayAddress = location.href;
try { history.replaceState(null, '', location.pathname); } catch(e) {}
</script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function() {
    var parentOrigin = <?= json_encode($order['origin'], $flags) ?>;
    var options      = <?= json_encode($options, $flags) ?>;
    var answered     = false;
    var opened       = false;

    /* the platform's page, and only it, hears what happened */
    function tell(status, values) {
        if(answered) { return; }
        if(status === 'success') { answered = true; }
        var message = { source: 'pocket-pay', status: status };
        for(var k in (values || {})) { message[k] = values[k] || ''; }
        window.parent.postMessage(message, parentOrigin);
    }

    if(typeof Razorpay === 'undefined') {
        document.body.innerHTML = '<div style="position:fixed;inset:0;display:flex;align-items:center;justify-content:center;font-family:Arial,sans-serif">'
            + '<div style="background:#fff;border-radius:14px;padding:22px 26px;text-align:center">The payment window could not load. '
            + '<button onclick="location.replace(pocketPayAddress)" style="margin-left:6px">Try again</button></div></div>';
        return;
    }

    /* how Checkout looks, as the platform's own page always showed it: only these, only text */
    function text(value, max) { return typeof value === 'string' ? value.slice(0, max) : ''; }
    function look(l) {
        l = l || {};
        var prefill = l.prefill || {};
        var color   = text(l.theme && l.theme.color, 9);
        if(text(l.name, 120))                         { options.name = text(l.name, 120); }
        if(text(l.description, 255))                  { options.description = text(l.description, 255); }
        var image   = typeof l.image === 'string' ? l.image : '';   // a link, or the logo itself as image data //
        if(/^https?:\/\/\S{1,500}$/i.test(image) || (image.length < 300000 && /^data:image\/(png|jpeg|gif|webp);base64,[a-z0-9+\/]+=*$/i.test(image))) { options.image = image; }
        if(/^#[0-9a-f]{3,8}$/i.test(color))           { options.theme = { color: color }; }
        options.prefill = { name: text(prefill.name, 120), email: text(prefill.email, 120), contact: text(prefill.contact, 20) };
    }

    /*
    | Behaves as the platform's own page always has (its razorpay.js, with confirmCancel and retryOnFail):
    |   paid    - the platform's page is told, and posts it;
    |   failed  - Checkout opens again, for another try;
    |   closed  - the platform's page asks "Do you want to exit?": Stay opens Checkout again, Leave posts it as cancelled.
    */
    var checkout = null;
    function open() {
        if(opened) { return; }
        opened = true;

        options.handler = function(r) {
            tell('success', { razorpay_payment_id: r.razorpay_payment_id, razorpay_order_id: r.razorpay_order_id, razorpay_signature: r.razorpay_signature });
        };
        options.modal = { ondismiss: function() { tell('dismissed', {}); } };

        checkout = new Razorpay(options);
        checkout.on('payment.failed', function() {
            checkout = new Razorpay(options);
            checkout.open();
        });

        tell('ready', {});
        checkout.open();
    }

    window.addEventListener('message', function(event) {
        var d = event.data || {};
        if(event.origin !== parentOrigin || event.source !== window.parent || d.source !== 'pocket-pay-parent') { return; }
        if(d.type === 'look') { look(d.look); open(); }
        if(d.type === 'reopen' && checkout && !answered) { checkout.open(); }
    });

    tell('loaded', {});
    setTimeout(open, 3000);   // the platform's page did not answer: open Checkout as it is //
})();
</script>
</body>
</html>
