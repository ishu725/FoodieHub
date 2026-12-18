
<?php
require_once "includes/config.php";

$page_title = "Fresh food, delivered";

$featured = $pdo->query(
    "SELECT * FROM foods
     WHERE is_available=1
     ORDER BY id DESC
     LIMIT 6"
)->fetchAll();

require "includes/header.php";
?>

<style>
/* PREMIUM ORANGE HOMEPAGE */
.fh-extra {
    padding: 55px 0;
}

.fh-extra-heading {
    margin-bottom: 25px;
}

.fh-extra-heading h2 {
    margin: 8px 0;
    font-size: 30px;
}

.fh-feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.fh-feature-card {
    background: #fffaf5;
    border: 1px solid #f2e4d8;
    border-radius: 18px;
    padding: 24px;
    transition: .25s ease;
}

.fh-feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px #d95b2518;
}

.fh-feature-icon {
    font-size: 32px;
    margin-bottom: 12px;
}

.fh-feature-card h3 {
    margin: 8px 0;
}

.fh-feature-card p {
    color: #817b75;
    line-height: 1.6;
}

.fh-favorite-btn {
    border: 1px solid #f16b35;
    background: #fff7f1;
    color: #d95120;
    border-radius: 30px;
    padding: 8px 13px;
    cursor: pointer;
    font-weight: 700;
}

.fh-favorite-btn.active {
    background: #f16b35;
    color: white;
}

.fh-quick-btn {
    display: inline-block;
    background: #f16b35;
    color: white;
    padding: 9px 16px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 700;
}

.fh-quick-btn:hover {
    background: #d95120;
    color: white;
}

