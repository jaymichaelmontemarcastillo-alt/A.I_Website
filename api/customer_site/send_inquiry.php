<?php
// api/customer_site/send_inquiry.php
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../connect/config.php';
require_once __DIR__ . '/../../connect/email_crypto.php';
require_once __DIR__ . '/../../includes/merchandise_catalog.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $firstName      = trim($_POST['firstName']      ?? '');
    $lastName       = trim($_POST['lastName']       ?? '');
    $workEmail      = trim($_POST['workEmail']      ?? '');
    $contactNumber  = trim($_POST['contactNumber']  ?? '');
    $quantityNeeded = trim($_POST['quantityNeeded'] ?? '');
    $neededBy       = trim($_POST['neededBy']       ?? ''); // Preserved in backend, excluded from email display
    $tellUsMore     = trim($_POST['tellUsMore']     ?? '');

    if (empty($firstName) || empty($workEmail)) {
        throw new Exception('Please fill in all required fields.');
    }

    if (!filter_var($workEmail, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format.');
    }

    // Load credentials from the admin-managed email_settings table
    $pdo  = getDBConnection();
    $stmt = $pdo->prepare('SELECT GmailAddress, AppPasswordEncrypted FROM email_settings WHERE id = 1 LIMIT 1');
    $stmt->execute();
    $emailSettings = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$emailSettings || empty($emailSettings['GmailAddress']) || empty($emailSettings['AppPasswordEncrypted'])) {
        throw new Exception('Outgoing email is not configured yet. Please contact the site administrator.');
    }

    $smtpUser = $emailSettings['GmailAddress'];
    $smtpPass = decryptAppPassword($emailSettings['AppPasswordEncrypted']);

    $mail = new PHPMailer(true);

    // SMTP server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    // Attachments handling
    $uploadedFileNames = [];
    if (isset($_FILES['attachReference'])) {
        $files = $_FILES['attachReference'];
        if (is_array($files['name'])) {
            for ($i = 0; $i < count($files['name']); $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $tmpName  = $files['tmp_name'][$i];
                    $fileName = basename($files['name'][$i]);
                    $mail->addAttachment($tmpName, $fileName);
                    $uploadedFileNames[] = $fileName;
                }
            }
        } else {
            if ($files['error'] === UPLOAD_ERR_OK) {
                $tmpName  = $files['tmp_name'];
                $fileName = basename($files['name']);
                $mail->addAttachment($tmpName, $fileName);
                $uploadedFileNames[] = $fileName;
            }
        }
    }

    // Embed the brand logo directly in the email
    $mail->addEmbeddedImage(__DIR__ . '/../../assets/images/AI_Logo.jpg', 'logo_cid', 'AI_Logo.jpg');

    // =========================================================================
    // DYNAMIC DATA EXTRACTION (Supports structured fields and fallback parsing)
    // =========================================================================

    $budgetRange         = trim($_POST['budgetRange'] ?? '');
    $personalNames       = trim($_POST['personalNames'] ?? '');
    $personalDesign      = trim($_POST['personalDesign'] ?? '');
    $giftMessage         = trim($_POST['personalMessage'] ?? '');
    $packaging           = trim($_POST['packaging'] ?? '');
    $addons              = trim($_POST['addons'] ?? '');
    $specialInstructions = trim($_POST['specialInstructions'] ?? '');
    $products            = [];

    if (!empty($_POST['productsData'])) {
        $decoded = json_decode($_POST['productsData'], true);
        if (is_array($decoded)) {
            $products = $decoded;
        }
    }

    // Fallback parsing from tellUsMore (for inquiries submitted without structured POST)
    if (empty($budgetRange) && preg_match('/Budget Range:\s*(.+)$/m', $tellUsMore, $m)) {
        $budgetRange = trim($m[1]);
    }
    if (empty($quantityNeeded) && preg_match('/Number of Gift Sets:\s*(.+)$/m', $tellUsMore, $m)) {
        $qVal = intval(trim($m[1]));
        $quantityNeeded = $qVal . ' gift set' . ($qVal > 1 ? 's' : '');
    }
    if (empty($personalNames) && preg_match('/-\s*Names:\s*(.+)$/m', $tellUsMore, $m)) {
        $personalNames = trim($m[1]);
    }
    if (empty($personalDesign) && preg_match('/-\s*Custom Design \/ Branding:\s*(.+)$/m', $tellUsMore, $m)) {
        $personalDesign = trim($m[1]);
    }
    if (empty($giftMessage) && preg_match('/-\s*Gift Message:\s*(.+)$/m', $tellUsMore, $m)) {
        $giftMessage = trim($m[1]);
    }
    if (empty($packaging) && preg_match('/Packaging:\s*(.+)$/m', $tellUsMore, $m)) {
        $packaging = trim($m[1]);
    }
    if (empty($addons) && preg_match('/Additional Gift Options:\s*(.+)$/m', $tellUsMore, $m)) {
        $addons = trim($m[1]);
    }
    if (empty($specialInstructions) && preg_match('/Special Instructions:\s*(.+)$/m', $tellUsMore, $m)) {
        $specialInstructions = trim($m[1]);
    }

    if (empty($products)) {
        if (preg_match('/-\s*Ready-Made Gift Bundle:\s*(.+?)(?:\s*\((.+?)\))?$/m', $tellUsMore, $m)) {
            $products[] = [
                'name'     => trim($m[1]),
                'category' => 'Ready-Made Gift Set',
                'quantity' => 1,
            ];
        }
        if (preg_match_all('/-\s*(\d+)x\s*(.+?)\s*\((.+?)\)/', $tellUsMore, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $products[] = [
                    'name'     => trim($match[2]),
                    'category' => trim($match[3]),
                    'quantity' => intval($match[1]),
                ];
            }
        }
    }

    if (empty($uploadedFileNames) && preg_match('/Reference Attachments:\s*(.+)$/m', $tellUsMore, $m)) {
        $attLine = trim($m[1]);
        if ($attLine !== 'None attached' && $attLine !== 'No reference files uploaded.') {
            $parts = explode(',', $attLine);
            foreach ($parts as $p) {
                $clean = trim(preg_replace('/\s*\([^)]*\)$/', '', $p));
                if (!empty($clean)) {
                    $uploadedFileNames[] = $clean;
                }
            }
        }
    }

    // Resolve product images against catalog if image path is not explicit
    $projectRoot = dirname(__DIR__, 2);
    $catalogMap = [];
    try {
        if (function_exists('getCustomMerchandiseCatalog')) {
            $catalog = getCustomMerchandiseCatalog();
            foreach ($catalog as $item) {
                $catalogMap[strtolower(trim($item['name']))] = $item['image'];
            }
        }
        if (function_exists('getReadyMadeGiftBundles')) {
            $readyBundles = getReadyMadeGiftBundles();
            foreach ($readyBundles as $bundle) {
                $catalogMap[strtolower(trim($bundle['name']))] = $bundle['image'];
            }
        }
    } catch (Throwable $e) {
        error_log('catalogMap lookup error: ' . $e->getMessage());
    }

    // Embed product thumbnails as CID attachments for email client compatibility
    foreach ($products as $idx => &$prod) {
        if (empty($prod['image'])) {
            $key = strtolower(trim($prod['name']));
            if (isset($catalogMap[$key])) {
                $prod['image'] = $catalogMap[$key];
            }
        }

        $prod['image_src'] = '';
        if (!empty($prod['image'])) {
            $rawPath = ltrim(parse_url($prod['image'], PHP_URL_PATH) ?? '', '/');
            $cleanPath = preg_replace('#^Anything_Inside_Website/#i', '', $rawPath);
            $fullPath = $projectRoot . '/' . $cleanPath;

            if (file_exists($fullPath) && !is_dir($fullPath)) {
                $cid = 'prod_img_' . $idx;
                $mime = mime_content_type($fullPath) ?: 'image/png';
                $mail->addEmbeddedImage($fullPath, $cid, basename($fullPath), 'base64', $mime);
                $prod['image_src'] = 'cid:' . $cid;
            } elseif (filter_var($prod['image'], FILTER_VALIDATE_URL)) {
                $prod['image_src'] = $prod['image'];
            }
        }
    }
    unset($prod);

    // Value sanitizer & empty-state fallback helper (clean "—" em dash)
    $cleanVal = function($val) {
        $trimmed = trim((string)$val);
        if ($trimmed === '' || $trimmed === 'None provided' || $trimmed === 'None selected' || $trimmed === 'Not specified') {
            return '—';
        }
        return htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8');
    };

    $fullName             = htmlspecialchars(trim($firstName . ' ' . $lastName), ENT_QUOTES, 'UTF-8');
    $customerFirstName    = htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8');
    $safeEmail            = htmlspecialchars($workEmail, ENT_QUOTES, 'UTF-8');
    $displayPhone         = ($contactNumber === '' || strcasecmp($contactNumber, 'Not provided') === 0) ? '—' : htmlspecialchars($contactNumber, ENT_QUOTES, 'UTF-8');
    $displayQty           = !empty($quantityNeeded) ? htmlspecialchars($quantityNeeded, ENT_QUOTES, 'UTF-8') : '1 gift set';
    $displayBudget        = (!empty($budgetRange) && strcasecmp($budgetRange, 'Flexible / Not specified') !== 0) ? htmlspecialchars($budgetRange, ENT_QUOTES, 'UTF-8') : 'Flexible';

    $displayPersonalNames = $cleanVal($personalNames);
    $displayPersonalDesign= $cleanVal($personalDesign);
    $displayGiftMessage   = $cleanVal($giftMessage);
    $displayPackaging     = $cleanVal($packaging);
    $displayAddons        = $cleanVal($addons);
    $displayInstructions  = $cleanVal($specialInstructions);
    $currentYear          = date('Y');

    // =========================================================================
    // HTML TEMPLATE SECTIONS (Exact Mockup UI Design)
    // =========================================================================

    // 1. Products Section HTML
    $productsSectionHtml = '';
    $plainProductsText = '';
    if (!empty($products)) {
        $productRowsHtml = '';
        foreach ($products as $idx => $prod) {
            $pName = htmlspecialchars($prod['name'] ?? 'Product', ENT_QUOTES, 'UTF-8');
            $pCat  = htmlspecialchars($prod['category'] ?? 'Gift Item', ENT_QUOTES, 'UTF-8');
            $pQty  = htmlspecialchars((string)($prod['quantity'] ?? 1), ENT_QUOTES, 'UTF-8');
            $pImg  = $prod['image_src'] ?? '';

            $plainProductsText .= "- {$pName} ({$pCat}) - Qty: {$pQty}\n";

            $imgHtml = !empty($pImg)
                ? '<img src="' . htmlspecialchars($pImg, ENT_QUOTES, 'UTF-8') . '" alt="' . $pName . '" width="52" height="52" style="width: 52px; height: 52px; border-radius: 8px; border: 1px solid #e2e8f0; object-fit: contain; background-color: #f8fafc; display: block;" />'
                : '<div style="width: 52px; height: 52px; border-radius: 8px; border: 1px solid #e2e8f0; background-color: #f8fafc; line-height: 52px; text-align: center; font-size: 20px;">🎁</div>';

            $borderStyle = ($idx < count($products) - 1) ? 'border-bottom: 1px solid #f1f5f9;' : '';

            $productRowsHtml .= <<<HTML
            <tr>
              <td style="padding: 12px 0; {$borderStyle}">
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                  <tr>
                    <td width="60" valign="middle" style="width: 60px;">
                      {$imgHtml}
                    </td>
                    <td valign="middle" style="padding-left: 14px;">
                      <div style="font-family: Georgia, 'Times New Roman', serif; font-size: 14.5px; font-weight: 700; color: #0a2a44; line-height: 1.3;">{$pName}</div>
                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12px; color: #64748b; margin-top: 3px;">{$pCat}</div>
                    </td>
                    <td width="90" valign="middle" align="right" style="width: 90px; text-align: right;">
                      <span style="background-color: #fef3c7; color: #0a2a44; font-family: 'Inter', Arial, sans-serif; font-size: 12px; font-weight: 700; padding: 5px 14px; border-radius: 14px; display: inline-block; white-space: nowrap;">Qty: {$pQty}</span>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
HTML;
        }

        $productsSectionHtml = <<<HTML
        <!-- SELECTED PRODUCTS SECTION -->
        <tr>
          <td style="padding-bottom: 20px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border: 1px solid #e8edf5; border-radius: 12px; padding: 18px 20px;">
              <tr>
                <td>
                  <!-- HEADER -->
                  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-bottom: 1px solid #eef2f6; padding-bottom: 10px;">
                    <tr>
                      <td align="left" valign="middle">
                        <div style="font-family: Georgia, 'Times New Roman', serif; font-size: 14px; font-weight: 700; color: #0a2a44; letter-spacing: 0.6px; text-transform: uppercase;">SELECTED PRODUCTS</div>
                      </td>
                      <td align="right" valign="middle">
                        <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; font-weight: 700; color: #0a2a44;">Qty</div>
                      </td>
                    </tr>
                  </table>

                  <!-- PRODUCTS LIST -->
                  <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    {$productRowsHtml}
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>
HTML;
    }

    // 2. Reference Attachments HTML
    $attachmentsHtml = '';
    if (!empty($uploadedFileNames)) {
        $attachmentPills = '';
        foreach ($uploadedFileNames as $fName) {
            $safeFName = htmlspecialchars($fName, ENT_QUOTES, 'UTF-8');
            $attachmentPills .= '<span style="background-color: #edf2f7; border: 1px solid #dce5ee; border-radius: 6px; padding: 4px 10px; font-family: \'Inter\', Arial, sans-serif; font-size: 11.5px; color: #334155; display: inline-block; margin: 3px 6px 3px 0;">🖼️ ' . $safeFName . '</span>';
        }
        $attachmentsHtml = <<<HTML
        <tr>
          <td colspan="3" style="padding-top: 14px; border-top: 1px solid #f1f5f9;">
            <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44; margin-bottom: 6px;">Reference Attachments</div>
            <div>{$attachmentPills}</div>
          </td>
        </tr>
HTML;
    }

    // 3. Personalization & Gift Details Section
    $hasPersonalization = ($displayPersonalNames !== '—' || $displayPersonalDesign !== '—' || $displayGiftMessage !== '—' || $displayPackaging !== '—' || $displayAddons !== '—' || $displayInstructions !== '—' || !empty($attachmentsHtml));

    $personalizationSectionHtml = '';
    if ($hasPersonalization) {
        $personalizationSectionHtml = <<<HTML
        <!-- PERSONALIZATION & GIFT DETAILS -->
        <tr>
          <td style="padding-bottom: 20px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border: 1px solid #e8edf5; border-radius: 12px; padding: 18px 20px;">
              <tr>
                <td>
                  <div style="font-family: Georgia, 'Times New Roman', serif; font-size: 14px; font-weight: 700; color: #0a2a44; letter-spacing: 0.6px; text-transform: uppercase; margin-bottom: 12px;">PERSONALIZATION &amp; GIFT DETAILS</div>

                  <!-- 2-COL DETAILS -->
                  <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                      <!-- LEFT COLUMN -->
                      <td class="stack-col" width="48%" valign="top">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                          <tr>
                            <td style="padding: 8px 0; border-bottom: 1px solid #eef2f6;">
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Names to Include</div>
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px;">{$displayPersonalNames}</div>
                            </td>
                          </tr>
                          <tr>
                            <td style="padding: 8px 0; border-bottom: 1px solid #eef2f6;">
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Custom Design / Branding</div>
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px;">{$displayPersonalDesign}</div>
                            </td>
                          </tr>
                          <tr>
                            <td style="padding: 8px 0;">
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Gift Message</div>
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px; line-height: 1.4;">{$displayGiftMessage}</div>
                            </td>
                          </tr>
                        </table>
                      </td>

                      <!-- VERTICAL DIVIDER -->
                      <td class="divider-col" width="4%" style="width: 4%;" align="center" valign="middle">
                        <div style="width: 1px; height: 130px; background-color: #e2e8f0; margin: 0 auto;"></div>
                      </td>

                      <!-- RIGHT COLUMN -->
                      <td class="stack-col stack-col-right" width="48%" valign="top" style="padding-left: 14px;">
                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                          <tr>
                            <td style="padding: 8px 0; border-bottom: 1px solid #eef2f6;">
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Selected Packaging</div>
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px;">{$displayPackaging}</div>
                            </td>
                          </tr>
                          <tr>
                            <td style="padding: 8px 0; border-bottom: 1px solid #eef2f6;">
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Additional Gift Options</div>
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px;">{$displayAddons}</div>
                            </td>
                          </tr>
                          <tr>
                            <td style="padding: 8px 0;">
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Special Instructions</div>
                              <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px; line-height: 1.4;">{$displayInstructions}</div>
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                    {$attachmentsHtml}
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>
HTML;
    }

    // 4. General message if submitted via contact form without product list
    $generalMessageSectionHtml = '';
    if (!empty($tellUsMore) && empty($products) && !$hasPersonalization) {
        $safeNote = nl2br(htmlspecialchars($tellUsMore, ENT_QUOTES, 'UTF-8'));
        $generalMessageSectionHtml = <<<HTML
        <!-- GENERAL INQUIRY DETAILS -->
        <tr>
          <td style="padding-bottom: 20px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border: 1px solid #e8edf5; border-radius: 12px; padding: 18px 20px;">
              <tr>
                <td>
                  <div style="font-family: Georgia, 'Times New Roman', serif; font-size: 14px; font-weight: 700; color: #0a2a44; letter-spacing: 0.6px; text-transform: uppercase; margin-bottom: 10px;">INQUIRY DETAILS</div>
                  <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13.5px; color: #334155; line-height: 1.6;">{$safeNote}</div>
                </td>
              </tr>
            </table>
          </td>
        </tr>
HTML;
    }

    // =========================================================================
    // DYNAMIC TEMPLATE RENDERER (TAILORED GREETING & WHAT'S NEXT FOR ADMIN VS CUSTOMER)
    // =========================================================================

    $buildEmailContent = function(bool $isForAdmin) use (
        $customerFirstName, $fullName, $safeEmail, $displayPhone, $displayQty,
        $displayBudget, $generalMessageSectionHtml, $productsSectionHtml,
        $personalizationSectionHtml, $plainProductsText, $hasPersonalization,
        $displayPersonalNames, $displayPersonalDesign, $displayGiftMessage,
        $displayPackaging, $displayAddons, $displayInstructions,
        $uploadedFileNames, $currentYear
    ): array {
        if ($isForAdmin) {
            $subject = "New Customer Inquiry: {$fullName} — Anything Inside";
            $preheader = "New customer inquiry received from {$fullName}. Details and requested specifications inside.";
            $greetingHeading = 'New Inquiry from <span style="color: #e6a817;">' . $fullName . '!</span> 🎁';
            $greetingSubline = "A new customer inquiry has just been submitted on the website. Below are the order details, selected products, and personalization specifications for your review.";
            $whatNextHeading = "Next steps for Anything Inside team:";
            $whatNextMessage = "Please review these project details and reach out to {$fullName} ({$safeEmail}) within 1–2 business days with tailored recommendations and a quote.";
        } else {
            $subject = "We received your inquiry — Anything Inside";
            $preheader = "We've received your inquiry and our team will review it shortly. Here's a copy of the details you submitted.";
            $greetingHeading = 'Thanks for reaching out, <span style="color: #e6a817;">' . $customerFirstName . '!</span> 🎁';
            $greetingSubline = "We've received your inquiry and our team will review it shortly. Here's a copy of the details you submitted for your reference.";
            $whatNextHeading = "What happens next?";
            $whatNextMessage = "Our team will review your project details and reach out within 1–2 business days with tailored recommendations and a quote.";
        }

        $html = <<<HTML
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="color-scheme" content="light" />
  <meta name="supported-color-schemes" content="light" />
  <title>{$subject}</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style type="text/css">
    body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
    table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
    img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
    body { margin: 0; padding: 0; width: 100% !important; background-color: #f0f4f8; font-family: 'Inter', Arial, sans-serif; }
    @media only screen and (max-width: 620px) {
      .email-wrapper { width: 100% !important; padding: 10px 8px !important; }
      .email-card { width: 100% !important; border-radius: 12px !important; }
      .header-pad { padding: 20px 18px !important; }
      .body-pad { padding: 22px 16px !important; }
      .stack-col { display: block !important; width: 100% !important; max-width: 100% !important; box-sizing: border-box !important; }
      .divider-col { display: none !important; }
      .stack-col-right { padding-left: 0 !important; padding-top: 10px !important; }
    }
  </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f0f4f8;">

  <!-- PREHEADER -->
  <div style="display: none; font-size: 1px; color: #f0f4f8; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden; mso-hide: all;">
    {$preheader}
  </div>

  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f0f4f8; margin: 0; padding: 24px 0 36px 0;">
    <tr>
      <td align="center" valign="top">

        <!-- 600px MAIN CARD -->
        <table class="email-wrapper email-card" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(10, 42, 68, 0.08);">

          <!-- 1. BRAND HEADER -->
          <tr>
            <td class="header-pad" style="background: linear-gradient(135deg, #0a2540 0%, #0d2d4c 100%); background-color: #0a2a44; padding: 22px 28px; border-radius: 16px 16px 0 0;">
              <table width="100%" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td width="48" valign="middle" style="width: 48px;">
                    <img src="cid:logo_cid" alt="Anything Inside Logo" width="46" height="46" style="width: 46px; height: 46px; border-radius: 50%; display: block; object-fit: cover; border: 2px solid rgba(244,186,49,0.7); background-color: #ffffff;" />
                  </td>
                  <td valign="middle" style="padding-left: 14px;">
                    <div style="font-family: Georgia, 'Times New Roman', serif; font-size: 20px; font-weight: 700; color: #ffffff; letter-spacing: -0.2px; margin: 0; line-height: 1.2;">Anything Inside</div>
                    <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12px; color: rgba(255,255,255,0.75); margin-top: 3px; font-weight: 300;">Custom Merchandise &amp; Curated Gift Sets</div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- 2. MAIN BODY CONTENT -->
          <tr>
            <td class="body-pad" style="padding: 28px 28px 24px 28px; background-color: #ffffff;">
              <table width="100%" cellpadding="0" cellspacing="0" border="0">

                <!-- GREETING / TOP MESSAGE (DYNAMIC BASED ON RECIPIENT) -->
                <tr>
                  <td style="padding-bottom: 22px;">
                    <div style="font-family: Georgia, 'Times New Roman', serif; font-size: 23px; font-weight: 700; color: #0a2a44; line-height: 1.3; margin: 0 0 10px 0;">
                      {$greetingHeading}
                    </div>
                    <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13.5px; color: #4a5568; line-height: 1.6; margin: 0;">
                      {$greetingSubline}
                    </div>
                  </td>
                </tr>

                <!-- INQUIRY OVERVIEW CARD (NO TIMELINE, NO ADDRESS) -->
                <tr>
                  <td style="padding-bottom: 20px;">
                    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f8fafc; border: 1px solid #e8edf5; border-radius: 12px; padding: 18px 20px;">
                      <tr>
                        <td>
                          <!-- BADGE -->
                          <div style="margin-bottom: 12px;">
                            <span style="background-color: #f6c344; color: #0a2a44; font-family: 'Inter', Arial, sans-serif; font-size: 10px; font-weight: 800; letter-spacing: 0.9px; text-transform: uppercase; padding: 4px 10px; border-radius: 4px; display: inline-block;">INQUIRY OVERVIEW</span>
                          </div>

                          <!-- 2-COL TABLE -->
                          <table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                              <!-- LEFT COLUMN -->
                              <td class="stack-col" width="48%" valign="top">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                  <tr>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #eef2f6;">
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Customer Name</div>
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px;">{$fullName}</div>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #eef2f6;">
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Work Email</div>
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px; word-break: break-all;">{$safeEmail}</div>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td style="padding: 8px 0;">
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Contact Number</div>
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px;">{$displayPhone}</div>
                                    </td>
                                  </tr>
                                </table>
                              </td>

                              <!-- VERTICAL DIVIDER -->
                              <td class="divider-col" width="4%" style="width: 4%;" align="center" valign="middle">
                                <div style="width: 1px; height: 130px; background-color: #e2e8f0; margin: 0 auto;"></div>
                              </td>

                              <!-- RIGHT COLUMN -->
                              <td class="stack-col stack-col-right" width="48%" valign="top" style="padding-left: 14px;">
                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                  <tr>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #eef2f6;">
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Quantity Needed</div>
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px;">{$displayQty}</div>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td style="padding: 8px 0;">
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; font-weight: 700; color: #0a2a44;">Budget Range</div>
                                      <div style="font-family: 'Inter', Arial, sans-serif; font-size: 13px; color: #334155; margin-top: 2px;">{$displayBudget}</div>
                                    </td>
                                  </tr>
                                </table>
                              </td>
                            </tr>
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>

                {$generalMessageSectionHtml}

                {$productsSectionHtml}

                {$personalizationSectionHtml}

                <!-- 5. WHAT HAPPENS NEXT SECTION -->
                <tr>
                  <td style="padding-top: 6px; padding-bottom: 24px;">
                    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #0a2a44; border-radius: 12px; padding: 22px 24px;">
                      <tr>
                        <!-- LEFT TEXT WITH YELLOW BAR -->
                        <td valign="middle" style="border-left: 3.5px solid #f4ba31; padding-left: 16px;">
                          <div style="font-family: Georgia, 'Times New Roman', serif; font-size: 16px; font-weight: 700; color: #ffffff; margin: 0 0 5px 0;">{$whatNextHeading}</div>
                          <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12.5px; color: #d0dbe5; line-height: 1.55; margin: 0;">
                            {$whatNextMessage}
                          </div>
                        </td>
                        <!-- RIGHT GOLD GIFT BOX ICON -->
                        <td width="55" valign="middle" align="right" style="width: 55px; text-align: right; padding-left: 12px;">
                          <svg width="42" height="42" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg" style="display: block;">
                            <rect x="6" y="17" width="32" height="21" rx="3" stroke="#f4ba31" stroke-width="2.5"/>
                            <path d="M22 17V38" stroke="#f4ba31" stroke-width="2.5"/>
                            <path d="M4 17H40" stroke="#f4ba31" stroke-width="2.5"/>
                            <path d="M22 17C22 17 19 8 13 8C8 8 7 13 11 17H22Z" stroke="#f4ba31" stroke-width="2.5" stroke-linejoin="round"/>
                            <path d="M22 17C22 17 25 8 31 8C36 8 37 13 33 17H22Z" stroke="#f4ba31" stroke-width="2.5" stroke-linejoin="round"/>
                          </svg>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>

                <!-- 6. FOOTER (NO ADDRESS, NO TIMELINE) -->
                <tr>
                  <td align="center" style="padding-top: 8px; padding-bottom: 8px; text-align: center;">
                    <div style="font-family: 'Inter', Arial, sans-serif; font-size: 12px; color: #718096; line-height: 1.6;">
                      &copy; {$currentYear} <span style="color: #d99b26; font-weight: 600;">Anything Inside</span>. All rights reserved.
                    </div>
                  </td>
                </tr>

              </table>
            </td>
          </tr>

        </table>

      </td>
    </tr>
  </table>

</body>
</html>
HTML;

        // Plain-text alternative
        $introText = $isForAdmin
            ? "New Customer Inquiry Received!\n{$greetingSubline}\n\n"
            : "Thanks for reaching out, {$customerFirstName}!\nWe've received your inquiry and our team will review it shortly. Here's a copy of the details you submitted for your reference.\n\n";

        $alt = $introText
            . "INQUIRY OVERVIEW\n"
            . "- Customer Name: {$fullName}\n"
            . "- Work Email: {$safeEmail}\n"
            . "- Contact Number: {$displayPhone}\n"
            . "- Quantity Needed: {$displayQty}\n"
            . "- Budget Range: {$displayBudget}\n\n";

        if (!empty($plainProductsText)) {
            $alt .= "SELECTED PRODUCTS\n" . $plainProductsText . "\n";
        }

        if ($hasPersonalization) {
            $alt .= "PERSONALIZATION & GIFT DETAILS\n"
                . "- Names to Include: {$displayPersonalNames}\n"
                . "- Custom Design / Branding: {$displayPersonalDesign}\n"
                . "- Gift Message: {$displayGiftMessage}\n"
                . "- Selected Packaging: {$displayPackaging}\n"
                . "- Additional Gift Options: {$displayAddons}\n"
                . "- Special Instructions: {$displayInstructions}\n";

            if (!empty($uploadedFileNames)) {
                $alt .= "- Reference Attachments: " . implode(', ', $uploadedFileNames) . "\n";
            }
            $alt .= "\n";
        }

        $alt .= "{$whatNextHeading}\n{$whatNextMessage}\n\n"
            . "© {$currentYear} Anything Inside. All rights reserved.";

        return [
            'subject' => $subject,
            'html'    => $html,
            'alt'     => $alt,
        ];
    };

    // =========================================================================
    // 1. SEND CUSTOMER CONFIRMATION EMAIL
    // =========================================================================
    $customerEmail = $buildEmailContent(false);
    $mail->isHTML(true);
    $mail->clearAllRecipients();
    $mail->clearReplyTos();
    $mail->setFrom($smtpUser, 'Anything Inside');
    $mail->addAddress($workEmail, $fullName);
    $mail->addReplyTo($smtpUser, 'Anything Inside');
    $mail->Subject = $customerEmail['subject'];
    $mail->Body    = $customerEmail['html'];
    $mail->AltBody = $customerEmail['alt'];
    $mail->send();

    // =========================================================================
    // 2. SEND ADMIN NOTIFICATION EMAIL
    // =========================================================================
    $adminEmail = $buildEmailContent(true);
    $mail->isHTML(true);
    $mail->clearAllRecipients();
    $mail->clearReplyTos();
    $mail->setFrom($smtpUser, 'Anything Inside Notifications');
    $mail->addAddress($smtpUser, 'Anything Inside Admin');
    $mail->addReplyTo($workEmail, $fullName); // Admin can hit "Reply" to directly email the customer
    $mail->Subject = $adminEmail['subject'];
    $mail->Body    = $adminEmail['html'];
    $mail->AltBody = $adminEmail['alt'];
    $mail->send();

    echo json_encode(['success' => true, 'message' => 'Inquiry sent successfully.']);

} catch (Exception $e) {
    error_log('send_inquiry.php: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
