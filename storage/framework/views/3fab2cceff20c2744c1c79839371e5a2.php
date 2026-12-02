<?php
  $totalDealers = $bayilik->count();
?>

<?php $__env->startSection('main-content'); ?>
<div class="dealer-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card di-card mb-4">
    
    <div class="di-header">
      <div>
        <div class="d-flex align-items-center" style="gap: 10px;">
          <h5 class="mb-0 font-weight-bold text-dark">Bayilik Başvuru Listesi</h5>
          <span class="di-badge-count"><?php echo e($totalDealers); ?> Başvuru</span>
        </div>
        <small class="text-muted">Bayilik ve iş ortaklığı formu üzerinden gelen başvurular</small>
      </div>

      <?php if($totalDealers > 0): ?>
        <div class="di-search-box">
          <i class="fas fa-search di-search-icon"></i>
          <input type="text" id="dealerSearchInput" class="form-control di-search-input"
                 placeholder="Ad, e-posta, telefon veya mesaj ara...">
        </div>
      <?php endif; ?>
    </div>

    <div class="card-body pt-2">
      <div class="di-record">
        <div class="table-responsive">
          <table class="table di-table mb-0" id="dealerTable">
            <thead>
              <tr>
                <th style="width: 60px;">#</th>
                <th style="width: 28%;">Başvuru Sahibi</th>
                <th>Başvuru Mesajı</th>
                <th style="width: 140px;">Başvuru Tarihi</th>
                <th style="width: 80px;" class="text-right">Detay</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $bayilik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td class="font-weight-bold text-muted">
                    <?php echo e($loop->iteration); ?>

                  </td>

                  
                  <td>
                    <div class="di-applicant-name"><?php echo e($item->ad_soyad); ?></div>
                    <div class="di-contact-list">
                      <?php if($item->e_posta): ?>
                        <a href="mailto:<?php echo e($item->e_posta); ?>" class="di-contact-link" title="E-posta gönder">
                          <i class="far fa-envelope mr-1"></i><?php echo e($item->e_posta); ?>

                        </a>
                      <?php endif; ?>
                      <?php if($item->telefon): ?>
                        <a href="tel:<?php echo e($item->telefon); ?>" class="di-contact-link" title="Ara">
                          <i class="fas fa-phone-alt mr-1"></i><?php echo e($item->telefon); ?>

                        </a>
                      <?php endif; ?>
                    </div>
                  </td>

                  
                  <td>
                    <?php if($item->message): ?>
                      <div class="di-text di-clamp" title="<?php echo e($item->message); ?>">
                        <?php echo e($item->message); ?>

                      </div>
                      <?php if(mb_strlen($item->message) > 110): ?>
                        <button type="button"
                                class="di-read-more viewDealerBtn"
                                data-name="<?php echo e($item->ad_soyad); ?>"
                                data-email="<?php echo e($item->e_posta); ?>"
                                data-phone="<?php echo e($item->telefon); ?>"
                                data-date="<?php echo e(optional($item->created_at)->format('d.m.Y H:i')); ?>"
                                data-message="<?php echo e($item->message); ?>">
                          Devamını oku
                        </button>
                      <?php endif; ?>
                    <?php else: ?>
                      <span class="di-empty">—</span>
                    <?php endif; ?>
                  </td>

                  
                  <td>
                    <?php if($item->created_at): ?>
                      <div class="di-date">
                        <i class="far fa-calendar-alt mr-1 text-muted"></i><?php echo e($item->created_at->format('d.m.Y')); ?>

                      </div>
                      <small class="text-muted"><?php echo e($item->created_at->format('H:i')); ?></small>
                    <?php else: ?>
                      <span class="di-empty">—</span>
                    <?php endif; ?>
                  </td>

                  
                  <td class="text-right">
                    <button type="button"
                            class="di-action di-view viewDealerBtn"
                            data-name="<?php echo e($item->ad_soyad); ?>"
                            data-email="<?php echo e($item->e_posta); ?>"
                            data-phone="<?php echo e($item->telefon); ?>"
                            data-date="<?php echo e(optional($item->created_at)->format('d.m.Y H:i')); ?>"
                            data-message="<?php echo e($item->message); ?>"
                            data-toggle="tooltip"
                            data-placement="bottom"
                            title="Başvuru Detayı">
                      <i class="fas fa-eye"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="5" class="text-center py-5">
                    <div class="di-empty-state">
                      <i class="fas fa-handshake fa-2x mb-2 text-muted"></i>
                      <p class="mb-0 font-weight-bold text-dark">Henüz bayilik başvurusu bulunmuyor</p>
                      <small class="text-muted">Yeni bayilik talepleri geldiğinde burada listelenecektir.</small>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="dealerDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content di-modal-content">
      <div class="modal-header border-0 pb-0">
        <div>
          <h5 class="modal-title font-weight-bold text-dark" id="modalApplicantName">—</h5>
          <small class="text-muted" id="modalApplyDate">—</small>
        </div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Kapat">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="di-modal-meta mb-3">
          <div><strong>E-Posta:</strong> <span id="modalApplicantEmail">—</span></div>
          <div><strong>Telefon:</strong> <span id="modalApplicantPhone">—</span></div>
        </div>
        <label class="small font-weight-bold text-uppercase text-muted mb-1">Başvuru Mesajı</label>
        <div class="di-modal-message" id="modalApplicantMessage">—</div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-light di-modal-close" data-dismiss="modal">Kapat</button>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .dealer-index .di-card {
      border: 0;
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
      overflow: hidden;
    }
    .dealer-index .di-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      padding: 20px 24px 16px;
      flex-wrap: wrap;
    }
    .dealer-index .di-badge-count {
      padding: 3px 10px;
      border-radius: 999px;
      background: #eaf0ff;
      color: #4e73df;
      font-size: .75rem;
      font-weight: 700;
    }

    /* Arama Kutusu */
    .dealer-index .di-search-box {
      position: relative;
      min-width: 280px;
      max-width: 340px;
      width: 100%;
    }
    .dealer-index .di-search-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: .85rem;
    }
    .dealer-index .di-search-input {
      padding-left: 36px;
      border-radius: 10px;
      border: 1px solid #e2e6f0;
      background: #f8f9fc;
      font-size: .88rem;
      height: 38px;
      transition: all .15s;
    }
    .dealer-index .di-search-input:focus {
      background: #fff;
      border-color: #4e73df;
      box-shadow: 0 0 0 3px rgba(78, 115, 223, .12);
    }

    /* Tablo Kutusu */
    .dealer-index .di-record {
      border: 1px solid #e8ebf3;
      border-radius: 12px;
      overflow: hidden;
    }
    .dealer-index .di-table {
      border: 0;
    }
    .dealer-index .di-table thead th {
      border: 0;
      border-bottom: 1px solid #e8ebf3;
      color: #6b7280;
      font-size: .72rem;
      text-transform: uppercase;
      letter-spacing: .04em;
      padding: 12px 16px;
      background: #f7f8fc;
      white-space: nowrap;
    }
    .dealer-index .di-table tbody td {
      border: 0;
      border-bottom: 1px solid #f0f2f8;
      vertical-align: middle;
      padding: 14px 16px;
    }
    .dealer-index .di-table tbody tr:last-child td {
      border-bottom: 0;
    }
    .dealer-index .di-table tbody tr:hover {
      background: #fafbff;
    }

    /* Başvuru Sahibi ve İletişim */
    .dealer-index .di-applicant-name {
      font-weight: 700;
      color: #1f2937;
      font-size: .92rem;
      margin-bottom: 4px;
    }
    .dealer-index .di-contact-list {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }
    .dealer-index .di-contact-link {
      font-size: .8rem;
      color: #6b7280;
      text-decoration: none;
      transition: color .15s;
    }
    .dealer-index .di-contact-link:hover {
      color: #4e73df;
    }

    /* Metin ve Tarih */
    .dealer-index .di-text {
      color: #374151;
      font-size: .88rem;
      line-height: 1.45;
      word-break: break-word;
    }
    .dealer-index .di-clamp {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .dealer-index .di-read-more {
      background: none;
      border: 0;
      padding: 0;
      margin-top: 4px;
      font-size: .78rem;
      font-weight: 600;
      color: #4e73df;
      cursor: pointer;
    }
    .dealer-index .di-read-more:hover {
      text-decoration: underline;
    }
    .dealer-index .di-date {
      font-size: .85rem;
      font-weight: 600;
      color: #374151;
      white-space: nowrap;
    }
    .dealer-index .di-empty {
      color: #c0c6d4;
    }

    /* Eylem Butonu */
    .dealer-index .di-action {
      width: 34px;
      height: 34px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border: 0;
      border-radius: 10px;
      cursor: pointer;
      transition: transform .15s, background .15s, color .15s;
    }
    .dealer-index .di-action:hover {
      transform: translateY(-1px);
    }
    .dealer-index .di-action:focus {
      outline: none;
    }
    .dealer-index .di-view {
      background: #eaf0ff;
      color: #4e73df;
    }
    .dealer-index .di-view:hover {
      background: #4e73df;
      color: #fff;
    }

    /* Modal Stilleri */
    .di-modal-content {
      border: 0;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(20, 30, 60, .15);
    }
    .di-modal-meta {
      background: #f7f8fc;
      border: 1px solid #e8ebf3;
      border-radius: 10px;
      padding: 12px 14px;
      font-size: .86rem;
      color: #374151;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .di-modal-message {
      background: #fff;
      border: 1px solid #e8ebf3;
      border-radius: 10px;
      padding: 12px 14px;
      font-size: .9rem;
      color: #1f2937;
      line-height: 1.55;
      white-space: pre-line;
      max-height: 260px;
      overflow-y: auto;
    }
    .di-modal-close {
      border-radius: 10px;
      font-weight: 600;
      padding: 6px 18px;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Canlı Tablo Arama
      var searchInput = document.getElementById('dealerSearchInput');
      if (searchInput) {
        searchInput.addEventListener('keyup', function () {
          var filter = this.value.toLocaleLowerCase('tr-TR').trim();
          var rows = document.querySelectorAll('#dealerTable tbody tr');

          rows.forEach(function (row) {
            if (row.querySelector('.di-empty-state')) return;
            var text = row.textContent.toLocaleLowerCase('tr-TR');
            row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
          });
        });
      }

      // Başvuru Detay Modalı
      document.querySelectorAll('.viewDealerBtn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.getElementById('modalApplicantName').textContent = this.dataset.name || '—';
          document.getElementById('modalApplyDate').textContent = this.dataset.date ? ('Başvuru Tarihi: ' + this.dataset.date) : '—';
          document.getElementById('modalApplicantEmail').textContent = this.dataset.email || '—';
          document.getElementById('modalApplicantPhone').textContent = this.dataset.phone || '—';
          document.getElementById('modalApplicantMessage').textContent = this.dataset.message || 'Mesaj girilmemiş.';

          $('#dealerDetailModal').modal('show');
        });
      });
    });
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/bayilik/index.blade.php ENDPATH**/ ?>