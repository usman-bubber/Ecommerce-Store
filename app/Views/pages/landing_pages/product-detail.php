<?= $this->extend('home_template/layout') ?>
<?= $this->section('main_content') ?>
<style>
    /* Color Option Styles */
    .color-option {
        display: inline-block;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .color-option.active span {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    .color-option:hover span {
        border-color: #007bff;
    }

    /* Size Option Styles */
    .size-option {
        display: inline-block;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .size-option.active span {
        border-color: #007bff;
        background-color: #007bff;
        color: blue;
        font-weight: 600;
    }

    .size-option:hover span {
        border-color: #007bff;
    }

    input[type="radio"]:checked+.color-option span {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    input[type="radio"]:checked+.size-option span {
        border-color: #007bff;
        background-color: #007bff;
        color: white;
    }
</style>
<div class="container-fluid p-5">
    <div class="row">
        <!-- Product Image Section -->
        <div class="col-lg-6">
            <div class="product-image text-center">
                <img id="main-product-image"
                    src="<?= base_url('uploads/products/cover_images/' . esc($product['cover_image'])) ?>"
                    class="img-fluid  bg-white" alt="<?= esc($product['title']) ?>">
            </div>
            <div class="mt-4 d-flex justify-content-center gap-3">
                <?php foreach ($productImages as $image): ?>
                    <img src="<?= base_url('uploads/products/images/' . esc($image['path'])) ?>"
                        class="img-thumbnail thumbnail-image" alt="<?= esc($product['title']) ?>"
                        onclick="changeMainImage('<?= base_url('uploads/products/images/' . esc($image['path'])) ?>')">
                <?php endforeach; ?>
            </div>
            <div class="d-flex justify-content-center gap-3 mt-5">
                <button type="button" class="add-to-cart" data-product-id="<?= $product['id'] ?>">Add to cart</button>
                <?php if ($product['category_id'] == 2): ?>
                <button type="button" class="btn btn-primary try-btn" data-bs-toggle="modal" data-bs-target="#tryModal"
                    data-product-id="<?= $product['id'] ?>">
                    Try This Outfit 👕
                </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Details Section -->
        <div class="col-lg-6">
            <h5 class="badge bg-success mb-2"><?= esc($product['brand_name'] ?? 'New Arrival') ?></h5>
            <h3 class="fw-bold"><?= esc($product['title']) ?></h3>
            <div class="d-flex align-items-center mb-2">
                <span class="me-2 text-warning">★★★★☆</span>
                <small>(<?= esc($product['reviews_count'] ?? '0') ?> Reviews)</small>
            </div>
            <h4 class="text-success">
                <?php
                // Calculate the final price after applying the discount
                $finalPrice = $product['price'] - $product['discount'];
                ?>
                PKR <?= number_format($finalPrice, 2) ?>

                <?php if (!empty($product['discount']) && $product['discount'] > 0): ?>
                    <!-- Original price with strikethrough -->
                    <small class="text-decoration-line-through text-danger">
                        PKR <?= number_format($product['price'], 2) ?>
                    </small>

                    <!-- Show the discount amount -->
                    <span class="text-muted">(AED <?= number_format($product['discount'], 2) ?> Off)</span>
                <?php endif; ?>
            </h4>

            <!-- Product Colors -->
            <div class="my-4">
                <h6>Colors:</h6>
                <div class="d-flex gap-2" id="color-selection">
                    <?php
                    $colors = json_decode($product['color'] ?? '[]', true);
                    if (!empty($colors) && is_array($colors)):
                        foreach ($colors as $color):
                            $colorCode = match (strtolower($color)) {
                                'dark' => '#000000',
                                'white' => '#ffffff',
                                'red' => '#ff0000',
                                'blue' => '#0000ff',
                                default => $color,
                            };
                    ?>
                            <!-- Color option -->
                            <label class="color-option" data-color="<?= esc($color) ?>">
                                <span
                                    style="display: inline-block; width: 24px; height: 24px; background-color: <?= esc($colorCode) ?>; border: 1px solid #ccc; border-radius: 50%; cursor: pointer;"
                                    title="<?= esc(ucfirst($color)) ?>"></span>
                                <input type="checkbox" name="color[]" value="<?= esc($color) ?>" hidden>
                            </label>
                        <?php
                        endforeach;
                    else:
                        ?>
                        <p>N/A</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Sizes -->
            <div class="mb-4">
                <h6>Sizes:</h6>
                <div class="d-flex gap-2" id="size-selection">
                    <?php
                    $sizes = json_decode($product['size'] ?? '[]', true);
                    if (!empty($sizes) && is_array($sizes)):
                        foreach ($sizes as $size):
                    ?>
                            <!-- Size option -->
                            <label class="size-option" data-size="<?= esc($size) ?>">
                                <span
                                    style="display: inline-block; padding: 5px 10px; border: 1px solid #ccc; border-radius: 4px; background-color: #f8f9fa; font-size: 14px; cursor: pointer;">
                                    <?= esc($size) ?>
                                </span>
                                <input type="checkbox" name="size[]" value="<?= esc($size) ?>" hidden>
                            </label>
                        <?php
                        endforeach;
                    else:
                        ?>
                        <p>N/A</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Quantity -->
            <div class="d-flex align-items-center mb-3">
                <h6 class="me-3 fw-bold">Quantity:</h6>
                <div class="input-group" style="width: 120px;">
                    <button class="btn btn-outline-secondary btn-decrease" type="button">-</button>
                    <input type="text" class="form-control text-center quantity-input" value="1" min="1"
                        inputmode="numeric">
                    <button class="btn btn-outline-secondary btn-increase" type="button">+</button>
                </div>
            </div>

            <!-- Product Description -->
            <div>
                <h5 class="fw-bold">Description:</h5>
                <p id="short-description-<?= $product['id'] ?>" class="short-description">
                    <?= word_limiter(esc($product['description'] ?? 'No description available.'), 70) ?>
                    <?php if (!empty($product['description']) && str_word_count($product['description']) > 70): ?>
                        <span>...</span>
                        <button class="btn btn-sm btn-link p-0 read-more-btn" data-product-id="<?= $product['id'] ?>">Read
                            More</button>
                    <?php endif; ?>
                </p>
                <p id="full-description-<?= $product['id'] ?>" class="full-description d-none">
                    <?= esc($product['description'] ?? 'No description available.') ?>
                </p>
            </div>

            <!-- Product Available Offers -->
            <div>
                <h5 class="fw-bold">Available Offers:</h5>
                <ul class="list-unstyled">
                    <li><i class="bi bi-tag-fill text-success"></i> Bank Offer: 10% instant discount on Bank Debit
                        Cards, up to $30 on orders of $50 and above.
                    </li>
                    <li><i class="bi bi-gift-fill text-success"></i> Bank Offer: Grab our exclusive offer now and
                        save 20% on your next purchase!
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Top Banner -->
    <div class="row text-center mb-4 mt-5">
        <div class="col-md-3">
            <div class="icon-box brand-card">
                <i class="bi bi-truck"></i>
                <span>Free shipping for all orders in Pakistan over PkR:200<br></span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="icon-box brand-card">
                <i class="bi bi-tags"></i>
                <span>Special discounts for customers<br><small>Coupons up to $100</small></span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="icon-box brand-card">
                <i class="bi bi-gift"></i>
                <span>Free gift wrapping<br><small>With 100 letters custom note</small></span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="icon-box brand-card">
                <i class="bi bi-headset"></i>
                <span>Expert Customer Service<br><small>8:00 - 20:00, 7 days/week</small></span>
            </div>
        </div>
    </div>

    <!-- Details and Reviews Section -->
    <div class="row mt-5">
        <!-- Left: Items Detail -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold">Items Detail</h5>
                    <table class="details-table">
                        <tr>
                            <td>Product Name :</td>
                            <td class="fw-bold"><?= esc($product['title']) ?></td>
                        </tr>
                        <tr>
                            <td>Department :</td>
                            <td><?= esc(ucfirst($product['gender'])) ?></td>
                        </tr>
                        <tr>
                            <td>Brand Name :</td>
                            <td><?= esc($product['brand_name']) ?></td>
                        </tr>
                        <tr>
                            <td>Quantity :</td>
                            <td><?= esc($product['stock']) ?> items</td>
                        </tr>
                        <tr>
                            <td>Item Weight:</td>
                            <td><?= esc($product['weight']) ?> kg/gram</td>
                        </tr>
                        <tr>
                            <td>Manufacture Date:</td>
                            <td><?= esc(date('Y-m-d', strtotime($product['created_at']))) ?></td>
                        </tr>
                        <tr>
                            <td>Country of Origin :</td>
                            <td>Overall Pakistan</td>
                        </tr>
                        <tr>
                            <td>Related Tags :</td>
                            <td>
                                <?php
                                $tags = explode(',', $product['tags']); // Split the tags by comma
                                foreach ($tags as $tag): ?>
                                    <span class="badge bg-secondary me-1"><?= esc(trim($tag)) ?></span>
                                <?php endforeach; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right: Reviews -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Customer Reviews</h5>
                    <div class="reviews-section">
                        <!-- Review Card 1 -->
                        <div class="review-card d-flex mb-3">
                            <i class="bi bi-person-circle fs-1"></i>
                            <div class="ms-3">
                                <h6>Henny K. Mark</h6>
                                <p class="mb-1"><i class="bi bi-star-fill text-warning"></i> <i
                                        class="bi bi-star-fill text-warning"></i> <i
                                        class="bi bi-star-fill text-warning"></i> <i
                                        class="bi bi-star-fill text-warning"></i> <i
                                        class="bi bi-star-half text-warning"></i> Excellent Quality</p>
                                <p class="small">Reviewed in Canada on 16 November 2023</p>
                                <p class="small">Medium thickness. Did not shrink after wash... Highly recommended
                                    in so low
                                    price.</p>
                                <a href="#" class="text-primary small">Helpful</a> · <a href="#"
                                    class="text-primary small">Report</a>
                            </div>
                        </div>
                        <!-- Review Card 2 -->
                        <div class="review-card d-flex">
                            <i class="bi bi-person-circle fs-1"></i>
                            <div class="ms-3">
                                <h6>Jorge Herry</h6>
                                <p class="mb-1"><i class="bi bi-star-fill text-warning"></i> <i
                                        class="bi bi-star-fill text-warning"></i> <i
                                        class="bi bi-star-fill text-warning"></i> <i
                                        class="bi bi-star-fill text-warning"></i> <i
                                        class="bi bi-star-fill text-warning"></i> Good Quality</p>
                                <p class="small">Reviewed in U.S.A on 21 December 2023</p>
                                <p class="small">I liked the t-shirt, it's pure cotton & skin friendly... best rated
                                </p>
                                <a href="#" class="text-primary small">Helpful</a> · <a href="#"
                                    class="text-primary small">Report</a>
                            </div>
                        </div>
                        <a href="#" class="text-primary mt-2 d-block text-center">View More Customers Reviews →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Trending Products -->
    <div class="row mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4 brand-section">
            <h2>Related Products</h2>
            <a href="<?= base_url('shop/') ?>" class="view-all">View All Products →</a>
        </div>
        <!-- Swiper Slider -->
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <?php
                helper('product');
                $products = get_all_products($productModel);
                ?>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="swiper-slide">
                            <a href="<?= base_url('product-detail/' . esc($product['id'])) ?>" style="text-decoration: none;">
                                <div class="card shadow-sm border rounded h-100 d-flex flex-column">
                                    <!-- Product Image -->
                                    <div class="position-relative">
                                        <img src="<?= base_url('uploads/products/cover_images/' . esc($product['cover_image'])) ?>"
                                            class="card-img-top rounded-top p-2" style="height: 200px; object-fit: cover;">
                                    </div>

                                    <!-- Card Body -->
                                    <div class="card-body flex-grow-1">
                                        <h6 class="card-title text-truncate fw-bold"><?= esc($product['title']) ?></h6>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <p class="text-muted small mb-0">
                                                <span class="text-warning">★★★★★</span>
                                                <span>104 Reviews</span>
                                            </p>
                                            <?php if (!empty($product['discount']) && $product['discount'] > 0): ?>
                                                <p class="text-muted text-decoration-line-through mb-0">PKR
                                                    <?= number_format($product['price'], 2) ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <?php if (!empty($product['discount']) && $product['discount'] > 0): ?>
                                                <p class="text-danger mb-0"><?= number_format($product['discount'], 2) ?> Off</p>
                                            <?php endif; ?>
                                            <?php
                                            $finalPrice = $product['price'] - $product['discount'];
                                            ?>
                                            <p class="fw-bold text-success mb-0">PKR <?= number_format($finalPrice, 2) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center">No products available at the moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Virtual Try-On Modal (Landscape Layout) -->
    <div class="modal fade" id="tryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius:16px; border:none; overflow:hidden;">

                <!-- Header -->
                <div class="modal-header" style="border-bottom:0.5px solid #eee; padding:18px 24px 14px;">
                    <div>
                        <span style="display:inline-flex;align-items:center;gap:5px;background:#E6F1FB;color:#0C447C;font-size:11px;font-weight:500;padding:3px 10px;border-radius:20px;margin-bottom:7px;">
                            ✨ AI Powered
                        </span>
                        <h5 style="margin:0;font-size:17px;font-weight:600;">Virtual Try-On</h5>
                        <p style="margin:2px 0 0;font-size:12px;color:#888;">Upload your photo — see the outfit on you instantly</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Two-column Body -->
                <div class="modal-body" style="padding:0;">
                    <div style="display:grid; grid-template-columns:1fr 1fr; min-height:300px;">

                        <!-- LEFT: Upload -->
                        <div style="padding:20px 22px; border-right:0.5px solid #eee;">
                            <p style="font-size:11px;font-weight:600;color:#999;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 10px;">
                                📤 Your Photo
                            </p>

                            <!-- Upload zone -->
                            <div id="uploadZone"
                                onclick="document.getElementById('userImage').click()"
                                style="border:1.5px dashed #b0c4de;border-radius:12px;padding:28px 12px;text-align:center;cursor:pointer;background:#f8faff;transition:border-color 0.2s;"
                                onmouseenter="this.style.borderColor='#185FA5'"
                                onmouseleave="this.style.borderColor='#b0c4de'">
                                <div style="width:42px;height:42px;border-radius:50%;background:#E6F1FB;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;font-size:20px;">
                                    ☁️
                                </div>
                                <div style="font-size:13px;font-weight:600;color:#333;margin-bottom:3px;">Drop photo here</div>
                                <div style="font-size:11px;color:#888;">or <span style="color:#185FA5;font-weight:500;">browse files</span></div>
                                <div style="font-size:10px;color:#aaa;margin-top:6px;">JPG, PNG up to 10MB</div>
                                <input type="file" id="userImage" accept="image/*" style="display:none;" onchange="handleTryOnFile(this)">
                            </div>

                            <!-- File info row (hidden by default) -->
                            <div id="fileInfo" style="display:none;align-items:center;gap:8px;padding:8px 10px;border-radius:8px;background:#f8f8f8;border:0.5px solid #eee;margin-top:10px;">
                                <span style="font-size:18px;">🖼️</span>
                                <div style="flex:1;min-width:0;">
                                    <div id="fileName" style="font-size:12px;font-weight:600;color:#333;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">photo.jpg</div>
                                    <div id="fileSize" style="font-size:10px;color:#888;">2.4 MB</div>
                                </div>
                                <span style="background:#EAF3DE;color:#27500A;font-size:10px;padding:2px 8px;border-radius:20px;font-weight:500;white-space:nowrap;">
                                    ✓ Ready
                                </span>
                            </div>

                            <!-- Tips -->
                            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px;margin-top:12px;">
                                <div style="background:#f8f8f8;border:0.5px solid #eee;border-radius:8px;padding:8px 5px;text-align:center;">
                                    <div style="font-size:16px;margin-bottom:3px;">🧍</div>
                                    <div style="font-size:10px;color:#777;line-height:1.3;">Full body visible</div>
                                </div>
                                <div style="background:#f8f8f8;border:0.5px solid #eee;border-radius:8px;padding:8px 5px;text-align:center;">
                                    <div style="font-size:16px;margin-bottom:3px;">☀️</div>
                                    <div style="font-size:10px;color:#777;line-height:1.3;">Good lighting</div>
                                </div>
                                <div style="background:#f8f8f8;border:0.5px solid #eee;border-radius:8px;padding:8px 5px;text-align:center;">
                                    <div style="font-size:16px;margin-bottom:3px;">🎯</div>
                                    <div style="font-size:10px;color:#777;line-height:1.3;">Clear background</div>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT: Preview -->
                        <div style="padding:20px 22px;display:flex;flex-direction:column;">
                            <p style="font-size:11px;font-weight:600;color:#999;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 10px;">
                                👁️ Preview
                            </p>

                            <!-- Preview box -->
                            <div id="previewBox"
                                style="flex:1;border-radius:12px;background:#f8f8f8;border:0.5px solid #eee;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:220px;position:relative;overflow:hidden;">
                                <!-- Empty state -->
                                <div id="emptyState" style="text-align:center;padding:20px;">
                                    <div style="font-size:32px;margin-bottom:8px;opacity:0.35;">🖼️</div>
                                    <div style="font-size:12px;color:#aaa;">Your photo will appear here</div>
                                </div>
                                <!-- Preview image -->
                                <img id="previewImg" src="" alt="Try-on preview"
                                    style="display:none;width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
                                <!-- Reset button -->
                                <button id="resetBtn" onclick="resetTryOnUpload()"
                                    style="display:none;position:absolute;top:8px;right:8px;width:26px;height:26px;border-radius:50%;background:rgba(0,0,0,0.5);border:none;color:#fff;cursor:pointer;font-size:13px;align-items:center;justify-content:center;">
                                    ✕
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer" style="border-top:0.5px solid #eee; padding:14px 24px; gap:10px;">
                    <input type="hidden" id="currentClothImageUrl" value="">
                    <button class="btn" data-bs-dismiss="modal"
                        style="border:0.5px solid #ddd;background:transparent;color:#777;padding:9px 20px;border-radius:10px;font-size:13px;">
                        Cancel
                    </button>
                    <button class="btn flex-fill" id="tryBtn" disabled
                        style="background:#185FA5;color:#fff;border:none;padding:10px;border-radius:10px;font-size:14px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:8px;opacity:0.5;">
                        🪄 Generate Try-On
                    </button>
                </div>

                <!-- Result area -->
                <div id="result" style="padding:0 24px 20px;"></div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('extraScript') ?>

<script>
    let tryOnProductId = null;

    /* 1. When modal opens → capture product id */
    $('#tryModal').on('show.bs.modal', function(event) {
        let button = $(event.relatedTarget);
        tryOnProductId = button.data('product-id');
        // Reset modal on open
        $("#result").html('');
        $("#userImage").val('');
    });

    /* 2. When user clicks Generate Try-On → send AJAX */
    $("#tryBtn").on("click", function() {
        let fileInput = $("#userImage")[0];

        if (!fileInput.files.length) {
            alert("Please select an image");
            return;
        }
        if (!tryOnProductId) {
            alert("Product ID missing");
            return;
        }

        let formData = new FormData();
        formData.append("user_image", fileInput.files[0]);
        formData.append("product_id", tryOnProductId);
        // ← ADD THIS LINE — sends whichever image is currently on top
        formData.append("cloth_image_url", document.getElementById('currentClothImageUrl').value);

        // ── Show loader, hide button ──
        $("#tryBtn").hide();
        $("#result").html(`
        <div id="tryon-loader" style="text-align:center; padding: 30px 10px;">

            <!-- Animated spinner -->
            <div style="
                width: 60px;
                height: 60px;
                border: 5px solid #f0f0f0;
                border-top: 5px solid #0d6efd;
                border-radius: 50%;
                animation: spin 1s linear infinite;
                margin: 0 auto 20px auto;
            "></div>

            <!-- Animated text -->
            <h6 id="loader-text" style="color:#0d6efd; font-weight:600; margin-bottom:6px;">
                Analyzing your photo...
            </h6>
            <p style="color:#888; font-size:13px; margin:0;">
                AI is fitting the outfit on you ✨
            </p>

            <!-- Progress bar -->
            <div style="
                background:#f0f0f0;
                border-radius:10px;
                height:6px;
                margin-top:20px;
                overflow:hidden;
            ">
                <div id="progress-bar" style="
                    height:100%;
                    width:0%;
                    background: linear-gradient(90deg, #0d6efd, #6610f2);
                    border-radius:10px;
                    transition: width 0.4s ease;
                "></div>
            </div>
            <p id="progress-label" style="color:#aaa; font-size:11px; margin-top:6px;">0%</p>
        </div>

        <!-- Spinner CSS -->
        <style>
            @keyframes spin {
                0%  { transform: rotate(0deg);   }
                100%{ transform: rotate(360deg); }
            }
        </style>
    `);

        // ── Animate progress bar with step messages ──
        const steps = [{
                pct: 15,
                msg: "Analyzing your photo..."
            },
            {
                pct: 35,
                msg: "Detecting body shape..."
            },
            {
                pct: 55,
                msg: "Processing outfit..."
            },
            {
                pct: 75,
                msg: "Fitting clothes on you..."
            },
            {
                pct: 90,
                msg: "Almost ready..."
            },
        ];

        let stepIndex = 0;
        const progressInterval = setInterval(function() {
            if (stepIndex < steps.length) {
                let step = steps[stepIndex];
                $("#progress-bar").css("width", step.pct + "%");
                $("#progress-label").text(step.pct + "%");
                $("#loader-text").text(step.msg);
                stepIndex++;
            }
        }, 800);

        $.ajax({
            url: "http://localhost/e-commerce/public/tryon",
            // for online 
            // url: "<?= base_url('tryon') ?>",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function(res) {
                clearInterval(progressInterval);

                if (res.error) {
                    // ── Show error ──
                    $("#tryBtn").show();
                    $("#result").html(`
                    <div style="
                        background:#fff3f3;
                        border:1px solid #ffcccc;
                        border-radius:10px;
                        padding:15px;
                        text-align:center;
                        color:#cc0000;
                        margin-top:10px;
                    ">
                        ⚠️ <strong>Error:</strong> ${res.error}
                    </div>
                `);
                    return;
                }

                // ── Complete progress then show result ──
                $("#progress-bar").css("width", "100%");
                $("#progress-label").text("100%");
                $("#loader-text").text("Done! Here's your look 🎉");

                setTimeout(function() {
                    $("#result").html(`
                    <div style="text-align:center; margin-top:10px;">
                        <p style="color:green; font-weight:600; margin-bottom:10px;">
                            ✅ Try-On Complete!
                        </p>
                        <img src="${res.output}"
                             style="width:100%; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.15);"
                             alt="Try-On Result">
                        <div style="margin-top:12px;">
                            <a href="${res.output}" download="my-tryon.jpg"
                               class="btn btn-outline-primary btn-sm">
                               ⬇️ Download Result
                            </a>
                            <button class="btn btn-outline-secondary btn-sm ms-2"
                                    onclick="retryTryOn()">
                               🔄 Try Another Photo
                            </button>
                        </div>
                    </div>
                `);
                }, 600);
            },

            error: function(xhr) {
                clearInterval(progressInterval);
                $("#tryBtn").show();
                $("#result").html(`
                <div style="
                    background:#fff3f3;
                    border:1px solid #ffcccc;
                    border-radius:10px;
                    padding:15px;
                    text-align:center;
                    color:#cc0000;
                    margin-top:10px;
                ">
                    ⚠️ Connection error. Make sure Python server is running.
                </div>
            `);
            }
        });
    });

    /* 3. Retry function — reset modal */
    function retryTryOn() {
        $("#userImage").val('');
        $("#result").html('');
        $("#tryBtn").show();
    }


    function handleTryOnFile(input) {
        if (!input.files.length) return;
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function(e) {
            // Show preview image
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewImg').style.display = 'block';
            document.getElementById('emptyState').style.display = 'none';
            document.getElementById('resetBtn').style.display = 'flex';

            // Show file info
            document.getElementById('fileInfo').style.display = 'flex';
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = (file.size / 1048576).toFixed(1) + ' MB';

            // Enable generate button
            const btn = document.getElementById('tryBtn');
            btn.disabled = false;
            btn.style.opacity = '1';
        };
        reader.readAsDataURL(file);
    }

    function resetTryOnUpload() {
        document.getElementById('userImage').value = '';

        // Reset preview
        document.getElementById('previewImg').src = '';
        document.getElementById('previewImg').style.display = 'none';
        document.getElementById('emptyState').style.display = 'block';
        document.getElementById('resetBtn').style.display = 'none';

        // Hide file info
        document.getElementById('fileInfo').style.display = 'none';

        // Disable generate button
        const btn = document.getElementById('tryBtn');
        btn.disabled = true;
        btn.style.opacity = '0.5';
    }
</script>

<!-- Script for Image perview changer  -->
<script>
    // Tracks whichever image is currently showing on top
    var currentClothImage = "<?= base_url('uploads/products/cover_images/' . esc($product['cover_image'])) ?>";

    // When user clicks a thumbnail → update main image AND track it
    function changeMainImage(imagePath) {
        document.getElementById('main-product-image').src = imagePath;
        currentClothImage = imagePath;
    }

    // When modal opens → capture product_id AND set the cloth image URL
    $('#tryModal').on('show.bs.modal', function(event) {
        let button = $(event.relatedTarget);
        tryOnProductId = button.data('product-id');

        // ← THIS IS THE KEY FIX: put current cloth image into hidden input
        document.getElementById('currentClothImageUrl').value = currentClothImage;

        // Reset modal state
        $("#result").html('');
        resetTryOnUpload();
    });
</script>

<!-- Script for Read More button in Description -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const readMoreButtons = document.querySelectorAll('.read-more-btn');

        readMoreButtons.forEach(button => {
            button.addEventListener('click', function() {
                const productId = button.getAttribute('data-product-id');
                const shortDescription = document.getElementById(`short-description-${productId}`);
                const fullDescription = document.getElementById(`full-description-${productId}`);

                // Toggle visibility
                if (fullDescription.classList.contains('d-none')) {
                    fullDescription.classList.remove('d-none');
                    shortDescription.classList.add('d-none');
                    button.textContent = 'Read Less'; // Change button text to 'Read Less'
                } else {
                    fullDescription.classList.add('d-none');
                    shortDescription.classList.remove('d-none');
                    button.textContent = 'Read More'; // Change button text back to 'Read More'
                }
            });
        });
    });
</script>

<!-- Script for ad-to-cart checkin  -->
<script>
    $(document).ready(function() {
        var base_url = '<?php echo base_url(); ?>';

        $('.add-to-cart').click(function() {
            var product_id = $(this).attr('data-product-id');
            var quantity = $('.quantity-input').val();
            var colors = $('input[name="color[]"]:checked').map(function() {
                return $(this).val();
            }).get(); // Get selected colors
            var sizes = $('input[name="size[]"]:checked').map(function() {
                return $(this).val();
            }).get(); // Get selected sizes

            if (colors.length === 0 || sizes.length === 0) {
                alert('Please select at least one color and one size.');
                return;
            }

            $.ajax({
                url: base_url + 'add_tocart',
                type: 'get',
                data: {
                    product_id: product_id,
                    quantity: quantity,
                    color: colors, // Send all selected colors
                    size: sizes, // Send all selected sizes
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 1) {
                        window.location.href = base_url + 'checkin';
                    } else {
                        alert(response.message);
                    }
                }
            });
        });
    });
