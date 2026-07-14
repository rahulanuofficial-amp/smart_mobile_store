<footer class="footer">

<div class="container">

<div class="footer-top">

<div class="footer-brand">

<img
src="<?= baseUrl('assets/images/logo.png') ?>"
alt="Smart Mobile Store"
class="footer-logo"
>

<h3>Smart Mobile Store</h3>

<p>
Buy the latest smartphones with the best deals,
secure payments and fast delivery across India.
</p>

</div>

<div class="footer-links">

<h4>Quick Links</h4>

<ul>

<li><a href="<?= baseUrl('index.php') ?>">🏠 Home</a></li>

<li><a href="<?= baseUrl('cart.php') ?>">🛒 Cart</a></li>

<li><a href="<?= baseUrl('profile.php') ?>">👤 Profile</a></li>

<li><a href="<?= baseUrl('contact.php') ?>">📞 Contact</a></li>

<li><a href="<?= baseUrl('track-order.php') ?>">📦 Track Order</a></li>

<li><a href="<?= baseUrl('faq.php') ?>">❓ FAQ</a></li>

</ul>

</div>

<div class="footer-links">

<h4>Customer Support</h4>

<ul class="support-links">

<li>

<a href="<?= baseUrl('delivery.php') ?>">

<img
src="<?= baseUrl('assets/images/icons/delivery.png') ?>"
class="footer-icon"
alt="Delivery">

<span>Free Delivery</span>

</a>

</li>

<li>

<a href="<?= baseUrl('payment.php') ?>">

<img
src="<?= baseUrl('assets/images/icons/payment.png') ?>"
class="footer-icon"
alt="Payment">

<span>Secure Payment</span>

</a>

</li>

<li>

<a href="<?= baseUrl('return.php') ?>">

<img
src="<?= baseUrl('assets/images/icons/return.png') ?>"
class="footer-icon"
alt="Return">

<span>7 Days Replacement</span>

</a>

</li>

<li>

<a href="#" id="openAI">

<img
src="<?= baseUrl('assets/images/icons/ai.png') ?>"
class="footer-icon"
alt="AI Assistant">

<span>AI Assistant</span>

</a>

</li>

</ul>

</div>

</div>

<div class="footer-bottom">

<p>

© <?= date("Y") ?> Smart Mobile Store. All Rights Reserved.

</p>

</div>

</div>

</footer>

<div class="ai-chat">

<button id="aiButton">

<img
src="<?= baseUrl('assets/images/ai-assistant.png') ?>"
alt="AI Assistant">

</button>

<div class="ai-box" id="aiBox">

<div class="ai-header">

 Smart AI Assistant

</div>

<div class="ai-messages" id="aiMessages">

<div class="ai-message">

👋 Hello! Welcome to <strong>Smart Mobile Store</strong>.

<br><br>

I can help you with:

<br><br>

📱 Mobile Information<br>
💰 Prices & Offers<br>
📦 Order Tracking<br>
🚚 Delivery Details<br>
💳 Payment Methods<br>
🔄 Return & Replacement<br>
🎧 Customer Support

</div>

</div>

<div class="ai-input">

<input
type="text"
id="aiMessage"
placeholder="Ask anything about mobiles...">

<button
type="button"
id="sendAI">

Send

</button>

</div>

</div>

</div>

<script src="<?= baseUrl('assets/js/script.js') ?>"></script>

</body>

</html>