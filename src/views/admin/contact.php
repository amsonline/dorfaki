<?php
declare(strict_types=1);

/**
 * Dorfaki Admin — Contact Information
 *
 * Edits the contact details displayed on the public website:
 * Tel, Address, Email, Telegram ID, Whatsapp link.
 * Values are stored in MySQL (contact_info table).
 * Fields left blank are hidden on the website.
 */

require_once __DIR__ . '/../../auth.php';
require_once __DIR__ . '/../../db.php';
requireAdmin();

$message   = '';
$messageType = '';

// Default empty values
$tel        = '';
$address    = '';
$email      = '';
$telegram   = '';
$whatsapp   = '';
$lat        = '';
$lng        = '';

// Load existing values from database
try {
    $pdo = dorfakiDb();
    $stmt = $pdo->prepare('SELECT tel, address, email, telegram, whatsapp, lat, lng FROM contact_info WHERE id = 1');
    $stmt->execute();
    $row = $stmt->fetch();
    if ($row) {
        $tel       = $row['tel']        ?? '';
        $address   = $row['address']    ?? '';
        $email     = $row['email']      ?? '';
        $telegram  = $row['telegram']   ?? '';
        $whatsapp  = $row['whatsapp']   ?? '';
    }
} catch (PDOException $e) {
    $message      = 'خطا در اتصال به پایگاه داده: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $messageType  = 'error';
}

// Handle form submission (server-side)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tel       = trim($_POST['tel']        ?? '');
    $address   = trim($_POST['address']    ?? '');
    $email     = trim($_POST['email']      ?? '');
    $telegram  = trim($_POST['telegram']   ?? '');
    $whatsapp  = trim($_POST['whatsapp']   ?? '');
    $lat       = trim($_POST['lat']        ?? '');
    $lng       = trim($_POST['lng']        ?? '');

    try {
        $pdo = dorfakiDb();
        $stmt = $pdo->prepare('
            UPDATE contact_info
            SET tel = :tel,
                address = :address,
                email = :email,
                telegram = :telegram,
                whatsapp = :whatsapp,
                lat = :lat,
                lng = :lng
            WHERE id = 1
        ');
        $stmt->execute([
            ':tel'       => $tel === '' ? null : $tel,
            ':address'   => $address === '' ? null : $address,
            ':email'     => $email === '' ? null : $email,
            ':telegram'  => $telegram === '' ? null : $telegram,
            ':whatsapp'  => $whatsapp === '' ? null : $whatsapp,
            ':lat'       => $lat === '' ? null : $lat,
            ':lng'       => $lng === '' ? null : $lng,
        ]);

        $message      = 'اطلاعات تماس با موفقیت ذخیره شد.';
        $messageType  = 'success';
    } catch (PDOException $e) {
        $message      = 'خطا در ذخیره‌سازی: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $messageType  = 'error';
    }
}

$pageTitle = 'تماس';
$pageSubtitle = 'اطلاعات تماس نمایش داده شده در سایت را ویرایش کنید. فیلدهایی خالی گذاشته شده در سایت نمایش داده نمی‌شوند.';
?>
<?php require_once __DIR__ . '/layout.php'; ?>

<?php if ($message): ?>
    <div class="admin-message alert-<?= $messageType ?> p-4 rounded-xl text-sm mb-6 text-right border shadow-sm">
        <?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    </div>
<?php endif; ?>

