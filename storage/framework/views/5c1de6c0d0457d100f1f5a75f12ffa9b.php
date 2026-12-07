<?php
  $messages     = collect(Helper::messageList());
  $messageCount = $messages->count();
?>

<div id="messages">
  <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
     data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Mesaj Merkezi">
    <i class="fas fa-envelope fa-fw"></i>
    
    <span data-count="<?php echo e($messageCount); ?>"
          class="badge badge-danger badge-counter count <?php echo e($messageCount == 0 ? 'd-none' : ''); ?>">
      <?php echo e($messageCount > 5 ? '5+' : $messageCount); ?>

    </span>
  </a>

  
  <div class="dropdown-list dropdown-menu dropdown-menu-right modern-msg-dropdown animated--grow-in"
       aria-labelledby="messagesDropdown">

    <div class="mmd-header">
      <div class="d-flex align-items-center" style="gap: 8px;">
        <span class="mmd-title">Mesaj Merkezi</span>
        <span class="mmd-badge count-pill"><?php echo e($messageCount); ?></span>
      </div>
      <span class="mmd-subtitle">Son Gelenler</span>
    </div>

    <div id="message-items" class="mmd-list">
      <?php $__empty_1 = true; $__currentLoopData = $messages->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
          $avatar = $message->photo ?: asset('backend/img/avatar.png');
        ?>
        <a class="dropdown-item mmd-item message-item" href="<?php echo e(route('message.show', $message->id)); ?>">
          <div class="mmd-avatar-wrap">
            <img class="mmd-avatar" src="<?php echo e($avatar); ?>" alt="<?php echo e($message->ad_soyad); ?>">
            <span class="mmd-unread-dot"></span>
          </div>

          <div class="mmd-content">
            <div class="d-flex justify-content-between align-items-center" style="gap: 6px;">
              <span class="mmd-sender text-truncate"><?php echo e($message->ad_soyad); ?></span>
              <span class="mmd-time"><?php echo e(optional($message->created_at)->diffForHumans()); ?></span>
            </div>
            <div class="mmd-meta text-truncate">
              <i class="fas fa-phone-alt mr-1"></i><?php echo e($message->telefon ?: 'Telefon belirtilmemiş'); ?>

            </div>
          </div>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div id="no-message-placeholder" class="mmd-empty">
          <div class="mmd-empty-icon">
            <i class="far fa-envelope-open"></i>
          </div>
          <div class="font-weight-bold text-dark small">Okunmamış mesaj yok</div>
          <small class="text-muted">Yeni iletişim formları burada görünür</small>
        </div>
      <?php endif; ?>
    </div>

    <a class="mmd-footer" href="<?php echo e(route('message.index')); ?>">
      <span>Tüm Mesajları Gör</span>
      <i class="fas fa-arrow-right ml-1"></i>
    </a>
  </div>
</div>

