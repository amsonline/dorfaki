<?php
declare(strict_types=1);

/**
 * Dorfaki — Contact Section Partial
 *
 * Renders the contact section of the public website (title, description,
 * contact buttons/ways, address and map). The contact form is NOT included
 * here — it is rendered separately on the home page only.
 *
 * Values are loaded from MySQL (contact_info table). Blank fields are hidden.
 *
 * Usage:
 *   $contact = [ 'tel' => '', 'address' => '', ... ]; // loaded from DB
 *   require_once 'partials/contact-section.php';
 */

// Helper: render a contact list item; returns '' if blank (hidden)
function renderContactItem(string $icon, string $key, array $contact): string
{
    $value = trim($contact[$key] ?? '');
    if ($value === '') {
        return '';
    }

    $escapedValue = htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $escapedIcon  = htmlspecialchars($icon, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $display = $escapedValue;
    switch ($key) {
        case 'tel':
            $display = '<a href="tel:' . $escapedValue . '" class="text-primary-400 hover:underline">' . $escapedValue . '</a>';
            break;
        case 'email':
            $display = '<a href="mailto:' . $escapedValue . '" class="text-primary-400 hover:underline">' . $escapedValue . '</a>';
            break;
        case 'telegram':
            $tg = str_starts_with($value, '@') ? substr($value, 1) : $value;
            $display = '<a href="https://t.me/' . htmlspecialchars($tg, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" target="_blank" rel="noopener noreferrer" class="text-primary-400 hover:underline">' . $escapedValue . '</a>';
            break;
        case 'whatsapp':
            $display = '<a href="' . $escapedValue . '" target="_blank" rel="noopener noreferrer" class="text-primary-400 hover:underline">' . $escapedValue . '</a>';
            break;
    }

    return '<li class="contact-item flex items-center gap-3 text-sm text-gray-300">
        <span class="contact-icon">' . $escapedIcon . '</span>
        <span class="contact-value">' . $display . '</span>
    </li>';
}
?>
<!-- ===== Contact Section ===== -->
<section class="py-12 lg:py-20" id="contact">
  <div class="container mx-auto px-4 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-2xl lg:text-3xl font-bold text-white mb-3">تماس با ما</h2>
      <p class="text-gray-400 max-w-2xl mx-auto">
        آماده پاسخ‌گویی به سؤالات شما هستیم
      </p>
    </div>

    <!-- Two-column map and contact buttons area -->
    <div class="grid lg:grid-cols-2 gap-8 mb-8">
      <!-- Right: Contact Buttons -->
      <div>
        <div class="space-y-3">
          <?php if ($contact['tel']): ?>
          <div>
            <button class="w-full bg-primary-600 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all text-right">
              <span class="font-medium">☎️ تلفن</span>
              <span class="ml-2 text-gray-300"><?= htmlspecialchars($contact['tel'], ENT_QUOTES, 'UTF-8') ?></span>
            </button>
          </div>
          <?php endif; ?>

          <?php if ($contact['whatsapp']): ?>
          <div>
            <a href="<?= htmlspecialchars($contact['whatsapp'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer"
               class="w-full bg-green-500 text-white py-2 px-4 rounded-lg hover:opacity-90 transition-all text-right inline-block">
              <span class="font-medium">واتس‌اپ</span>
              <span class="ml-2 text-gray-300">ارسال پیام</span>
            </a>
          </div>
          <?php endif; ?>

          <?php if ($contact['telegram']): ?>
          <div>
            <a href="https://t.me/<?= htmlspecialchars($contact['telegram'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer"
               class="w-full bg-blue-500 text-white py-2 px-4 rounded-lg hover:opacity-90 transition-all text-right inline-block">
              <span class="font-medium">تلگرام</span>
              <span class="ml-2 text-gray-300">ارسال پیام</span>
            </a>
          </div>
          <?php endif; ?>

          <?php if ($contact['email']): ?>
          <div>
            <a href="mailto:<?= htmlspecialchars($contact['email'], ENT_QUOTES, 'UTF-8'); ?>"
               class="w-full bg-yellow-500 text-white py-2 px-4 rounded-lg hover:opacity-90 transition-all text-right inline-block">
              <span class="font-medium">ایمیل</span>
              <span class="ml-2 text-gray-300">ارسال ایمیل</span>
            </a>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <!-- Left: Map -->
      <div>
        <?php if ($contact['lat'] && $contact['lng']): ?>
        <?php $mapSrc = 'https://www.openstreetmap.org/export/embed.html?bbox=' . (htmlspecialchars($contact['lng'], ENT_QUOTES, 'UTF-8') - 0.01) . ',' . (htmlspecialchars($contact['lat'], ENT_QUOTES, 'UTF-8') - 0.01) . ',' . (htmlspecialchars($contact['lng'], ENT_QUOTES, 'UTF-8') + 0.01) . ',' . (htmlspecialchars($contact['lat'], ENT_QUOTES, 'UTF-8') + 0.01) . '&layer=map&marker=' . htmlspecialchars($contact['lat'], ENT_QUOTES, 'UTF-8') . ',' . htmlspecialchars($contact['lng'], ENT_QUOTES, 'UTF-8'); ?>
        <div class="border rounded-lg overflow-hidden shadow-md mb-4" style="height: 300px;">
          <iframe
            width="100%"
            height="100%"
            frameborder="0"
            style="border:0"
            allowfullscreen
            src="<?= $mapSrc ?>"
          ></iframe>
          <p class="text-center text-sm text-gray-400 pt-2">
            <?= htmlspecialchars($contact['address'], ENT_QUOTES, 'UTF-8') ?: 'موقعیت انتخاب شده' ?>
          </p>
        </div>
        <div class="text-center">
          <a href="https://www.openstreetmap.org/search?lat=<?= htmlspecialchars($contact['lat'], ENT_QUOTES, 'UTF-8') ?>&lon=<?= htmlspecialchars($contact['lng'], ENT_QUOTES, 'UTF-8') ?>&zoom=14#map=14/<?= htmlspecialchars($contact['lat'], ENT_QUOTES, 'UTF-8') ?>/<?= htmlspecialchars($contact['lng'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
             class="text-primary-400 hover:underline text-sm">
            مشاهده روی نقشه OpenStreetMap
          </a>
        </div>
        <?php else: ?>
        <div class="py-12 text-center text-gray-500">
          <span class="text-3xl mb-2">🗺️</span>
          <p>عرض و طول جغرافیایی وارد نشده است</p>
        </div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>

