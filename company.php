<?php
/*
 * Company details for the policy pages. Change them here only: every policy
 * page reads them from this file. Plain text, printed safely by company_e().
 */

define('COMPANY_LEGAL_NAME', 'Shrigoda Healthcare Services Private Limited');
define('COMPANY_BRANDS', 'BeyondSure and BeyondSure+');

define('COMPANY_REGISTERED_OFFICE', '1/1A, Biplabi Anukul Chand, Princep Street, Kolkata - 700072, West Bengal, India');
define('COMPANY_CORPORATE_OFFICE', '203, Shivam Square, 4 Sahar Road, Andheri (E), Mumbai - 400069, Maharashtra, India');

// Shown on the Privacy Policy once filled in.
define('COMPANY_GSTIN', '');
define('COMPANY_CIN', '');

define('COMPANY_EMAIL', 'support@shrigodahealthcare.com');
define('COMPANY_PHONE', '+91 70440 06621');
// The WhatsApp button: country code and number, digits only.
define('COMPANY_WHATSAPP', '917044006621');

// Required by law to be named on the site: fill in before publishing.
define('GRIEVANCE_OFFICER_NAME', '');
define('GRIEVANCE_OFFICER_DESIGNATION', 'Grievance Officer');
define('GRIEVANCE_OFFICER_EMAIL', 'support@shrigodahealthcare.com');
define('GRIEVANCE_HOURS', 'Monday to Saturday, 10 am to 7 pm');

// The date the policies take effect, e.g. '1 January 2027'.
define('POLICIES_LAST_UPDATED', '15 June 2026');
// true shows a "Draft for legal review" banner on every policy. Set to false to publish.
define('POLICIES_DRAFT', false);

function company_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
