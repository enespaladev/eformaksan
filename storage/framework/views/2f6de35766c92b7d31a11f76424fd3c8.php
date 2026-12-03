<?php
  $totalProducts  = $products->count();
  $activeProducts = $products->where('status', 'active')->count();
?>

<?php $__env->startSection('main-content'); ?>
<div class="product-index">

  <?php echo $__env->make('backend.layouts.notification', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <div class="card pi-card mb-4">
    
    <div class="pi-header">
      <div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
          <h5 class="mb-0 font-weight-bold text-dark">Ürün Listesi</h5>
          <span class="pi-badge-count"><?php echo e(method_exists($products, 'total') ? $products->total() : $totalProducts); ?> Ürün</span>
        </div>
        <small class="text-muted">Katalogda yer alan tüm makineler ve çok dilli içerikleri</small>
      </div>

      <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
        <?php if($totalProducts > 0): ?>
          <div class="pi-search-box">
            <i class="fas fa-search pi-search-icon"></i>
            <input type="text" id="productSearchInput" class="form-control pi-search-input"
                   placeholder="ID, ürün adı, alt başlık veya kategori ara...">
          </div>
        <?php endif; ?>

        <a href="<?php echo e(route('product.create')); ?>" class="btn btn-primary pi-add-btn"
           data-toggle="tooltip" data-placement="bottom" title="Yeni ürün ekle">
          <i class="fas fa-plus mr-1"></i> Ürün Ekle
        </a>
      </div>
    </div>

    
    <?php if($totalProducts > 0): ?>
      <div class="pi-tabs" role="tablist">
        <button type="button" class="pi-tab is-active" data-filter="all">
          <span>Bu Sayfadakiler</span>
          <span class="pi-tab-pill"><?php echo e($totalProducts); ?></span>
        </button>
        <button type="button" class="pi-tab" data-filter="active">
          <span>Aktif</span>
          <span class="pi-tab-pill is-success"><?php echo e($activeProducts); ?></span>
        </button>
        <button type="button" class="pi-tab" data-filter="inactive">
          <span>Pasif</span>
          <span class="pi-tab-pill is-warn"><?php echo e($totalProducts - $activeProducts); ?></span>
        </button>
      </div>
    <?php endif; ?>

    <div class="card-body">
      <div class="pi-record">
        <div class="table-responsive">
          <table class="table pi-table mb-0" id="productTable">
            <thead>
              <tr>
                <th style="width: 75px;">Sıra No</th>
                <th style="width: 85px;">Görsel</th>
                <th style="width: 30%;">Ürün Başlığı & Alt Başlık</th>
                <th style="width: 22%;">Kategori</th>
                <th style="width: 115px;">Durum</th>
                <th style="width: 110px;" class="text-right">Eylem</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                  $photos = $product->photo ? array_filter(explode(',', $product->photo)) : [];
                  $thumb  = $photos[0] ?? asset('backend/img/thumbnail-default.jpg');
                ?>
                <tr data-status="<?php echo e($product->status); ?>">
                  <td>
                    <span class="pi-id-badge">#<?php echo e($product->id); ?></span>
                  </td>

                  <td>
                    <div class="pi-thumb-wrap">
                      <img src="<?php echo e($thumb); ?>" class="pi-thumb" alt="<?php echo e($product->title); ?>">
                    </div>
                  </td>

                  <td>
                    <div class="pi-title"><?php echo e($product->title ?: '—'); ?></div>
                    <?php if($product->summary): ?>
                      <div class="pi-summary" title="<?php echo e($product->summary); ?>"><?php echo e($product->summary); ?></div>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if(!empty($product->cat_info['title_tr'])): ?>
                      <span class="pi-chip"><?php echo e($product->cat_info['title_tr']); ?></span>
                    <?php else: ?>
                      <span class="pi-empty">—</span>
                    <?php endif; ?>

                    <?php if(!empty($product->sub_cat_info->title_tr)): ?>
                      <div class="pi-subcat mt-1">
                        <i class="fas fa-level-up-alt fa-rotate-90 mr-1 text-muted"></i><?php echo e($product->sub_cat_info->title_tr); ?>

                      </div>
                    <?php endif; ?>
                  </td>

                  <td>
                    <?php if($product->status === 'active'): ?>
                      <span class="pi-status is-active">
                        <span class="pi-dot is-green"></span>Aktif
                      </span>
                    <?php else: ?>
                      <span class="pi-status is-inactive">
                        <span class="pi-dot is-amber"></span>Pasif
                      </span>
                    <?php endif; ?>
                  </td>

                  <td class="text-right">
                    <div class="d-inline-flex align-items-center">
                      <a href="<?php echo e(route('product.edit', $product->id)); ?>"
                         class="pi-action pi-edit mr-1"
                         data-toggle="tooltip"
                         data-placement="bottom"
                         title="Düzenle">
                        <i class="fas fa-edit"></i>
                      </a>

                      <form method="POST" action="<?php echo e(route('product.destroy', [$product->id])); ?>" class="m-0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('delete'); ?>
                        <button type="submit"
                                class="pi-action pi-delete dltBtn"
                                data-id="<?php echo e($product->id); ?>"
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
                    <div class="pi-empty-state">
                      <i class="fas fa-box-open fa-2x mb-2 text-muted"></i>
                      <p class="mb-2 font-weight-bold text-dark">Henüz ürün eklenmemiş</p>
                      <a href="<?php echo e(route('product.create')); ?>" class="btn btn-sm btn-primary pi-add-btn">
                        <i class="fas fa-plus mr-1"></i> İlk Ürünü Ekle
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php if(method_exists($products, 'links')): ?>
        <div class="mt-3 d-flex justify-content-end">
          <?php echo e($products->links()); ?>

        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
  <style>
    .product-index .pi-card {
      border: 0;
      border-radius: 14px;
      box-shadow: 0 2px 12px rgba(20, 30, 60, .07);
      overflow: hidden;
    }
    .product-index .pi-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      padding: 20px 24px 16px;
      flex-wrap: wrap;
    }
    .product-index .pi-badge-count {
      padding: 3px 10px;
      border-radius: 999px;
      background: #eaf0ff;
      color: #4e73df;
      font-size: .75rem;
      font-weight: 700;
    }
    .product-index .pi-add-btn {
      border-radius: 10px;
      font-weight: 600;
      padding: 8px 16px;
      white-space: nowrap;
    }

    /* Arama Kutusu */
    .product-index .pi-search-box {
      position: relative;
      min-width: 260px;
      max-width: 320px;
    }
    .product-index .pi-search-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: .85rem;
    }
    .product-index .pi-search-input {
      padding-left: 36px;
      border-radius: 10px;
      border: 1px solid #e2e6f0;
      background: #f8f9fc;
      font-size: .88rem;
      height: 38px;
      transition: all .15s;
    }
    .product-index .pi-search-input:focus {
      background: #fff;
      border-color: #4e73df;
      box-shadow: 0 0 0 3px rgba(78, 115, 223, .12);
    }

    /* Sekmeler */
    .product-index .pi-tabs {
      display: flex;
      gap: 4px;
      padding: 10px 16px 0;
      background: #f7f8fc;
      border-top: 1px solid #e8ebf3;
      border-bottom: 1px solid #e8ebf3;
      overflow-x: auto;
    }
    .product-index .pi-tab {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 16px;
      background: transparent;
      border: 0;
      color: #6b7280;
      font-weight: 600;
      font-size: .88rem;
      border-radius: 10px 10px 0 0;
      cursor: pointer;
      transition: color .15s, background .15s;
      white-space: nowrap;
    }
    .product-index .pi-tab:hover {
      color: #1f2937;
      background: #eef1f9;
    }
    .product-index .pi-tab:focus {
      outline: none;
    }
    .product-index .pi-tab.is-active {
      background: #fff;
      color: #4e73df;
      box-shadow: 0 -2px 0 #4e73df inset;
    }
    .product-index .pi-tab-pill {
      padding: 1px 7px;
      border-radius: 999px;
      background: #e8ebf3;
      color: #4b5563;
      font-size: .72rem;
      font-weight: 700;
    }
    .product-index .pi-tab.is-active .pi-tab-pill {
      background: #eaf0ff;
      color: #4e73df;
    }
    .product-index .pi-tab-pill.is-success {
      background: #e6f7ee;
      color: #17a05d;
    }
    .product-index .pi-tab-pill.is-warn {
      background: #fff4e0;
      color: #d98200;
    }

    /* Tablo Kutusu */
    .product-index .pi-record {
      border: 1px solid #e8ebf3;
      border-radius: 12px;
      overflow: hidden;
    }
    .product-index .pi-table {
      border: 0;
    }
    .product-index .pi-table thead th {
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
    .product-index .pi-table tbody td {
      border: 0;
      border-bottom: 1px solid #f0f2f8;
      vertical-align: middle;
      padding: 12px 16px;
    }
    .product-index .pi-table tbody tr:last-child td {
      border-bottom: 0;
    }
    .product-index .pi-table tbody tr:hover {
      background: #fafbff;
    }

    /* Hücre Detayları */
    .product-index .pi-id-badge {
      display: inline-block;
      padding: 3px 9px;
      border-radius: 8px;
      background: #f3f4f8;
      color: #4b5563;
      font-size: .78rem;
      font-weight: 700;
    }
    .product-index .pi-thumb-wrap {
      width: 54px;
      height: 54px;
      border-radius: 10px;
      border: 1px solid #e8ebf3;
      background: #fff;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .product-index .pi-thumb {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .2s;
    }
    .product-index .pi-thumb-wrap:hover .pi-thumb {
      transform: scale(1.12);
    }
    .product-index .pi-title {
      font-weight: 700;
      color: #1f2937;
      font-size: .92rem;
    }
    .product-index .pi-summary {
      color: #6b7280;
      font-size: .82rem;
      margin-top: 2px;
      display: -webkit-box;
      -webkit-line-clamp: 1;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .product-index .pi-chip {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 999px;
      background: #eaf0ff;
      color: #3b5bc2;
      font-size: .78rem;
      font-weight: 600;
    }
    .product-index .pi-subcat {
      font-size: .78rem;
      color: #6b7280;
      padding-left: 4px;
    }
    .product-index .pi-status {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: .75rem;
      font-weight: 700;
    }
    .product-index .pi-status.is-active {
      background: #e6f7ee;
      color: #17a05d;
    }
    .product-index .pi-status.is-inactive {
      background: #fff4e0;
      color: #d98200;
    }
    .product-index .pi-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
    }
    .product-index .pi-dot.is-green {
      background: #17a05d;
    }
    .product-index .pi-dot.is-amber {
      background: #f59e0b;
    }
    .product-index .pi-empty {
      color: #c0c6d4;
    }

    /* Eylem Butonları */
    .product-index .pi-action {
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
    .product-index .pi-action:hover {
      transform: translateY(-1px);
    }
    .product-index .pi-action:focus {
      outline: none;
    }
    .product-index .pi-edit {
      background: #eaf0ff;
      color: #4e73df;
    }
    .product-index .pi-edit:hover {
      background: #4e73df;
      color: #fff;
      text-decoration: none;
    }
    .product-index .pi-delete {
      background: #fdecea;
      color: #e74a3b;
    }
    .product-index .pi-delete:hover {
      background: #e74a3b;
      color: #fff;
    }
  </style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var activeFilter = 'all';
      var searchInput = document.getElementById('productSearchInput');
      var rows = document.querySelectorAll('#productTable tbody tr');

      function applyFilters() {
        var query = searchInput ? searchInput.value.toLocaleLowerCase('tr-TR').trim() : '';

        rows.forEach(function (row) {
          if (row.querySelector('.pi-empty-state')) return;

          var status = row.dataset.status;
          var matchesTab = (activeFilter === 'all') || (status === activeFilter);
          var matchesSearch = row.textContent.toLocaleLowerCase('tr-TR').indexOf(query) > -1;

          row.style.display = (matchesTab && matchesSearch) ? '' : 'none';
        });
      }

      document.querySelectorAll('.product-index .pi-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
          document.querySelectorAll('.product-index .pi-tab').forEach(function (t) {
            t.classList.remove('is-active');
          });
          this.classList.add('is-active');
          activeFilter = this.dataset.filter;
          applyFilters();
        });
      });

      if (searchInput) {
        searchInput.addEventListener('keyup', applyFilters);
      }

      document.querySelectorAll('.product-index .dltBtn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          var form = this.closest('form');

          if (typeof swal === 'undefined') {
            if (confirm('Silinen ürün geri getirilemez! Emin misiniz?')) {
              form.submit();
            }
            return;
          }

          swal({
            title: 'Emin misiniz?',
            text: 'Silinen ürün kaydı geri getirilemez!',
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

<?php echo $__env->make('backend.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/dhf_it/eformaksan/resources/views/backend/product/index.blade.php ENDPATH**/ ?>