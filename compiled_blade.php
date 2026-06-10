

<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">Product Details</h4>
    <div class="d-flex align-items-center gap-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="text-muted text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo e(route('admin.products.index')); ?>" class="text-muted text-decoration-none">Ecommerce</a></li>
                <li class="breadcrumb-item"><a href="<?php echo e(route('admin.products.index')); ?>" class="text-muted text-decoration-none">Product List</a></li>
                <li class="breadcrumb-item active" aria-current="page">Product Details</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-white p-3">
            <?php($mainImage = $product->img ?: ($product->images[0] ?? null))
            <img src="{{ $mainImage ? asset($mainImage) : 'https://via.placeholder.com/600x400?text=No+Image' }}" id="mainProductImage" alt="Product Main" class="img-fluid rounded-3 w-100 mb-3" style="aspect-ratio: 1 / 1; object-fit: cover; transition: all 0.3s ease;">
            <div class="d-flex gap-2 overflow-auto">
                @if($product->images && count($product->images) > 0)
                    @foreach($product->images as $image)
                        <img src="{{ asset($image) }}" class="rounded-2 border border-primary thumbnail-image" width="60" height="60" style="object-fit: cover; cursor: pointer;" onclick="document.getElementById('mainProductImage').src = this.src;">
                    @endforeach
                @else
                    <img src="{{ $mainImage ? asset($mainImage) : 'https://via.placeholder.com/100?text=No+Image' }}" class="rounded-2 border border-primary" width="60" height="60" style="object-fit: cover; cursor: pointer;">
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-white h-100">
            <div class="border-bottom border-light pb-3 mb-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="d-flex align-items-center mb-1">
                            <h3 class="fw-bold text-dark-heading mb-0 me-3">{{ $product->product_name }}</h3>
                            <span class="badge {{ $product->product_stock_status == 'Out of stock' ? 'bg-danger' : ($product->product_stock_status == 'Low Stock' ? 'bg-warning' : 'bg-success') }} fw-bold px-3 py-1">
                                {{ $product->product_stock_status }}
                            </span>
                        </div>
                        <p class="text-muted small mb-3">#{{ $product->product_id }} | {{ $product->product_variant ?? 'No Variant' }}</p>
                        @if(is_array($product->variant_prices) && count($product->variant_prices) > 0)
                            @php
                                $priceItems = [];
                                foreach($product->variant_prices as $k => $v) {
                                    $priceItems[] = ['size' => $k, 'price' => $v];
                                }
                                $chunks = array_chunk($priceItems, 2);
                            ?>
                            <div class="mt-1 mb-1">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Pricing by Size</small>
                            </div>
                            <table style="border-collapse: separate; border-spacing: 0; border-radius: 10px; overflow: hidden; border: 1px solid #e3edf7; font-size: 0.875rem; width: auto;">
                                <thead>
                                    <tr style="background: #eef4fc;">
                                        <th style="padding: 8px 24px; font-size: 0.7rem; font-weight: 700; color: #6c8eaf; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; border-bottom: 1px solid #d6e6f5; border-right: 1px solid #d6e6f5;">Size</th>
                                        <th style="padding: 8px 24px; font-size: 0.7rem; font-weight: 700; color: #6c8eaf; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; border-bottom: 1px solid #d6e6f5; border-right: 2px solid #c8e0f9;">Price</th>
                                        <th style="padding: 8px 24px; font-size: 0.7rem; font-weight: 700; color: #6c8eaf; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; border-bottom: 1px solid #d6e6f5; border-right: 1px solid #d6e6f5;">Size</th>
                                        <th style="padding: 8px 24px; font-size: 0.7rem; font-weight: 700; color: #6c8eaf; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; border-bottom: 1px solid #d6e6f5;">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $chunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pair): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr style="background: #fff;">
                                            <td style="padding: 10px 24px; font-weight: 600; color: #3a5a7c; text-align: center; border-bottom: 1px solid #eef4fc; border-right: 1px solid #eef4fc;"><?php echo e($pair[0]['size'] ?? ''); ?></td>
                                            <td style="padding: 10px 24px; font-weight: 700; color: #1a6fbe; text-align: center; border-bottom: 1px solid #eef4fc; border-right: 2px solid #d6e6f5;">
                                                <?php if(isset($pair[0]['price'])): ?>
                                                    Rp <?php echo e(number_format($pair[0]['price'], 0, ',', '.')); ?>

                                                <?php endif; ?>
                                            </td>
                                            <td style="padding: 10px 24px; font-weight: 600; color: #3a5a7c; text-align: center; border-bottom: 1px solid #eef4fc; border-right: 1px solid #eef4fc;"><?php echo e($pair[1]['size'] ?? '-'); ?></td>
                                            <td style="padding: 10px 24px; font-weight: 700; color: #1a6fbe; text-align: center; border-bottom: 1px solid #eef4fc;">
                                                <?php if(isset($pair[1]['price'])): ?>
                                                    Rp <?php echo e(number_format($pair[1]['price'], 0, ',', '.')); ?>

                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <span class="fw-bold text-primary fs-4">Rp <?php echo e(number_format($product->min_price, 0, ',', '.')); ?></span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <a href="<?php echo e(route('admin.products.edit', $product->product_id)); ?>" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                            <i class="bi bi-pencil"></i> Edit Product
                        </a>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Status</small>
                    <p class="fw-bold">
                        <?php if($product->product_stock_status == 'Out of stock'): ?>
                            <span class="text-danger"><i class="bi bi-circle-fill small me-1"></i> Out of Stock</span>
                        <?php elseif($product->product_stock_status == 'Low Stock'): ?>
                            <span class="text-warning"><i class="bi bi-circle-fill small me-1"></i> Low Stock</span>
                        <?php else: ?>
                            <span class="text-success"><i class="bi bi-circle-fill small me-1"></i> In Stock</span>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="col-md-3">
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Quantity</small>
                    <p class="fw-bold text-dark"><?php echo e(($product->qty / 1000) + 0); ?> kg</p>
                </div>
                <div class="col-md-3">
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Variant</small>
                    <p class="fw-bold text-dark"><?php echo e($product->product_variant ?? 'N/A'); ?></p>
                </div>
                <div class="col-md-3">
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Expired</small>
                    <?php ($nearestExpiry = ($product->batches ?? collect())->whereNotNull('product_batch_expired_date')->sortBy('product_batch_expired_date')->first()); ?>
                    <p class="fw-bold text-dark"><?php echo e($nearestExpiry && $nearestExpiry->product_batch_expired_date ? $nearestExpiry->product_batch_expired_date->format('d M Y') : '-'); ?></p>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="text-dark fw-bold mb-2">Description</h6>
                <div class="text-muted small lh-base">
                    <?php echo nl2br(e($product->product_description)); ?>

                </div>
            </div>





        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>