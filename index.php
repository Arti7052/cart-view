<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Rent Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container my-4">
        <div class="card p-4 cart-card">
            <div class="cart-header">
                <h2 class="title">Rent Cart</h2>
                <span class="item-count">1 Item</span>
            </div>

            <h4 class="clr choose-plan">Choose a payment plan</h4>
            <p class="text-muted">Switch & compare payment plans for all products in one go</p>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="payment-btn active" data-plan="monthly-security">
                        <strong class="clr">Pay Monthly</strong><br>
                        <small>(With Security)</small><br>
                        <a href="#">Know More</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="payment-btn" data-plan="monthly-no-security">
                        <strong class="clr">Pay Monthly</strong><br>
                        <small>(No Cost EMI + No Security Deposit)</small><br>
                        <a href="#">Know More</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="payment-btn" data-plan="upfront">
                        <strong class="clr">Pay Upfront</strong><br>
                        <small>(No Security Deposit)</small><br>
                        <a href="#">Know More</a>
                    </div>
                </div>
            </div>

            <div class="product-card d-flex align-items-center">
                <img src="images/product.jpeg" class="me-5 rounded product-image" alt="Product">
                <div>
                    <h6 class="fw-bold">Air Purifier Small</h6>
                    <p class="mb-1 text-muted">Rental Tenure: 6 Month</p>
                    <p class="mb-1 text-muted">Start Date: Thu 14-Aug-2025</p>
                    <p class="mb-1 text-muted">Qty: 1</p>
                </div>
                <span class="item-count">:</span>
            </div>
            <div class="mt-3">
                <span class="clr">Have a coupon?
                    <span class="coupon-link" data-bs-toggle="modal" data-bs-target="#couponModal">Apply Here</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Coupon Modal -->
    <div class="modal fade" id="couponModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content p-3">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Coupon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="text" class="form-control mb-3" name="coupon_code" placeholder="Coupon Code" required>
                        <div class="border-top pt-3">
                            <h5 class="fw-bold">₹250 Off</h5>
                            <p class="mb-1"><strong>Coupon Code:</strong> FREEDOM</p>
                            <p class="mb-1">
                                🎉 Freedom Sale is here! 🇮🇳 🛒 Get ₹250 OFF on orders above ₹ 5000.
                                🪑 Rent more, 💰 save more — ⏳ don’t miss this limited-time offer!
                            </p>
                            <p class="mb-1"><strong>Coupon Validity:</strong> 2025-08-17</p>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" name="apply_coupon" class="btn btn-warning">Apply Coupon</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".payment-btn").click(function() {
                $(".payment-btn").removeClass("active");
                $(this).addClass("active");
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            let selectedPlan = "monthly-security"; // default

            // Payment method selection
            $(".payment-btn").on("click", function() {
                $(".payment-btn").removeClass("active");
                $(this).addClass("active");
                selectedPlan = $(this).data("plan");
            });

            // Coupon link click
            $(".coupon-link").on("click", function() {
                let dynamicMsg = "";

                if (selectedPlan === "monthly-security") {
                    dynamicMsg = "You are applying a coupon for Pay Monthly (With Security)";
                } else if (selectedPlan === "monthly-no-security") {
                    dynamicMsg = "You are applying a coupon for Pay Monthly (No Security)";
                } else if (selectedPlan === "upfront") {
                    dynamicMsg = "You are applying a coupon for Pay Upfront";
                }

                // Remove old alert first, then add the new one
                $("#couponModal .modal-body .alert-info").remove();
                $("#couponModal .modal-body").prepend(
                    `<div class="alert alert-info mb-3">${dynamicMsg}</div>`
                );
            });
        });
    </script>


</body>

</html>