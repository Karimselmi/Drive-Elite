<!-- FOOTER -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="footer-logo">◈ DriveElite</div>
            <p>Premium car rental experience. Drive the difference.</p>
            <div class="footer-socials">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
        <div class="footer-links">
            <h4>Navigation</h4>
            <a href="index.php">Home</a>
            <a href="cars.php">Our Fleet</a>
            <a href="about.php">About Us</a>
            <a href="contact.php">Contact</a>
        </div>
        <div class="footer-links">
            <h4>Account</h4>
            <a href="login.php">Sign In</a>
            <a href="register.php">Register</a>
            <a href="profile.php">My Reservations</a>
        </div>
        <div class="footer-links">
            <h4>Contact</h4>
            <p><i class="fa fa-map-marker-alt"></i> Tunis, Tunisia</p>
            <p><i class="fa fa-phone"></i> +216 51 829 102</p>
            <p><i class="fa fa-envelope"></i> hello@driveelite.tn</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> DriveElite. All rights reserved.</p>
        <p>Built with precision & passion.</p>
    </div>
</footer>

<script src="/assets/js/script.js"></script>
<?= $extraJs ?? '' ?>
</body>
</html>