<?php
  $totalOffers = $teklif->count();
?>

<?php $__env->startSection('main-content'); ?>
<div class="offer-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card oi-card mb-4">
    
    <div class="oi-header">
      <div>
        <div class="d-flex align-items-center" style="gap: 10px;">
          <h5 class="mb-0 font-weight-bold text-dark">Teklif Listesi</h5>
          <span class="oi-badge-count"><?php echo e($totalOffers); ?> Kayıt</span>
        </div>
        <small class="text-muted">Müşterilerden gelen ürün ve hizmet teklif talepleri</small>
      </div>

      <?php if($totalOffers > 0): ?>
        <div class="oi-search-box">
          <i class="fas fa-search oi-search-icon"></i>
          <input type="text" id="offerSearchInput" class="form-control oi-search-input"
                 placeholder="Ad, e-posta, ürün veya mesaj ara...">
        </div>
      <?php endif; ?>
    </div>

    <div class="card-body pt-2">
      <div class="oi-record">
        <div class="table-responsive">
          <table class="table oi-table mb-0" id="offerTable">
            <thead>
              <tr>
                <th style="width: 60px;">#</th>
                <th style="width: 22%;">Müşteri Bilgileri</th>
                <th style="width: 20%;">Talep Edilen Ürün</th>
                <th>Mesaj</th>
                <th style="width: 130px;">Teklif Tarihi</th>
                <th style="width: 100px;" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $teklif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td class="font-weight-bold text-muted">
                    <?php echo e($loop->iteration); ?>

                  </td>

                  <td>
                    <div class="oi-customer-name"><?php echo e($item->ad_soyad); ?></div>
                    <div class="oi-contact-list">
                      <?php if($item->e_posta): ?>
                        <a href="mailto:<?php echo e($item->e_posta); ?>" class="oi-contact-link" title="E-posta gönder">
                          <i class="far fa-envelope mr-1"></i><?php echo e($item->e_posta); ?>

                        </a>
                      <?php endif; ?>
                      <?php if($item->telefon): ?>
                        <a href="tel:<?php echo e($item->telefon); ?>" class="oi-contact-link" title="Ara">
                          <i class="fas fa-phone-alt mr-1"></i><?php echo e($item->telefon); ?>

                        </a>
                      <?php endif; ?>
                    </div>
                  </td>

                  <td>
                    <?php if($item->urun_adi): ?>
                      <span class="oi-chip">
                        <i class="fas fa-box-open mr-1"></i><?php echo e($item->urun_adi); ?>

                      </span>
                    <?php else: ?>
                      <span class="oi-empty">—</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($item->message): ?>
                      <div class="oi-text oi-clamp" title="<?php echo e($item->message); ?>">
                        <?php echo e($item->message); ?>

                      </div>
                      <?php if(mb_strlen($item->message) > 90): ?>
                        <button type="button"
                                class="oi-read-more viewOfferBtn"
                                data-name="<?php echo e($item->ad_soyad); ?>"
                                data-email="<?php echo e($item->e_posta); ?>"
                                data-phone="<?php echo e($item->telefon); ?>"
                                data-product="<?php echo e($item->urun_adi); ?>"
                                data-date="<?php echo e(optional($item->created_at)->format('d.m.Y H:i')); ?>"
                                data-message="<?php echo e($item->message); ?>">
                          Devamını oku
                        </button>
                      <?php endif; ?>
                    <?php else: ?>
                      <span class="oi-empty">—</span>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($item->created_at): ?>
                      <div class="oi-date">
                        <i class="far fa-calendar-alt mr-1 text-muted"></i><?php echo e($item->created_at->format('d.m.Y')); ?>

                      </div>
                      <small class="text-muted"><?php echo e($item->created_at->format('H:i')); ?></small>
                    <?php else: ?>
                      <span class="oi-empty">—</span>
                    <?php endif; ?>
                  </td>

                  <td class="text-right">
                    <div class="d-inline-flex align-items-center">
                      <button type="button"
                              class="oi-action oi-view mr-1 viewOfferBtn"
                              data-name="<?php echo e($item->ad_soyad); ?>"
                              data-email="<?php echo e($item->e_posta); ?>"
                              data-phone="<?php echo e($item->telefon); ?>"
                              data-product="<?php echo e($item->urun_adi); ?>"
                              data-date="<?php echo e(optional($item->created_at)->format('d.m.Y H:i')); ?>"
                              data-message="<?php echo e($item->message); ?>"
                              data-toggle="tooltip"
                              data-placement="bottom"
                              title="Detayı Görüntüle">
                        <i class="fas fa-eye"></i>
                      </button>

                      <form method="POST" action="<?php echo e(route('teklif-yonetim.destroy', [$item->id])); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button type="submit"
                                class="oi-action oi-delete dltBtn"
                                data-id="<?php echo e($item->id); ?>"
                                data-toggle="tooltip"
                                data-placement="bottom"
                                title="Sil">
                          <i class="fas fa-trash-alt"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="6" class="text-center py-5">
                    <div class="oi-empty-state">
                      <i class="fas fa-inbox fa-2x mb-2 text-muted"></i>
                      <p class="mb-0 font-weight-bold text-dark">Henüz teklif talebi bulunmuyor</p>
                      <small class="text-muted">Yeni teklifler geldiğinde burada listelenecektir.</small>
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


