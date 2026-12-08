<?php
declare(strict_types=1);

/**
 * Dorfaki — QR Landing Page (/qr)
 *
 * A lightweight landing page for the contact QR code. Shows the hero title,
 * hero content and the body-bg image, followed by the contact section only
 * (address, map and contact ways).
 *
 * All content is populated from MySQL at page load time.
 */

require_once __DIR__ . '/../db.php';

// Load contact info
$contact = [
    'tel'        => '',
    'address'    => '',
    'email'      => '',
    'telegram'   => '',
    'whatsapp'   => '',
    'lat'        => '',
    'lng'        => '',
];

// Load website info (hero title / hero content)
$website = [
    'title'            => '',
    'hero_title'       => '',
    'hero_subtitle'    => '',
];

try {
    $pdo = dorfakiDb();

    $stmt = $pdo->prepare('SELECT tel, address, email, telegram, whatsapp, lat, lng FROM contact_info WHERE id = 1');
    $stmt->execute();
    $row = $stmt->fetch();
    if ($row) {
        $contact = [
            'tel'        => $row['tel']        ?? '',
            'address'    => $row['address']    ?? '',
            'email'      => $row['email']      ?? '',
            'telegram'   => $row['telegram']   ?? '',
            'whatsapp'   => $row['whatsapp']   ?? '',
            'lat'        => $row['lat']        ?? '',
            'lng'        => $row['lng']        ?? '',
        ];
    }

    $stmt = $pdo->prepare('SELECT * FROM website_info WHERE id = 1');
    $stmt->execute();
    $row = $stmt->fetch();
    if ($row) {
        foreach ($website as $key => $default) {
            $website[$key] = $row[$key] ?? $default;
        }
    }
} catch (PDOException $e) {
    error_log('QR page load error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($website['title'] ?: 'محمدرضا درفکی | مشاور املاک', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
  <meta name="robots" content="noindex, nofollow" />

  <!-- Vazirmatn Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@100..900&display=swap"
    rel="stylesheet" />

  <!-- Built Tailwind CSS -->
  <link href="/css/output.css" rel="stylesheet" />

  <!-- Custom button style (Tailwind purges classes only found in .html/.js,
       so large-button utilities are defined here to guarantee they render) -->
  <style>
    .btn-website {
      display: inline-block;
      max-width: 320px;
      width: 100%;
      padding: 1.25rem 2.5rem;
      background: #0284c7;
      border-radius: 1rem;
      color: #fff;
      font-size: 1.5rem;
      font-weight: 900;
      text-align: center;
      text-decoration: none;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
      transition: all 0.2s ease;
    }
    .btn-website:hover {
      background: #0369a1;
      box-shadow: 0 0 40px rgba(2, 132, 199, 0.6);
      transform: translateY(-2px);
    }
  </style>
</head>

<body class="bg-dorfaki text-gray-200 antialiased">

  <!-- ===== Hero Section ===== -->
  <section class="relative min-h-[60vh] overflow-hidden" id="home">
    <div class="container mx-auto px-4 lg:px-8 relative z-10 flex h-full flex-col lg:flex-row items-center justify-center gap-8 lg:gap-16 text-center">
      <div class="max-w-[42rem] lg:order-1">
        <h1 class="text-5xl lg:text-7xl font-black text-white mb-3 leading-none">
          <?= htmlspecialchars($website['hero_title'] ?: 'محمدرضا درفکی', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </h1>
        <p class="text-2xl lg:text-3xl text-gray-400 mb-6">
          <?= htmlspecialchars($website['hero_subtitle'] ?: 'مشاور املاک حیدرآباد', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </p>
      </div>
      <div class="max-w-[55vw] relative lg:order-2">
        <img
          src="/images/body-bg.png"
          alt="<?= htmlspecialchars($website['hero_title'] ?: 'محمدرضا درفکی', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
          class="max-w-full max-h-[82vh] w-auto h-auto object-contain mx-auto"
        />
      </div>
    </div>
  </section>

  <!-- ===== Go to Website Button ===== -->
  <div class="container mx-auto px-4 lg:px-8 py-8 text-center">
    <a href="/" class="btn-website">وب‌سایت</a>
  </div>

  <!-- ===== Contact Section (shared with home page) ===== -->
  <?php require_once __DIR__ . '/partials/contact-section.php'; ?>

</body>

</html>