<div class="admin-card max-w-2xl">
    <div class="admin-card-header flex items-center gap-3 mb-6 text-right">
        <div class="w-10 h-10 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center font-bold text-lg">
            📩
        </div>
        <div>
            <h2 class="text-xl font-bold text-white">تنظیمات تماس</h2>
            <p class="text-xs text-gray-400">تنظیمات اطلاعات تماس در بوم سایت</p>
        </div>
    </div>

    <form id="contactSettingsForm" method="POST" action="" class="space-y-5">
        <div class="form-field">
            <label class="admin-field-label flex items-center gap-2 text-right" for="tel">
                <span>تلفن</span>
            </label>
            <input type="tel" id="tel" name="tel"
                   value="<?= htmlspecialchars($tel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                   
                   class="admin-input" />
        </div>

        <div class="form-field">
            <label class="admin-field-label flex items-center gap-2 text-right" for="address">
                <span>آدرس</span>
            </label>
            <input type="text" id="address" name="address"
                   value="<?= htmlspecialchars($address, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                   
                   class="admin-input" />
        </div>

        <div class="form-field">
            <label class="admin-field-label flex items-center gap-2 text-right" for="email">
                <span>ایمیل</span>
            </label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                   
                   class="admin-input" />
        </div>

        <div class="form-field">
            <label class="admin-field-label flex items-center gap-2 text-right" for="telegram">
                <span>تلگرام</span>
            </label>
            <input type="text" id="telegram" name="telegram"
                   value="<?= htmlspecialchars($telegram, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                   
                   class="admin-input" />
        </div>

        <div class="form-field">
            <label class="admin-field-label flex items-center gap-2 text-right" for="whatsapp">
                <span>واتساپ</span>
            </label>
            <input type="url" id="whatsapp" name="whatsapp"
                   value="<?= htmlspecialchars($whatsapp, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                   
                   class="admin-input" />
        </div>

        <div class="form-field">
            <label class="admin-field-label flex items-center gap-2 text-right" for="lat">
                <span>عرض</span>
            </label>
            <input type="text" id="lat" name="lat"
                   value="<?= htmlspecialchars($lat, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                   class="admin-input" />
            <span class="text-xs text-gray-400 block mt-1">(عرض برای نقشه)</span>
        </div>

        <div class="form-field">
            <label class="admin-field-label flex items-center gap-2 text-right" for="lng">
                <span>طول</span>
            </label>
            <input type="text" id="lng" name="lng"
                   value="<?= htmlspecialchars($lng, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                   class="admin-input" />
            <span class="text-xs text-gray-400 block mt-1">(طول برای نقشه)</span>
        </div>

        <button type="submit" class="admin-btn w-full py-3">
            ذخیره تغییرات
        </button>
    </form>
</div>

<!-- QR Code Button (below all content) -->
<button id="btnShowQr" class="admin-btn w-full py-3 mt-6 bg-primary-600 hover:bg-primary-500">
    📱 نمایش QR کد تماس
</button>

<!-- QR Code Modal -->
<div id="qrModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm hidden" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="bg-gray-900 rounded-2xl p-6 md:p-8 max-w-md w-full mx-4 shadow-2xl border border-gray-700 text-right">
    <div class="flex justify-end mb-2">
      <button id="qrModalClose" class="text-gray-400 hover:text-white text-sm">بستن</button>
    </div>
    <h3 class="text-white font-bold text-lg mb-3 text-center">QR کد تماس</h3>
    <p class="text-xs text-gray-400 mb-4 text-center">اسکن کنید برای تماس مستقیم</p>
    <div class="flex justify-center mb-4">
      <img id="qrImage" src="" alt="QR Code" class="w-64 h-64 bg-white rounded-lg p-1 border border-gray-300" />
    </div>
    <p class="text-xs text-gray-500 mb-5 text-center break-all" id="qrUrl"></p>
    <button id="qrModalOpen" class="admin-btn w-full py-3 text-sm">بازشه در تب جدید</button>
  </div>
</div>

<?php require_once __DIR__ . '/layout-footer.php'; ?>

<script>
    $(document).ready(function () {
        var $modal    = $('#qrModal');
        var $image    = $('#qrImage');
        var $urlText  = $('#qrUrl');
        var $openBtn  = $('#qrModalOpen');
        var qrUrl     = window.location.origin + '/qr';

        $urlText.text(qrUrl);

        // Generate and show the QR code targeting the same host with /qr endpoint
        $('#btnShowQr').on('click', function () {
            $image.attr('src', 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=' + encodeURIComponent(qrUrl));
            $modal.removeClass('hidden').attr('aria-hidden', 'false');
        });

        function closeModal() {
            $modal.addClass('hidden').attr('aria-hidden', 'true');
            $image.attr('src', '');
        }

        $('#qrModalClose').on('click', closeModal);

        // Close when clicking the backdrop
        $modal.on('click', function (e) {
            if (e.target === $modal[0]) {
                closeModal();
            }
        });

        // Open the QR page in a new tab
        $openBtn.on('click', function () {
            window.open(qrUrl, '_blank');
        });
    });
</script>