.fh-offer {
    background: linear-gradient(120deg, #fff0e5, #ffe0ca);
    border: 1px dashed #f16b35;
    border-radius: 18px;
    padding: 22px;
}

.fh-coupon {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: white;
    border: 1px dashed #f16b35;
    padding: 10px 14px;
    border-radius: 10px;
    margin-top: 10px;
    font-weight: 800;
    color: #d95120;
}

.fh-coupon button {
    border: none;
    background: #f16b35;
    color: white;
    padding: 7px 12px;
    border-radius: 7px;
    cursor: pointer;
}

.fh-favorites-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.fh-favorite-item {
    background: white;
    border: 1px solid #f0ded1;
    padding: 12px 16px;
    border-radius: 12px;
}

.fh-favorite-item a {
    color: #d95120;
    font-weight: 700;
    text-decoration: none;
}

.fh-help-button {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 999;
    width: 58px;
    height: 58px;
    border: none;
    border-radius: 50%;
    background: #f16b35;
    color: white;
    font-size: 25px;
    cursor: pointer;
    box-shadow: 0 6px 20px #0003;
}

.fh-help-panel {
    display: none;
    position: fixed;
    right: 24px;
    bottom: 94px;
    z-index: 999;
    width: min(310px, calc(100vw - 40px));
    background: white;
    border: 1px solid #f0ded1;
    border-radius: 18px;
    padding: 20px;
    box-shadow: 0 12px 35px #0002;
}

.fh-help-panel.show {
    display: block;
}

.fh-help-panel h3 {
    margin-top: 0;
    color: #d95120;
}

.fh-help-panel a {
    color: #d95120;
    font-weight: 700;
}

@media(max-width:600px) {
    .fh-extra {
        padding: 35px 0;
    }

    .fh-extra-heading h2 {
        font-size: 25px;
    }

    .fh-help-button {
        right: 16px;
        bottom: 16px;
    }

    .fh-help-panel {
        right: 16px;
        bottom: 85px;
    }
}
</style>

<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">FRESH • TASTY • DELIVERED</span>

        <h1>Your cravings,<br><em>our priority.</em></h1>

        <p>
            Discover delicious meals made with care.
            Order your favourites in just a few clicks.
        </p>

        <div class="hero-actions">
            <a class="btn btn-primary" href="menu.php">Explore menu</a>
            <a class="btn btn-light" href="#popular">Popular dishes ↓</a>
        </div>

        <div class="hero-note">
            ✦ Freshly prepared · Easy ordering · Great taste
        </div>
    </div>

    <div class="hero-art">
        <div class="hero-orbit"></div>
        <div class="hero-emoji">🍔</div>
        <span class="float-tag tag-one">🍕 Fresh pizza</span>
        <span class="float-tag tag-two">🥤 Cool drinks</span>
    </div>
</section>

<!-- POPULAR FOOD -->
<section class="section" id="popular">
    <div class="section-heading">
        <div>
            <span class="eyebrow">MADE FOR YOU</span>
            <h2>Popular dishes</h2>
        </div>
        <a class="text-link" href="menu.php">View all food →</a>
    </div>

    <div class="food-grid">
        <?php foreach ($featured as $food): ?>
            <article class="food-card">

                <a class="food-image"
                   href="food-details.php?id=<?= (int)$food['id'] ?>">
                    <img
                        src="<?= e($food['image'] ?: 'assets/img/food-placeholder.svg') ?>"
                        alt="<?= e($food['name']) ?>"
                        onerror="this.src='assets/img/food-placeholder.svg'">
                </a>

                <div class="food-info">
                    <span class="food-category">
                        <?= e($food['category']) ?>
                    </span>

                    <h3><?= e($food['name']) ?></h3>

                    <p><?= e($food['description']) ?></p>

                    <div class="food-bottom">
                        <strong><?= money($food['price']) ?></strong>

                        <a class="fh-quick-btn"
                           href="food-details.php?id=<?= (int)$food['id'] ?>">
                            ⚡ Quick Order
                        </a>
                    </div>

                    <div style="margin-top:14px">
                        <button
                            type="button"
                            class="fh-favorite-btn"
                            data-id="<?= (int)$food['id'] ?>"
                            data-name="<?= e($food['name']) ?>"
                            data-url="food-details.php?id=<?= (int)$food['id'] ?>">
                            ♡ Add to Favorites
                        </button>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>

        <?php if (!$featured): ?>
            <p>No food items yet. Add sample food from the admin panel.</p>
        <?php endif; ?>
    </div>
</section>

<!-- FAVORITES -->
<section class="fh-extra section" id="favorites">
    <div class="fh-extra-heading">
        <span class="eyebrow">YOUR PERSONAL COLLECTION</span>
        <h2>❤️ My Favorites</h2>
        <p>Save the dishes you love and find them here anytime.</p>
    </div>

    <div class="fh-favorites-list" id="fhFavoritesList">
        <p>No favorites saved yet. Tap the heart on a food item!</p>
    </div>
</section>

<!-- OFFERS AND COUPONS -->
<section class="fh-extra section" id="offers">
    <div class="fh-extra-heading">
        <span class="eyebrow">SPECIAL TREATS</span>
        <h2>🎁 Offers & Coupons</h2>
    </div>

    <div class="fh-feature-grid">
        <div class="fh-offer">
            <div class="fh-feature-icon">🍕</div>
            <h3>Welcome Offer</h3>
            <p>Enjoy a special discount on your food order.</p>

            <div class="fh-coupon">
                <span>WELCOME10</span>
                <button type="button" onclick="copyCoupon('WELCOME10', this)">
                    Copy
                </button>
            </div>
        </div>

        <div class="fh-offer">
            <div class="fh-feature-icon">🍔</div>
            <h3>Foodie Special</h3>
            <p>A little extra happiness for every food lover.</p>

            <div class="fh-coupon">
                <span>FOODIE20</span>
                <button type="button" onclick="copyCoupon('FOODIE20', this)">
                    Copy
                </button>
            </div>
        </div>
    </div>

    <p style="font-size:13px;color:#817b75;margin-top:14px">
        Demo coupon codes for the project design. Checkout validation
        and discounts are not connected yet.
    </p>
</section>

<!-- QUICK ORDER -->
<section class="fh-extra section">
    <div class="fh-feature-card">
        <div class="fh-feature-icon">⚡</div>
        <h2>Too hungry to wait?</h2>
        <p>Explore our menu and choose your favourite meal.</p>
        <a href="menu.php" class="btn btn-primary">Start Quick Order →</a>
    </div>
</section>

<section class="promo-strip">
    <div>
        <span class="eyebrow">HUNGRY ALREADY?</span>
        <h2>There’s something delicious waiting.</h2>
    </div>
    <a class="btn btn-dark" href="menu.php">Order now</a>
</section>

<!-- FLOATING HELP -->
<div class="fh-help-panel" id="fhHelpPanel">
    <h3>👋 Hi, Foodie!</h3>
    <p>Need a little help?</p>
    <p><strong>How to order?</strong><br>
       Open the menu, select a dish and view its details.</p>
    <p><strong>Where are my favourites?</strong><br>
       Save a dish using the heart button and find it in My Favorites.</p>
    <a href="menu.php">Explore our menu →</a>
</div>

<button
    type="button"
    class="fh-help-button"
    id="fhHelpButton"
    aria-label="Open help"
    aria-expanded="false">
    💬
</button>

<script>
// FAVORITES - saved in this browser
(function () {
    const storageKey = "foodiehub_favorites";

    function getFavorites() {
        try {
            return JSON.parse(localStorage.getItem(storageKey)) || [];
        } catch (error) {
            return [];
        }
    }

    function saveFavorites(items) {
        localStorage.setItem(storageKey, JSON.stringify(items));
    }

    function renderFavorites() {
        const list = document.getElementById("fhFavoritesList");
        const favorites = getFavorites();

        list.innerHTML = "";

        if (favorites.length === 0) {
            list.innerHTML =
                "<p>No favorites saved yet. Tap the heart on a food item!</p>";
        }

        favorites.forEach(function (food) {
            const item = document.createElement("div");
            item.className = "fh-favorite-item";

            const link = document.createElement("a");
            link.href = food.url;
            link.textContent = "❤️ " + food.name;

            item.appendChild(link);
            list.appendChild(item);
        });

        document.querySelectorAll(".fh-favorite-btn").forEach(function (button) {
            const isSaved = favorites.some(function (food) {
                return String(food.id) === button.dataset.id;
            });

            button.classList.toggle("active", isSaved);
            button.textContent = isSaved
                ? "♥ Saved to Favorites"
                : "♡ Add to Favorites";
        });
    }

    document.querySelectorAll(".fh-favorite-btn").forEach(function (button) {
        button.addEventListener("click", function () {
            let favorites = getFavorites();

            const id = button.dataset.id;
            const exists = favorites.some(function (food) {
                return String(food.id) === id;
            });

            if (exists) {
                favorites = favorites.filter(function (food) {
                    return String(food.id) !== id;
                });
            } else {
                favorites.push({
                    id: id,
                    name: button.dataset.name,
                    url: button.dataset.url
                });
            }

            saveFavorites(favorites);
            renderFavorites();
        });
    });

    renderFavorites();
})();

// COUPON COPY
function copyCoupon(code, button) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(code).then(function () {
            button.textContent = "Copied!";
        }).catch(function () {
            button.textContent = code;
        });
    } else {
        const field = document.createElement("textarea");
        field.value = code;
        document.body.appendChild(field);
        field.select();

        try {
            document.execCommand("copy");
            button.textContent = "Copied!";
        } catch (error) {
            button.textContent = code;
        }

        field.remove();
    }
}

// FLOATING HELP
const helpButton = document.getElementById("fhHelpButton");
const helpPanel = document.getElementById("fhHelpPanel");

helpButton.addEventListener("click", function () {
    const isOpen = helpPanel.classList.toggle("show");
    helpButton.textContent = isOpen ? "✕" : "💬";
    helpButton.setAttribute("aria-expanded", String(isOpen));
});
</script>

<?php require "includes/footer.php"; ?>
