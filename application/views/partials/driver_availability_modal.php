<?php
$driverModalPayload = (!empty($driver_modal_data) && is_array($driver_modal_data))
  ? $driver_modal_data
  : null;
$driverModalActive = $driverModalPayload !== null;

$driverModalCar = trim((string) ($driverModalPayload['car_name'] ?? ($driver_modal_default_car ?? '')));
$driverModalStart = trim((string) ($driverModalPayload['date_start'] ?? ($driver_modal_default_start ?? '')));
$driverModalEnd = trim((string) ($driverModalPayload['date_end'] ?? ($driver_modal_default_end ?? '')));
$driverModalMode = (int) ($driverModalPayload['mode'] ?? ($driver_modal_default_mode ?? 1));
$driverModalInlineChangeDate = !empty($driver_modal_inline_change_date);

$driverModalDateLabel = '';
if ($driverModalStart !== '') {
  $startTs = strtotime($driverModalStart);
  $startFmt = $startTs !== false ? date('d M Y', $startTs) : $driverModalStart;
  if ($driverModalEnd !== '' && $driverModalEnd !== $driverModalStart && $driverModalMode !== 3) {
    $endTs = strtotime($driverModalEnd);
    $endFmt = $endTs !== false ? date('d M Y', $endTs) : $driverModalEnd;
    $driverModalDateLabel = $startFmt . ' – ' . $endFmt;
  } else {
    $driverModalDateLabel = $startFmt;
  }
}

$driverModalWaMessage = 'Hello, I would like to book a car with a driver';
if ($driverModalCar !== '') {
  $driverModalWaMessage .= ' (' . $driverModalCar . ')';
}
if ($driverModalDateLabel !== '') {
  $driverModalWaMessage .= ' for ' . $driverModalDateLabel;
}
$driverModalWaMessage .= '.';
$driverModalWhatsAppUrl = 'https://api.whatsapp.com/send?phone=+6281139617176&text=' . rawurlencode($driverModalWaMessage);
?>

<style>
  /* Driver Availability Modal */
  .driver-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 10050;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(4px);
  }

  .driver-modal-overlay.is-open {
    display: flex;
  }

  .driver-modal-card {
    position: relative;
    width: 100%;
    max-width: 460px;
    max-height: 92vh;
    overflow-y: auto;
    background: #ffffff;
    border-radius: 16px;
    padding: 28px 24px 24px;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.28);
    text-align: center;
    font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  }

  .driver-modal-close {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 38px;
    height: 38px;
    border: 1px solid #e2e8f0;
    border-radius: 50%;
    background: #ffffff;
    color: #475569;
    font-size: 1.25rem;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.2s ease, color 0.2s ease;
  }

  .driver-modal-close:hover {
    background: #f1f5f9;
    color: #0f172a;
  }

  .driver-modal-close:focus-visible,
  .driver-modal-wa-btn:focus-visible,
  .driver-modal-secondary-btn:focus-visible {
    outline: 3px solid #0b57d0;
    outline-offset: 2px;
  }

  .driver-modal-badge {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: #fef3c7;
    color: #b45309;
    font-size: 1.6rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
  }

  .driver-modal-title {
    font-size: 1.35rem;
    font-weight: 700;
    color: #1a1a2e;
    margin: 0 0 12px;
  }

  .driver-modal-desc {
    font-size: 0.95rem;
    line-height: 1.6;
    color: #4b5563;
    margin-bottom: 16px;
  }

  .driver-modal-desc p {
    margin: 0 0 10px;
  }

  .driver-modal-desc p:last-child {
    margin-bottom: 0;
  }

  .driver-modal-date-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    margin-bottom: 16px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #334155;
    font-size: 0.85rem;
    font-weight: 600;
  }

  .driver-modal-qr-wrap {
    margin: 0 auto 20px;
    max-width: 240px;
  }

  .driver-modal-qr-img {
    display: block;
    width: 100%;
    height: auto;
    border-radius: 12px;
  }

  .driver-modal-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .driver-modal-wa-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-block-size: 48px;
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    background: #15803d;
    color: #ffffff;
    font-size: 0.98rem;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.2s ease;
  }

  .driver-modal-wa-btn:hover {
    background: #166534;
    color: #ffffff;
    text-decoration: none;
  }

  .driver-modal-secondary-row {
    display: flex;
    gap: 10px;
  }

  .driver-modal-secondary-btn {
    flex: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-block-size: 44px;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.2s ease, border-color 0.2s ease;
  }

  .driver-modal-secondary-btn:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: #0f172a;
    text-decoration: none;
  }
