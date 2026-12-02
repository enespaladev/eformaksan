<?php
  $totalApplications = $ik->count();
?>

<?php $__env->startSection('main-content'); ?>
<div class="career-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card ci-card mb-4">
    
    <div class="ci-header">
      <div>
        <div class="d-flex align-items-center" style="gap: 10px;">
          <h5 class="mb-0 font-weight-bold text-dark">İş Başvuru Listesi</h5>
          <span class="ci-badge-count"><?php echo e($totalApplications); ?> Başvuru</span>
        </div>
        <small class="text-muted">Kariyer formu üzerinden gelen aday başvuruları ve özgeçmişler</small>
      </div>

      <?php if($totalApplications > 0): ?>
        <div class="ci-search-box">
          <i class="fas fa-search ci-search-icon"></i>
          <input type="text" id="careerSearchInput" class="form-control ci-search-input"
                 placeholder="Aday, pozisyon, şehir veya öğrenim ara...">
        </div>
      <?php endif; ?>
    </div>

    <div class="card-body pt-2">
      <div class="ci-record">
        <div class="table-responsive">
          <table class="table ci-table mb-0" id="careerTable">
            <thead>
              <tr>
                <th style="width: 55px;">#</th>
                <th style="width: 22%;">Aday Bilgileri</th>
                <th style="width: 17%;">Başvurulan Pozisyon</th>
                <th style="width: 20%;">Kişisel & Eğitim</th>
                <th>Ön Yazı / Mesaj</th>
                <th style="width: 120px;">Tarih</th>
                <th style="width: 130px;" class="text-right">CV & Detay</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $ik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td class="font-weight-bold text-muted">
                    <?php echo e($loop->iteration); ?>

                  </td>

                  
                  <td>
                    <div class="ci-candidate-name"><?php echo e($item->ad_soyad); ?></div>
                    <div class="ci-contact-list">
                      <?php if($item->e_posta): ?>
                        <a href="mailto:<?php echo e($item->e_posta); ?>" class="ci-contact-link" title="E-posta gönder">
                          <i class="far fa-envelope mr-1"></i><?php echo e($item->e_posta); ?>

                        </a>
                      <?php endif; ?>
                      <?php if($item->telefon): ?>
                        <a href="tel:<?php echo e($item->telefon); ?>" class="ci-contact-link" title="Ara">
                          <i class="fas fa-phone-alt mr-1"></i><?php echo e($item->telefon); ?>

                        </a>
                      <?php endif; ?>
                    </div>
                  </td>

                  
                  <td>
                    <?php if($item->pozisyon): ?>
                      <span class="ci-chip">
                        <i class="fas fa-briefcase mr-1"></i><?php echo e($item->pozisyon); ?>

                      </span>
                    <?php else: ?>
                      <span class="ci-empty">—</span>
                    <?php endif; ?>
                  </td>

                  
                  <td>
                    <div class="ci-meta-list">
                      <?php if($item->ogrenim): ?>
                        <div class="ci-meta-item" title="Öğrenim Durumu">
                          <i class="fas fa-graduation-cap text-muted mr-1"></i><?php echo e($item->ogrenim); ?>

                        </div>
                      <?php endif; ?>
                      <?php if($item->yasadigi_yer): ?>
                        <div class="ci-meta-item" title="Yaşadığı Yer">
                          <i class="fas fa-map-marker-alt text-muted mr-1"></i><?php echo e($item->yasadigi_yer); ?>

                        </div>
                      <?php endif; ?>
                      <div class="ci-sub-badges mt-1">
                        <?php if($item->dogum_tarihi): ?>
                          <span class="ci-mini-badge" title="Doğum Tarihi">
                            <i class="fas fa-birthday-cake mr-1"></i><?php echo e($item->dogum_tarihi); ?>

                          </span>
                        <?php endif; ?>
                        <?php if($item->askerlik): ?>
                          <span class="ci-mini-badge" title="Askerlik Durumu">
                            <i class="fas fa-shield-alt mr-1"></i><?php echo e($item->askerlik); ?>

                          </span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>

                  
                  <td>
                    <?php if($item->message): ?>
                      <div class="ci-text ci-clamp" title="<?php echo e($item->message); ?>">
                        <?php echo e($item->message); ?>

                      </div>
                      <?php if(mb_strlen($item->message) > 85): ?>
                        <button type="button"
                                class="ci-read-more viewCareerBtn"
                                data-name="<?php echo e($item->ad_soyad); ?>"
                                data-email="<?php echo e($item->e_posta); ?>"
                                data-phone="<?php echo e($item->telefon); ?>"
                                data-position="<?php echo e($item->pozisyon); ?>"
                                data-education="<?php echo e($item->ogrenim); ?>"
                                data-military="<?php echo e($item->askerlik); ?>"
                                data-birth="<?php echo e($item->dogum_tarihi); ?>"
                                data-city="<?php echo e($item->yasadigi_yer); ?>"
                                data-date="<?php echo e(optional($item->created_at)->format('d.m.Y H:i')); ?>"
                                data-cv="<?php echo e($item->photo ? asset($item->photo) : ''); ?>"
                                data-message="<?php echo e($item->message); ?>">
                          Devamını oku
                        </button>
                      <?php endif; ?>
                    <?php else: ?>
                      <span class="ci-empty">—</span>
                    <?php endif; ?>
                  </td>

                  
                  <td>
                    <?php if($item->created_at): ?>
                      <div class="ci-date">
                        <i class="far fa-calendar-alt mr-1 text-muted"></i><?php echo e($item->created_at->format('d.m.Y')); ?>

                      </div>
                      <small class="text-muted"><?php echo e($item->created_at->format('H:i')); ?></small>
                    <?php else: ?>
                      <span class="ci-empty">—</span>
                    <?php endif; ?>
                  </td>

                  
                  <td class="text-right">
                    <div class="d-inline-flex align-items-center">
                      <?php if($item->photo): ?>
                        <a href="<?php echo e(asset($item->photo)); ?>"
                           target="_blank"
                           rel="noopener"
                           class="ci-cv-btn mr-1"
                           data-toggle="tooltip"
                           data-placement="bottom"
                           title="CV Dosyasını Aç">
                          <i class="fas fa-file-alt mr-1"></i>CV
                        </a>
                      <?php endif; ?>

                      <button type="button"
                              class="ci-action ci-view viewCareerBtn"
                              data-name="<?php echo e($item->ad_soyad); ?>"
                              data-email="<?php echo e($item->e_posta); ?>"
                              data-phone="<?php echo e($item->telefon); ?>"
                              data-position="<?php echo e($item->pozisyon); ?>"
                              data-education="<?php echo e($item->ogrenim); ?>"
                              data-military="<?php echo e($item->askerlik); ?>"
                              data-birth="<?php echo e($item->dogum_tarihi); ?>"
                              data-city="<?php echo e($item->yasadigi_yer); ?>"
                              data-date="<?php echo e(optional($item->created_at)->format('d.m.Y H:i')); ?>"
                              data-cv="<?php echo e($item->photo ? asset($item->photo) : ''); ?>"
                              data-message="<?php echo e($item->message); ?>"
                              data-toggle="tooltip"
                              data-placement="bottom"
                              title="Başvuru Detayı">
                        <i class="fas fa-eye"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="7" class="text-center py-5">
                    <div class="ci-empty-state">
                      <i class="fas fa-user-tie fa-2x mb-2 text-muted"></i>
                      <p class="mb-0 font-weight-bold text-dark">Henüz iş başvurusu bulunmuyor</p>
                      <small class="text-muted">Kariyer sayfasından yapılan başvurular burada listelenecektir.</small>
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


