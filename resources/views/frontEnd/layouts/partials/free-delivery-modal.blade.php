{{-- 🚚 ১০০০ টাকার শর্ত: ফ্রি ডেলিভারি পপ-আপ মোডাল (Free Delivery Condition Modal) --}}
<div id="freeDeliveryModal" class="fd-modal-backdrop" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="fdModalTitle">
    <div class="fd-modal-dialog">
        {{-- বন্ধ করার বাটন --}}
        <button type="button" class="fd-modal-close" onclick="closeFreeDeliveryModal()" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>

        {{-- হেডার --}}
        <div class="fd-modal-header text-center">
            <div class="fd-modal-icon-badge">
                <i class="fa-solid fa-check"></i>
            </div>
            <h4 class="fd-modal-title" id="fdModalTitle">পণ্যটি সফলভাবে কার্টে যোগ হয়েছে!</h4>
        </div>

        {{-- যোগ করা প্রোডাক্টের স্ন্যাপশট (যদি তথ্য থাকে) --}}
        <div class="fd-product-snippet" id="fdProductSnippet" style="display: none;">
            <div class="fd-product-img-wrap">
                <img src="" id="fdProductImage" alt="Product" />
            </div>
            <div class="fd-product-info">
                <h5 id="fdProductName"></h5>
                <p class="fd-product-price" id="fdProductPrice"></p>
            </div>
        </div>

        {{-- 🎯 ১,০০০ টাকা ফ্রি ডেলিভারি কন্ডিশন কার্ড --}}
        <div class="fd-offer-card" id="fdOfferCard">
            <div class="fd-offer-msg" id="fdOfferMsg">
                {{-- ডাইনামিক মেসেজ ইনজেক্ট হবে --}}
            </div>

            {{-- প্রোগ্রেস বার --}}
            <div class="fd-progress-wrapper">
                <div class="fd-progress-track">
                    <div class="fd-progress-fill" id="fdProgressFill" style="width: 0%;">
                        <span class="fd-progress-truck">
                            <i class="fa-solid fa-truck-fast"></i>
                        </span>
                    </div>
                </div>
                <div class="fd-progress-meta">
                    <span id="fdSubtotalDisplay">কার্ট: ৳ ০</span>
                    <span class="fd-target-badge"><i class="fa-solid fa-gift me-1"></i> ১,০০০ টাকায় ফ্রি ডেলিভারি</span>
                </div>
            </div>
        </div>

        {{-- কার্ট সামারি কাউন্টার --}}
        <div class="fd-summary-row">
            <div class="fd-summary-col">
                <span class="fd-summary-label">কার্ট আইটেম</span>
                <span class="fd-summary-value" id="fdModalCartCount">১ টি</span>
            </div>
            <div class="fd-summary-col">
                <span class="fd-summary-label">ডেলিভারি চার্জ</span>
                <span class="fd-summary-value" id="fdModalShippingStatus">১,০০০ টাকায় ফ্রি</span>
            </div>
            <div class="fd-summary-col">
                <span class="fd-summary-label">সাবটোটাল</span>
                <span class="fd-summary-value" id="fdModalSubtotal">৳ ০</span>
            </div>
        </div>

        {{-- অ্যাকশন বাটনসমূহ --}}
        <div class="fd-modal-footer">
            <button type="button" class="fd-btn-continue" onclick="closeFreeDeliveryModal()">
                <i class="fa-solid fa-cart-plus me-1"></i> আরও কেনাকাটা করুন
            </button>
            <a href="{{ route('customer.checkout') }}" class="fd-btn-checkout">
                অর্ডার করতে চেকআউট করুন <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<style>
/* ==========================================================================
   Free Delivery Condition Modal Styling
   ========================================================================== */
.fd-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 999999;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    box-sizing: border-box;
}