</style>

<!-- Driver Availability Modal (shown when backend returns 502 'Driver not available.') -->
<div
  id="driverAvailabilityModal"
  class="driver-modal-overlay"
  role="dialog"
  aria-modal="true"
  aria-hidden="true"
  aria-labelledby="driverAvailabilityTitle"
  aria-describedby="driverAvailabilityDesc"
>
  <div class="driver-modal-card">
    <button type="button" class="driver-modal-close" data-driver-modal-close aria-label="Close Driver Availability dialog">
      &times;
    </button>

    <div class="driver-modal-badge" aria-hidden="true">
      <i class="bi bi-exclamation-triangle-fill"></i>
    </div>

    <h3 id="driverAvailabilityTitle" class="driver-modal-title">Driver Availability</h3>

    <div id="driverAvailabilityDesc" class="driver-modal-desc">
      <p>Driver bookings are currently unavailable online for your selected date.</p>
      <p>To book a car with a driver, please contact our admin via WhatsApp by clicking the Contact Admin button or scanning the QR code below.</p>
    </div>

    <?php if ($driverModalDateLabel !== ''): ?>
      <div class="driver-modal-date-pill">
        <i class="bi bi-calendar-event" aria-hidden="true"></i>
        <span>Selected date: <?= htmlspecialchars($driverModalDateLabel, ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    <?php endif; ?>

    <div class="driver-modal-qr-wrap">
      <img
        src="<?= base_url('rentcar/whatsapp_qr.png') ?>"
        alt="EAZY RENTAL WhatsApp Business QR Code"
        class="driver-modal-qr-img"
        width="472"
        height="504"
      >
    </div>

    <div class="driver-modal-actions">
      <a
        id="driverModalContactBtn"
        href="<?= htmlspecialchars($driverModalWhatsAppUrl, ENT_QUOTES, 'UTF-8') ?>"
        target="_blank"
        rel="noopener noreferrer"
        class="driver-modal-wa-btn"
      >
        <i class="bi bi-whatsapp" aria-hidden="true"></i>
        <span>Contact Admin</span>
      </a>
      <div class="driver-modal-secondary-row">
        <?php if ($driverModalInlineChangeDate): ?>
          <button type="button" class="driver-modal-secondary-btn" data-driver-modal-change-date>
            Change Date
          </button>
        <?php else: ?>
          <a href="<?= base_url('car_rental?mode=' . $driverModalMode) ?>" class="driver-modal-secondary-btn">
            Change Date
          </a>
        <?php endif; ?>
        <button type="button" class="driver-modal-secondary-btn" data-driver-modal-close>
          Close
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  (function() {
    const driverModal = document.getElementById('driverAvailabilityModal');
    if (!driverModal) return;

    const driverCloseBtns = Array.from(driverModal.querySelectorAll('[data-driver-modal-close]'));
    const driverChangeDateBtn = driverModal.querySelector('[data-driver-modal-change-date]');
    const driverContactBtn = document.getElementById('driverModalContactBtn');

    function openDriverAvailabilityModal() {
      driverModal.classList.add('is-open');
      driverModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (driverContactBtn) {
        driverContactBtn.focus();
      }
    }

    function closeDriverAvailabilityModal() {
      driverModal.classList.remove('is-open');
      driverModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    window.showDriverAvailabilityModal = openDriverAvailabilityModal;

    driverCloseBtns.forEach(function(btn) {
      btn.addEventListener('click', closeDriverAvailabilityModal);
    });

    if (driverChangeDateBtn) {
      driverChangeDateBtn.addEventListener('click', function() {
        closeDriverAvailabilityModal();
        const modeEl = document.getElementById('rental_mode');
        const currentMode = modeEl ? modeEl.value : '1';
        const targetEl = (currentMode === '3')
          ? document.getElementById('airport_date_input')
          : document.getElementById('pickup_date');
        if (targetEl) {
          targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
          targetEl.focus();
        }
      });
    }

    driverModal.addEventListener('click', function(e) {
      if (e.target === driverModal) {
        closeDriverAvailabilityModal();
      }
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && driverModal.classList.contains('is-open')) {
        closeDriverAvailabilityModal();
      }
    });

    const shouldShowDriverModal = <?= $driverModalActive ? 'true' : 'false' ?>;
    if (shouldShowDriverModal) {
      openDriverAvailabilityModal();
      window.addEventListener('load', function() {
        if (driverModal.classList.contains('is-open')) {
          document.body.style.overflow = 'hidden';
        }
      });
    }
  })();
</script>
