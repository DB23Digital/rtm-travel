<?php
// contact.php - Handles form submissions from RTM Travel Website

require __DIR__ . '/rtm-lib.php';

// Set CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only process POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get JSON POST body if fetch is used, otherwise get regular form POST
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    $in = is_array($data) ? $data : $_POST;

    // Every value that reaches a mail header goes through rtm_clean_line (no CR/LF)
    $firstName        = rtm_clean_line($in["first-name"] ?? $in["First_name"] ?? '');
    $lastName         = rtm_clean_line($in["last-name"] ?? $in["Last_name"] ?? '');
    $company          = rtm_clean_line($in["company"] ?? $in["Company"] ?? '');
    $email            = filter_var(trim((string) ($in["email"] ?? $in["Email"] ?? '')), FILTER_VALIDATE_EMAIL) ?: '';
    $contactNumber    = rtm_clean_line($in["contact-number"] ?? $in["Contact_number"] ?? '');
    $subjectSelection = rtm_clean_line($in["subject"] ?? $in["Subject"] ?? '');
    $message          = trim(strip_tags((string) ($in["message"] ?? $in["Message"] ?? '')));
    $sourcePage       = rtm_clean_line($in["source-page"] ?? $in["Source_page"] ?? 'Homepage Direct');
    $sourceCta        = rtm_clean_line($in["source-cta"] ?? $in["Source_cta"] ?? 'General Form');
    $consent          = rtm_clean_line($in["popia"] ?? '');
    $honey            = trim((string) ($in["website"] ?? ''));

    // Honeypot: bots fill the hidden field. Pretend success and stop.
    if ($honey !== '') {
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Thank You! Your message has been sent."]);
        exit;
    }

    // Turnstile: verify before anything is logged or mailed
    if (!rtm_turnstile_verify($in["cf-turnstile-response"] ?? null, 'contact')) {
        http_response_code(403);
        echo json_encode(["status" => "error", "message" => "We couldn't verify you're not a bot. Please try again, or email anthea@rtmtravel.co.za."]);
        exit;
    }

    // Check that data was sent to the mailer
    if (empty($firstName) || empty($lastName) || empty($email)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Please complete all required fields."]);
        exit;
    }

    // Set the recipient email address.
    $recipient = "anthea@rtmtravel.co.za";
    $fullName = trim("$firstName $lastName");

    // Set the email subject.
    $subject = !empty($subjectSelection) ? "New Enquiry: $subjectSelection from $fullName ($company)" : "New Corporate Travel Enquiry from $fullName ($company)";

    // Lead log, next to download.php's template-leads.csv above the web root
    $csv = rtm_private_dir() . '/contact-leads.csv';
    $new = !file_exists($csv);
    $fh = @fopen($csv, 'a');
    if ($fh) {
        if (flock($fh, LOCK_EX)) {
            if ($new) {
                fputcsv($fh, ['timestamp_utc', 'name', 'email', 'phone', 'company', 'subject', 'source_page', 'source_cta', 'popia_consent']);
            }
            fputcsv($fh, [gmdate('c'), $fullName, $email, $contactNumber, $company, $subjectSelection, $sourcePage, $sourceCta, $consent === 'Agreed' ? 'yes' : 'not recorded']);
            flock($fh, LOCK_UN);
        }
        fclose($fh);
        @chmod($csv, 0600);
    } else {
        error_log('contact.php: could not open contact-leads.csv; lead is only in the email');
    }

    // Build the email content.
    $email_content = "Name: $fullName\n";
    $email_content .= "Company: $company\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Contact Number: $contactNumber\n";
    $email_content .= "Subject: $subjectSelection\n";
    $email_content .= "Source Page: $sourcePage\n";
    $email_content .= "Campaign / CTA: $sourceCta\n";
    $email_content .= "POPIA consent: " . ($consent === 'Agreed' ? 'Agreed' : 'NOT RECORDED') . "\n";
    $email_content .= "Received: " . gmdate('Y-m-d H:i') . " UTC\n\n";
    $email_content .= "Message:\n$message\n";

    // Send from our own domain so Microsoft 365 accepts it; replies go to the enquirer
    $email_headers = "From: RTM Travel Website <no-reply@rtmtravel.co.za>\r\nReply-To: $fullName <$email>";

    // Send the email.
    if (mail($recipient, $subject, $email_content, $email_headers)) {
        // Set a 200 (okay) response code.
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Thank You! Your message has been sent."]);
    } else {
        // Set a 500 (internal server error) response code.
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Oops! Something went wrong and we couldn't send your message."]);
    }

} else {
    // Not a POST request, set a 403 (forbidden) response code.
    http_response_code(403);
    echo json_encode(["status" => "error", "message" => "There was a problem with your submission, please try again."]);
}
?>
