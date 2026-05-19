<?php
use Framework\Session;

$successAlert = Session::get('success_alert');
$errorAlert = Session::get('error_alert');
$successFlash = Session::getFlashMessage('success');
$errorFlash = Session::getFlashMessage('error');
?>

<?php if (!empty($successAlert) || !empty($errorAlert)) : ?>
  <?php if (!empty($successAlert)) {
    $alert = $successAlert;
    $alertTitle = 'Success';
    $alertClass = 'btn-primary';
  } else {
    $alert = $errorAlert;
    $alertTitle = 'Error';
    $alertClass = 'btn-secondary';
  } ?>
  <style>
    .js-modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:9999}
    .js-modal{background:#fff;color:#111;max-width:640px;width:90%;border-radius:8px;padding:20px;box-shadow:0 10px 30px rgba(0,0,0,.3);font-family:inherit}
    .js-modal h3{margin:0 0 8px;font-size:1.25rem}
    .js-modal p{margin:0 0 12px;white-space:pre-wrap}
    .js-modal .actions{display:flex;gap:8px;justify-content:flex-end}
    .js-modal .btn{padding:8px 12px;border-radius:6px;border:0;cursor:pointer}
    .js-modal .btn-primary{background:#dc2626;color:#fff}
    .js-modal .btn-secondary{background:#dc2626;color:#fff}
  </style>

  <div id="js-success-modal" class="js-modal-overlay" role="dialog" aria-modal="true">
    <div class="js-modal" role="document">
      <h3><?= htmlspecialchars($alertTitle, ENT_QUOTES, 'UTF-8') ?></h3>
      <p id="js-success-modal-message"><?= htmlspecialchars($alert, ENT_QUOTES, 'UTF-8') ?></p>
      <div class="actions">
        <button id="js-success-modal-close" class="btn <?= $alertClass ?>">OK</button>
      </div>
    </div>
  </div>

  <script>
    (function(){
      var overlay = document.getElementById('js-success-modal');
      var closeBtn = document.getElementById('js-success-modal-close');
      if(!overlay) return;
      function close(){
        overlay.parentNode.removeChild(overlay);
      }
      closeBtn.addEventListener('click', close);
      overlay.addEventListener('click', function(e){ if(e.target === overlay) close(); });
      document.addEventListener('keydown', function(e){ if(e.key === 'Escape') close(); });
    })();
  </script>
  <?php unset($_SESSION['success_alert']); ?>
  <?php unset($_SESSION['error_alert']); ?>
<?php endif; ?>

<?php if (!empty($successFlash)) : ?>
  <section class="container mx-auto p-4">
    <div style="display:flex;justify-content:center;">
      <div style="max-width:1100px;width:100%;background:rgba(255,255,255,0.02);border:1px solid rgba(34,197,94,0.18);color:#bbf7d0;padding:10px 18px;border-radius:9999px;box-sizing:border-box;">
        <?= htmlspecialchars($successFlash, ENT_QUOTES, 'UTF-8') ?>
      </div>
    </div>
  </section>
<?php endif; ?>

<?php if (!empty($errorFlash)) : ?>
  <section class="container mx-auto p-4">
    <div style="display:flex;justify-content:center;">
      <div style="max-width:1100px;width:100%;background:rgba(255,255,255,0.02);border:1px solid rgba(220,38,38,0.18);color:#fecaca;padding:10px 18px;border-radius:9999px;box-sizing:border-box;">
        <?= htmlspecialchars($errorFlash, ENT_QUOTES, 'UTF-8') ?>
      </div>
    </div>
  </section>
<?php endif; ?>