<div class="modal fade" id="careerDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content ci-modal-content">
      <div class="modal-header border-0 pb-0">
        <div>
          <div class="d-flex align-items-center" style="gap: 8px;">
            <h5 class="modal-title font-weight-bold text-dark" id="modalCandidateName">—</h5>
            <span class="ci-chip" id="modalPosition">—</span>
          </div>
          <small class="text-muted" id="modalApplyDate">—</small>
        </div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Kapat">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="row ci-modal-grid mb-3">
          <div class="col-md-6 mb-2">
            <div class="ci-modal-box">
              <span class="ci-modal-label">İletişim Bilgileri</span>
              <div><i class="far fa-envelope mr-1 text-muted"></i> <span id="modalEmail">—</span></div>
              <div><i class="fas fa-phone-alt mr-1 text-muted"></i> <span id="modalPhone">—</span></div>
              <div><i class="fas fa-map-marker-alt mr-1 text-muted"></i> <span id="modalCity">—</span></div>
            </div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="ci-modal-box">
              <span class="ci-modal-label">Aday Profili</span>
              <div><strong>Öğrenim:</strong> <span id="modalEducation">—</span></div>
              <div><strong>Doğum Tarihi:</strong> <span id="modalBirth">—</span></div>
              <div><strong>Askerlik:</strong> <span id="modalMilitary">—</span></div>
            </div>
          </div>
        </div>

        <label class="small font-weight-bold text-uppercase text-muted mb-1">Aday Mesajı / Ön Yazı</label>
        <div class="ci-modal-message" id="modalMessage">—</div>
      </div>

      <div class="modal-footer border-0 pt-0 d-flex justify-content-between">
        <a href="#" id="modalCvDownloadBtn" target="_blank" rel="noopener" class="btn btn-primary ci-modal-cv-btn">
          <i class="fas fa-file-download mr-1"></i> CV Dosyasını Görüntüle / İndir
        </a>
        <button type="button" class="btn btn-light ci-modal-close" data-dismiss="modal">Kapat</button>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .career-index .ci-card {
      border: 0;
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
      overflow: hidden;
    }
    .career-index .ci-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      padding: 20px 24px 16px;
      flex-wrap: wrap;
    }
    .career-index .ci-badge-count {
      padding: 3px 10px;
      border-radius: 999px;
      background: #eaf0ff;
      color: #4e73df;
      font-size: .75rem;
      font-weight: 700;
    }

    /* Arama Kutusu */
    .career-index .ci-search-box {
      position: relative;
      min-width: 280px;
      max-width: 350px;
      width: 100%;
    }
    .career-index .ci-search-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: .85rem;
    }
    .career-index .ci-search-input {
      padding-left: 36px;
      border-radius: 10px;
      border: 1px solid #e2e6f0;
      background: #f8f9fc;
      font-size: .88rem;
      height: 38px;
      transition: all .15s;
    }
    .career-index .ci-search-input:focus {
      background: #fff;
      border-color: #4e73df;
      box-shadow: 0 0 0 3px rgba(78, 115, 223, .12);
    }

    /* Tablo Kutusu */
    .career-index .ci-record {
      border: 1px solid #e8ebf3;
      border-radius: 12px;
      overflow: hidden;
    }
    .career-index .ci-table {
      border: 0;
    }
    .career-index .ci-table thead th {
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
    .career-index .ci-table tbody td {
      border: 0;
      border-bottom: 1px solid #f0f2f8;
      vertical-align: middle;
      padding: 14px 16px;
    }
    .career-index .ci-table tbody tr:last-child td {
      border-bottom: 0;
    }
    .career-index .ci-table tbody tr:hover {
      background: #fafbff;
    }

    /* Aday ve İletişim */
    .career-index .ci-candidate-name {
      font-weight: 700;
      color: #1f2937;
      font-size: .92rem;
      margin-bottom: 4px;
    }
    .career-index .ci-contact-list {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }
    .career-index .ci-contact-link {
      font-size: .8rem;
      color: #6b7280;
      text-decoration: none;
      transition: color .15s;
    }
    .career-index .ci-contact-link:hover {
      color: #4e73df;
    }

    /* Pozisyon ve Aday Profil Bilgileri */
    .career-index .ci-chip {
      display: inline-block;
      padding: 4px 11px;
      border-radius: 999px;
      background: #eaf0ff;
      color: #3b5bc2;
      font-size: .78rem;
      font-weight: 600;
    }
    .career-index .ci-meta-list {
      display: flex;
      flex-direction: column;
      gap: 3px;
    }
    .career-index .ci-meta-item {
      font-size: .82rem;
      color: #374151;
      font-weight: 500;
    }
    .career-index .ci-sub-badges {
      display: flex;
      flex-wrap: wrap;
      gap: 4px;
    }
    .career-index .ci-mini-badge {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 6px;
      background: #f3f4f8;
      color: #4b5563;
      font-size: .72rem;
      font-weight: 600;
    }

    /* Mesaj ve Tarih */
    .career-index .ci-text {
      color: #374151;
      font-size: .86rem;
      line-height: 1.45;
      word-break: break-word;
    }
    .career-index .ci-clamp {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .career-index .ci-read-more {
      background: none;
      border: 0;
      padding: 0;
      margin-top: 4px;
      font-size: .78rem;
      font-weight: 600;
      color: #4e73df;
      cursor: pointer;
    }
    .career-index .ci-read-more:hover {
      text-decoration: underline;
    }
    .career-index .ci-date {
      font-size: .85rem;
      font-weight: 600;
      color: #374151;
      white-space: nowrap;
    }
    .career-index .ci-empty {
      color: #c0c6d4;
    }

    /* CV & Eylem Butonları */
    .career-index .ci-cv-btn {
      height: 34px;
      padding: 0 12px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 10px;
      background: #e6f7ee;
      color: #17a05d;
      font-size: .78rem;
      font-weight: 700;
      text-decoration: none;
      transition: transform .15s, background .15s, color .15s;
    }
    .career-index .ci-cv-btn:hover {
      background: #17a05d;
      color: #fff;
      transform: translateY(-1px);
      text-decoration: none;
    }
    .career-index .ci-action {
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
    .career-index .ci-action:hover {
      transform: translateY(-1px);
    }
    .career-index .ci-action:focus {
      outline: none;
    }
    .career-index .ci-view {
      background: #eaf0ff;
      color: #4e73df;
    }
    .career-index .ci-view:hover {
      background: #4e73df;
      color: #fff;
    }

    /* Modal Stilleri */
    .ci-modal-content {
      border: 0;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(20, 30, 60, .15);
    }
    .ci-modal-box {
      background: #f7f8fc;
      border: 1px solid #e8ebf3;
      border-radius: 10px;
      padding: 12px 14px;
      font-size: .86rem;
      color: #374151;
      height: 100%;
      display: flex;
      flex-direction: column;
      gap: 5px;
    }
    .ci-modal-label {
      font-size: .72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .04em;
      color: #6b7280;
      margin-bottom: 2px;
    }
    .ci-modal-message {
      background: #fff;
      border: 1px solid #e8ebf3;
      border-radius: 10px;
      padding: 12px 14px;
      font-size: .9rem;
      color: #1f2937;
      line-height: 1.55;
      white-space: pre-line;
      max-height: 240px;
      overflow-y: auto;
    }
    .ci-modal-cv-btn,
    .ci-modal-close {
      border-radius: 10px;
      font-weight: 600;
      padding: 7px 16px;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Canlı Tablo Arama
      var searchInput = document.getElementById('careerSearchInput');
      if (searchInput) {
        searchInput.addEventListener('keyup', function () {
          var filter = this.value.toLocaleLowerCase('tr-TR').trim();
          var rows = document.querySelectorAll('#careerTable tbody tr');

          rows.forEach(function (row) {
            if (row.querySelector('.ci-empty-state')) return;
            var text = row.textContent.toLocaleLowerCase('tr-TR');
            row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
          });
        });
      }

      // Başvuru Detay Modalı
      document.querySelectorAll('.viewCareerBtn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.getElementById('modalCandidateName').textContent = this.dataset.name || '—';
          document.getElementById('modalPosition').textContent = this.dataset.position || 'Belirtilmemiş';
          document.getElementById('modalApplyDate').textContent = this.dataset.date ? ('Başvuru Tarihi: ' + this.dataset.date) : '—';
          document.getElementById('modalEmail').textContent = this.dataset.email || '—';
          document.getElementById('modalPhone').textContent = this.dataset.phone || '—';
          document.getElementById('modalCity').textContent = this.dataset.city || '—';
          document.getElementById('modalEducation').textContent = this.dataset.education || '—';
          document.getElementById('modalBirth').textContent = this.dataset.birth || '—';
          document.getElementById('modalMilitary').textContent = this.dataset.military || '—';
          document.getElementById('modalMessage').textContent = this.dataset.message || 'Aday mesaj bırakmamış.';

          var cvBtn = document.getElementById('modalCvDownloadBtn');
          if (this.dataset.cv) {
            cvBtn.href = this.dataset.cv;
            cvBtn.style.display = 'inline-flex';
          } else {
            cvBtn.style.display = 'none';
          }

          $('#careerDetailModal').modal('show');
        });
      });
    });
  </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/ik/index.blade.php ENDPATH**/ ?>