</script>

<!-- select color size and quantity script  -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Get quantity input and initialize selections
        const quantityInput = document.querySelector('.quantity-input');
        const colorOptions = document.querySelectorAll('.color-option');
        const sizeOptions = document.querySelectorAll('.size-option');

        // Function to update selections based on quantity
        const updateSelections = () => {
            const quantity = parseInt(quantityInput.value);

            // Allow up to `quantity` colors to be selected
            const colorLimit = Math.min(quantity, colorOptions.length);
            const selectedColors = Array.from(colorOptions).filter(option => option.querySelector(
                'input[type="checkbox"]').checked).length;

            // Enable/Disable color selections based on quantity
            colorOptions.forEach(option => {
                const checkbox = option.querySelector('input[type="checkbox"]');
                if (selectedColors >= colorLimit) {
                    if (!checkbox.checked) checkbox.disabled = true;
                } else {
                    checkbox.disabled = false;
                }
            });

            // Allow up to `quantity` sizes to be selected
            const sizeLimit = Math.min(quantity, sizeOptions.length);
            const selectedSizes = Array.from(sizeOptions).filter(option => option.querySelector(
                'input[type="checkbox"]').checked).length;

            // Enable/Disable size selections based on quantity
            sizeOptions.forEach(option => {
                const checkbox = option.querySelector('input[type="checkbox"]');
                if (selectedSizes >= sizeLimit) {
                    if (!checkbox.checked) checkbox.disabled = true;
                } else {
                    checkbox.disabled = false;
                }
            });
        };

        // Event listener for quantity change
        quantityInput.addEventListener('input', updateSelections);

        // Color selection
        colorOptions.forEach(option => {
            option.addEventListener('click', () => {
                // Toggle active class and checkbox selection
                const checkbox = option.querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
                option.classList.toggle('active', checkbox.checked);

                updateSelections(); // Update available selections
            });
        });

        // Size selection
        sizeOptions.forEach(option => {
            option.addEventListener('click', () => {
                // Toggle active class and checkbox selection
                const checkbox = option.querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
                option.classList.toggle('active', checkbox.checked);

                updateSelections(); // Update available selections
            });
        });

        // Initialize selections on page load
        updateSelections();
    });
</script>
<?= $this->endSection() ?>