<div class="modal fade" id="offerDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content oi-modal-content">
      <div class="modal-header border-0 pb-0">
        <div>
          <h5 class="modal-title font-weight-bold text-dark" id="modalCustomerName">—</h5>
          <small class="text-muted" id="modalOfferDate">—</small>
        </div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Kapat">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="oi-modal-meta mb-3">
          <div><strong>Ürün:</strong> <span id="modalProductName">—</span></div>
          <div><strong>E-Posta:</strong> <span id="modalCustomerEmail">—</span></div>
          <div><strong>Telefon:</strong> <span id="modalCustomerPhone">—</span></div>
        </div>
        <label class="small font-weight-bold text-uppercase text-muted mb-1">Teklif Mesajı</label>
        <div class="oi-modal-message" id="modalOfferMessage">—</div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-light oi-modal-close" data-dismiss="modal">Kapat</button>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .offer-index .oi-card {
      border: 0;
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
      overflow: hidden;
    }
    .offer-index .oi-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      padding: 20px 24px 16px;
      flex-wrap: wrap;
    }
    .offer-index .oi-badge-count {
      padding: 3px 10px;
      border-radius: 999px;
      background: #eaf0ff;
      color: #4e73df;
      font-size: .75rem;
      font-weight: 700;
    }

    /* Arama Kutusu */
    .offer-index .oi-search-box {
      position: relative;
      min-width: 280px;
      max-width: 340px;
      width: 100%;
    }
    .offer-index .oi-search-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: .85rem;
    }
    .offer-index .oi-search-input {
      padding-left: 36px;
      border-radius: 10px;
      border: 1px solid #e2e6f0;
      background: #f8f9fc;
      font-size: .88rem;
      height: 38px;
      transition: all .15s;
    }
    .offer-index .oi-search-input:focus {
      background: #fff;
      border-color: #4e73df;
      box-shadow: 0 0 0 3px rgba(78, 115, 223, .12);
    }

    /* Tablo Kutusu */
    .offer-index .oi-record {
      border: 1px solid #e8ebf3;
      border-radius: 12px;
      overflow: hidden;
    }
    .offer-index .oi-table {
      border: 0;
    }
    .offer-index .oi-table thead th {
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
    .offer-index .oi-table tbody td {
      border: 0;
      border-bottom: 1px solid #f0f2f8;
      vertical-align: middle;
      padding: 14px 16px;
    }
    .offer-index .oi-table tbody tr:last-child td {
      border-bottom: 0;
    }
    .offer-index .oi-table tbody tr:hover {
      background: #fafbff;
    }

    /* Müşteri ve İletişim */
    .offer-index .oi-customer-name {
      font-weight: 700;
      color: #1f2937;
      font-size: .92rem;
      margin-bottom: 4px;
    }
    .offer-index .oi-contact-list {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }
    .offer-index .oi-contact-link {
      font-size: .8rem;
      color: #6b7280;
      text-decoration: none;
      transition: color .15s;
    }
    .offer-index .oi-contact-link:hover {
      color: #4e73df;
    }

    /* Ürün Rozeti & Metin */
    .offer-index .oi-chip {
      display: inline-block;
      padding: 4px 11px;
      border-radius: 999px;
      background: #eaf0ff;
      color: #3b5bc2;
      font-size: .78rem;
      font-weight: 600;
    }
    .offer-index .oi-text {
      color: #374151;
      font-size: .88rem;
      line-height: 1.45;
      word-break: break-word;
    }
    .offer-index .oi-clamp {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .offer-index .oi-read-more {
      background: none;
      border: 0;
      padding: 0;
      margin-top: 4px;
      font-size: .78rem;
      font-weight: 600;
      color: #4e73df;
      cursor: pointer;
    }
    .offer-index .oi-read-more:hover {
      text-decoration: underline;
    }
    .offer-index .oi-date {
      font-size: .85rem;
      font-weight: 600;
      color: #374151;
      white-space: nowrap;
    }
    .offer-index .oi-empty {
      color: #c0c6d4;
    }

    /* Eylem Butonları */
    .offer-index .oi-action {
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
    .offer-index .oi-action:hover {
      transform: translateY(-1px);
    }
    .offer-index .oi-action:focus {
      outline: none;
    }
    .offer-index .oi-view {
      background: #eaf0ff;
      color: #4e73df;
    }
    .offer-index .oi-view:hover {
      background: #4e73df;
      color: #fff;
    }
    .offer-index .oi-delete {
      background: #fdecea;
      color: #e74a3b;
    }
    .offer-index .oi-delete:hover {
      background: #e74a3b;
      color: #fff;
    }

    /* Modal Stilleri */
    .oi-modal-content {
      border: 0;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(20, 30, 60, .15);
    }
    .oi-modal-meta {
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
    .oi-modal-message {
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
    .oi-modal-close {
      border-radius: 10px;
      font-weight: 600;
      padding: 6px 18px;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Canlı Tablo Arama
      var searchInput = document.getElementById('offerSearchInput');
      if (searchInput) {
        searchInput.addEventListener('keyup', function () {
          var filter = this.value.toLocaleLowerCase('tr-TR').trim();
          var rows = document.querySelectorAll('#offerTable tbody tr');

          rows.forEach(function (row) {
            if (row.querySelector('.oi-empty-state')) return;
            var text = row.textContent.toLocaleLowerCase('tr-TR');
            row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
          });
        });
      }

      // Teklif Detay Modalı
      document.querySelectorAll('.viewOfferBtn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.getElementById('modalCustomerName').textContent = this.dataset.name || '—';
          document.getElementById('modalOfferDate').textContent = this.dataset.date || '—';
          document.getElementById('modalProductName').textContent = this.dataset.product || '—';
          document.getElementById('modalCustomerEmail').textContent = this.dataset.email || '—';
          document.getElementById('modalCustomerPhone').textContent = this.dataset.phone || '—';
          document.getElementById('modalOfferMessage').textContent = this.dataset.message || 'Mesaj girilmemiş.';

          $('#offerDetailModal').modal('show');
        });
      });

      // Silme Onayı
      document.querySelectorAll('.offer-index .dltBtn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          var form = this.closest('form');

          if (typeof swal === 'undefined') {
            if (confirm('Silinen veriler geri getirilemez! Emin misiniz?')) {
              form.submit();
            }
            return;
          }

          swal({
            title: 'Emin misiniz?',
            text: 'Silinen teklif kaydı geri getirilemez!',
            icon: 'warning',
            buttons: ['Vazgeç', 'Evet, sil'],
            dangerMode: true,
          }).then(function (willDelete) {
            if (willDelete) {
              form.submit();
            }
          });
        });
      });
    });
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/teklif/index.blade.php ENDPATH**/ ?>