.fd-modal-dialog {
    position: relative;
    width: 100%;
    max-width: 480px;
    background: #ffffff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(0, 0, 0, 0.05);
    font-family: "Potro Sans Bangla", "Inter", -apple-system, sans-serif;
    color: #0f172a;
    box-sizing: border-box;
    animation: fdModalFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes fdModalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.92) translateY(12px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.fd-modal-close {
    position: absolute;
    top: 14px;
    right: 14px;
    width: 34px;
    height: 34px;
    background: #f1f5f9;
    border: none;
    border-radius: 50%;
    color: #64748b;
    font-size: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    z-index: 10;
}
.fd-modal-close:hover {
    background: #e2e8f0;
    color: #0f172a;
    transform: rotate(90deg);
}

.fd-modal-header {
    text-align: center;
    margin-bottom: 16px;
}

.fd-modal-icon-badge {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: #dcfce7;
    color: #16a34a;
    font-size: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    box-shadow: 0 0 0 6px #f0fdf4;
}

.fd-modal-title {
    font-size: 19px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

/* Product Snippet */
.fd-product-snippet {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 14px;
    margin-bottom: 16px;
}
.fd-product-img-wrap {
    width: 48px;
    height: 48px;
    border-radius: 6px;
    overflow: hidden;
    background: #fff;
    flex-shrink: 0;
    border: 1px solid #e2e8f0;
}
.fd-product-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.fd-product-info {
    flex: 1;
    min-width: 0;
}
.fd-product-info h5 {
    font-size: 13.5px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 2px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.fd-product-price {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

/* Offer Card & Progress */
.fd-offer-card {
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    border: 1.5px solid #fde68a;
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 16px;
}
.fd-offer-card.fd-unlocked-card {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    border-color: #86efac;
}

.fd-offer-msg {
    margin-bottom: 12px;
}
.fd-msg-progress {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: #b45309;
    font-size: 14px;
    line-height: 1.45;
}
.fd-msg-progress i {
    font-size: 18px;
    margin-top: 2px;
    color: #d97706;
}
.fd-msg-success {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    color: #15803d;
    font-size: 14px;
    line-height: 1.45;
}
.fd-msg-success i {
    font-size: 18px;
    margin-top: 2px;
    color: #16a34a;
}

.fd-progress-wrapper {
    width: 100%;
}
.fd-progress-track {
    width: 100%;
    height: 10px;
    background: #e2e8f0;
    border-radius: 999px;
    overflow: visible;
    position: relative;
}
.fd-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #f59e0b 0%, #10b981 100%);
    border-radius: 999px;
    transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
}
.fd-progress-fill.fd-unlocked {
    background: #10b981;
}
.fd-progress-truck {
    position: absolute;
    right: -10px;
    top: 50%;
    transform: translateY(-50%);
    width: 22px;
    height: 22px;
    background: #0f172a;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.fd-progress-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 8px;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
}
.fd-target-badge {
    color: #15803d;
    font-weight: 700;
}

/* Summary Row */
.fd-summary-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 12px;
    margin-bottom: 20px;
    text-align: center;
}
.fd-summary-col {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.fd-summary-label {
    font-size: 11.5px;
    color: #64748b;
}
.fd-summary-value {
    font-size: 13.5px;
    font-weight: 700;
    color: #0f172a;
}

/* Modal Actions */
.fd-modal-footer {
    display: flex;
    gap: 10px;
}
.fd-btn-continue {
    flex: 1;
    background: #f1f5f9;
    color: #1e293b;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 12px 14px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    font-family: inherit;
}
.fd-btn-continue:hover {
    background: #e2e8f0;
    color: #0f172a;
}

.fd-btn-checkout {
    flex: 1.2;
    background: #000000;
    color: #ffffff !important;
    border: none;
    border-radius: 8px;
    padding: 12px 14px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    text-align: center;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    font-family: inherit;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}
.fd-btn-checkout:hover {
    background: #222222;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
}

@media (max-width: 480px) {
    .fd-modal-dialog {
        padding: 18px 14px;
    }
    .fd-modal-title {
        font-size: 17px;
    }
    .fd-modal-footer {
        flex-direction: column;
    }
    .fd-btn-continue,
    .fd-btn-checkout {
        width: 100%;
        padding: 11px;
    }
}
</style>

<script>
/**
 * 🎯 ১০০০ টাকার শর্ত: ফ্রি ডেলিভারি পপ-আপ মোডাল প্রদর্শন
 */
function showFreeDeliveryModal(data) {
    if (!data) return;

    var subtotal = parseFloat(data.subtotal || 0);
    var threshold = parseFloat(data.free_delivery_threshold || 1000);
    var remaining = Math.max(0, threshold - subtotal);
    var isFree = subtotal >= threshold;
    var percent = Math.min(100, Math.round((subtotal / threshold) * 100));

    // প্রোডাক্ট স্ন্যাপশট
    if (data.product_name) {
        $('#fdProductName').text(data.product_name);
        if (data.product_image) {
            $('#fdProductImage').attr('src', data.product_image);
        }
        var priceText = '৳ ' + Number(data.price || 0).toLocaleString();
        if (data.qty && data.qty > 1) {
            priceText += ' × ' + data.qty;
        }
        $('#fdProductPrice').text(priceText);
        $('#fdProductSnippet').show();
    } else {
        $('#fdProductSnippet').hide();
    }

    // ফ্রি ডেলিভারি অফার কার্ড মেসেজ ও স্টাইল
    var $offerCard = $('#fdOfferCard');
    var $progressFill = $('#fdProgressFill');

    if (isFree) {
        $offerCard.addClass('fd-unlocked-card');
        $('#fdOfferMsg').html(
            '<div class="fd-msg-success">' +
                '<i class="fa-solid fa-gift"></i>' +
                '<div>' +
                    '<strong>🎉 অভিনন্দন!</strong> আপনি <strong>১,০০০ টাকার শর্ত পূরণ করেছেন</strong> এবং <strong>ডেলিভারি চার্জ একদম ফ্রি</strong> পাচ্ছেন!' +
                '</div>' +
            '</div>'
        );
        $progressFill.css('width', '100%').addClass('fd-unlocked');
        $('#fdModalShippingStatus').html('<span style="color: #16a34a; font-weight: 700;">৳০ (ফ্রি!)</span>');
    } else {
        $offerCard.removeClass('fd-unlocked-card');
        $('#fdOfferMsg').html(
            '<div class="fd-msg-progress">' +
                '<i class="fa-solid fa-truck-fast"></i>' +
                '<div>' +
                    'বাকি <strong>৳ ' + Number(remaining).toLocaleString() + '</strong> টাকার প্রোডাক্ট কিনলে <strong>ডেলিভারি চার্জ ফ্রি!</strong>' +
                '</div>' +
            '</div>'
        );
        $progressFill.css('width', Math.max(8, percent) + '%').removeClass('fd-unlocked');
        $('#fdModalShippingStatus').html('<span style="color: #64748b;">১,০০০ টাকায় ফ্রি</span>');
    }

    $('#fdSubtotalDisplay').text('কার্ট: ৳ ' + Number(subtotal).toLocaleString());
    $('#fdModalSubtotal').text('৳ ' + Number(subtotal).toLocaleString());
    $('#fdModalCartCount').text((data.cart_count || 1) + ' টি');

    // মোডাল প্রদর্শন
    var $modal = $('#freeDeliveryModal');
    $modal.stop(true, true).fadeIn(200);
    $('body').css('overflow', 'hidden');
}

/**
 * মোডাল বন্ধ করা (ইউজার কারেন্ট পেজে থেকে যাবে)
 */
function closeFreeDeliveryModal() {
    $('#freeDeliveryModal').stop(true, true).fadeOut(200);
    $('body').css('overflow', '');
}

// ব্যাকড্রপ ক্লিকে বন্ধ
$(document).on('click', '#freeDeliveryModal', function(e) {
    if (e.target === this) {
        closeFreeDeliveryModal();
    }
});

// ESC কিতে বন্ধ
$(document).on('keydown', function(e) {
    if (e.key === 'Escape' && $('#freeDeliveryModal').is(':visible')) {
        closeFreeDeliveryModal();
    }
});

@if(session('cart_added_popup'))
document.addEventListener("DOMContentLoaded", function() {
    showFreeDeliveryModal(@json(session('cart_added_popup')));
});
@endif
</script>