<style>
  .modern-msg-dropdown {
    width: 340px !important;
    border: 1px solid #e8ebf3 !important;
    border-radius: 14px !important;
    padding: 0 !important;
    margin-top: 8px !important;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(20, 30, 60, .14) !important;
  }

  /* Başlık */
  .modern-msg-dropdown .mmd-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 13px 16px;
    background: #f7f8fc;
    border-bottom: 1px solid #e8ebf3;
  }
  .modern-msg-dropdown .mmd-title {
    font-size: .85rem;
    font-weight: 700;
    color: #1f2937;
    text-transform: none;
    letter-spacing: 0;
  }
  .modern-msg-dropdown .mmd-badge {
    padding: 1px 8px;
    border-radius: 999px;
    background: #eaf0ff;
    color: #4e73df;
    font-size: .72rem;
    font-weight: 700;
  }
  .modern-msg-dropdown .mmd-subtitle {
    font-size: .72rem;
    font-weight: 600;
    color: #9ca3af;
  }

  /* Mesaj Öğeleri */
  .modern-msg-dropdown .mmd-list {
    max-height: 310px;
    overflow-y: auto;
  }
  .modern-msg-dropdown .mmd-item {
    display: flex !important;
    align-items: center;
    gap: 12px;
    padding: 11px 16px !important;
    border-bottom: 1px solid #f1f3f9 !important;
    white-space: normal !important;
    transition: background .15s ease;
  }
  .modern-msg-dropdown .mmd-item:last-child {
    border-bottom: 0 !important;
  }
  .modern-msg-dropdown .mmd-item:hover {
    background: #f6f8fe !important;
  }
  .modern-msg-dropdown .mmd-avatar-wrap {
    position: relative;
    flex-shrink: 0;
  }
  .modern-msg-dropdown .mmd-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e8ebf3;
    background: #fff;
  }
  .modern-msg-dropdown .mmd-unread-dot {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #4e73df;
    border: 2px solid #fff;
  }
  .modern-msg-dropdown .mmd-content {
    flex: 1;
    min-width: 0;
  }
  .modern-msg-dropdown .mmd-sender {
    font-size: .84rem;
    font-weight: 700;
    color: #1f2937;
  }
  .modern-msg-dropdown .mmd-time {
    font-size: .7rem;
    color: #9ca3af;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .modern-msg-dropdown .mmd-meta {
    font-size: .76rem;
    color: #6b7280;
    margin-top: 2px;
  }
  .modern-msg-dropdown .mmd-meta i {
    font-size: .68rem;
    color: #9ca3af;
  }

  /* Boş Durum */
  .modern-msg-dropdown .mmd-empty {
    padding: 28px 16px;
    text-align: center;
  }
  .modern-msg-dropdown .mmd-empty-icon {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #f3f5fa;
    color: #9ca3af;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    margin-bottom: 8px;
  }

  /* Alt Bağlantı */
  .modern-msg-dropdown .mmd-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 11px 16px;
    background: #fafbfe;
    border-top: 1px solid #e8ebf3;
    font-size: .8rem;
    font-weight: 700;
    color: #4e73df;
    text-decoration: none;
    transition: background .15s, color .15s;
  }
  .modern-msg-dropdown .mmd-footer:hover {
    background: #eaf0ff;
    color: #3656b8;
    text-decoration: none;
  }
</style>

<?php $__env->startPush('scripts'); ?>
<script type="text/javascript">
  $(document).ready(function () {
    if (typeof Echo === 'undefined') return;

    Echo.channel('message')
      .listen('MessageSent', (e) => {
        const $container   = $('#message-items');
        const $counterArea = $('#messages .count');
        const $headerPill  = $('#messages .count-pill');

        const currentCount = parseInt($counterArea.attr('data-count'), 10) || 0;
        const nextCount    = currentCount + 1;

        $('#no-message-placeholder').remove();

        $counterArea.attr('data-count', nextCount).removeClass('d-none');
        $counterArea.text(nextCount <= 5 ? nextCount : '5+');
        $headerPill.text(nextCount);

        const avatarSrc = e.message.photo || "<?php echo e(asset('backend/img/avatar.png')); ?>";
        const phoneText = e.message.telefon || 'Telefon belirtilmemiş';

        const html = `
          <a class="dropdown-item mmd-item message-item" href="${e.message.url}">
            <div class="mmd-avatar-wrap">
              <img class="mmd-avatar" src="${avatarSrc}" alt="${e.message.ad_soyad}">
              <span class="mmd-unread-dot"></span>
            </div>
            <div class="mmd-content">
              <div class="d-flex justify-content-between align-items-center" style="gap: 6px;">
                <span class="mmd-sender text-truncate">${e.message.ad_soyad}</span>
                <span class="mmd-time">${e.message.date}</span>
              </div>
              <div class="mmd-meta text-truncate">
                <i class="fas fa-phone-alt mr-1"></i>${phoneText}
              </div>
            </div>
          </a>
        `;

        $container.prepend(html);

        if ($container.find('.message-item').length > 5) {
          $container.find('.message-item').last().remove();
        }
      });
  });
</script>
<?php $__env->stopPush(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/message/message.blade.php ENDPATH**/ ?>