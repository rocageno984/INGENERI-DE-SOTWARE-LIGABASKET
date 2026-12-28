</main> <!-- end content -->

<footer class="footer">
    <div class="footer-content">
        <div class="footer-info">
            <h3>LIGA<span>PRO</span></h3>
            <p>La plataforma definitiva para la gestión de ligas de básquetbol.</p>
        </div>
        <div class="footer-links">
            <h4>Enlaces Rápidos</h4>
            <ul>
                <li><a href="#">Reglamento</a></li>
                <li><a href="#">Soporte</a></li>
                <li><a href="#">Contacto</a></li>
            </ul>
        </div>
        <div class="footer-social">
            <h4>Síguenos</h4>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Liga de Básquetbol Pro. Todos los derechos reservados.</p>
    </div>
</footer>
</div> <!-- end app-container -->

<?php flash('access_denied'); ?>
<?php flash('auth_message'); ?>
<script src="<?php echo URL_BASE; ?>js/main.js"></script>
</body>
</html>
