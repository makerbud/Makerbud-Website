<?php
/**
 * Footer Template — MakerBud v2
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
$lang      = makerbud_determine_language();
$logo_url  = get_template_directory_uri() . '/assets/images/LogoWebsite7.png';
$levels_url = function_exists('pmpro_url') ? pmpro_url('levels') : home_url('/membership-levels/');
$year      = date('Y');
?>

<footer class="site-footer" role="contentinfo">
    <div class="container">
        <div class="footer-grid">

            <div>
                <img src="<?php echo esc_url($logo_url); ?>" alt="MakerBud" class="footer-brand__logo" width="130" height="36">
                <p class="footer-brand__desc" data-translate="footer_tagline"><?php echo __t('footer_tagline'); ?></p>
                <div class="footer-socials">
                    <a href="https://twitter.com/makerbud" class="footer-social" aria-label="Twitter" rel="noopener" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com/makerbud" class="footer-social" aria-label="Instagram" rel="noopener" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://facebook.com/makerbud" class="footer-social" aria-label="Facebook" rel="noopener" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://linkedin.com/company/makerbud" class="footer-social" aria-label="LinkedIn" rel="noopener" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div>
                <p class="footer-col__title" data-translate="footer_col_product"><?php echo __t('footer_col_product'); ?></p>
                <nav class="footer-col__links" aria-label="Product links">
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/features/'))); ?>" data-translate="nav_features"><?php echo __t('nav_features'); ?></a>
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url($levels_url)); ?>" data-translate="nav_pricing"><?php echo __t('nav_pricing'); ?></a>
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/help-videos/'))); ?>" data-translate="nav_help"><?php echo __t('nav_help'); ?></a>
                    <a href="https://app.makerbud.net" rel="noopener" target="_blank" data-translate="nav_dashboard"><?php echo __t('nav_dashboard'); ?></a>
                </nav>
            </div>

            <div>
                <p class="footer-col__title" data-translate="footer_col_support"><?php echo __t('footer_col_support'); ?></p>
                <nav class="footer-col__links" aria-label="Support links">
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/contact-us/'))); ?>" data-translate="nav_contact"><?php echo __t('nav_contact'); ?></a>
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/help-videos/'))); ?>" data-translate="help_center"><?php echo __t('help_center'); ?></a>
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/membership-account/'))); ?>" data-translate="footer_my_account"><?php echo __t('footer_my_account'); ?></a>
                </nav>
            </div>

            <div>
                <p class="footer-col__title" data-translate="footer_col_legal"><?php echo __t('footer_col_legal'); ?></p>
                <nav class="footer-col__links" aria-label="Legal links">
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/terms-and-conditions/'))); ?>" data-translate="terms_of_service"><?php echo __t('terms_of_service'); ?></a>
                    <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/privacy-policy/'))); ?>" data-translate="privacy_policy"><?php echo __t('privacy_policy'); ?></a>
                </nav>
            </div>

        </div>

        <div class="footer-bottom">
            <p class="footer-bottom__copy">
                &copy; <?php echo esc_html($year); ?> MakerBud. <span data-translate="footer_copyright_suffix"><?php echo __t('footer_copyright_suffix'); ?></span>
            </p>
            <div class="footer-bottom__links">
                <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/terms-and-conditions/'))); ?>" data-translate="terms_of_service"><?php echo __t('terms_of_service'); ?></a>
                <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/privacy-policy/'))); ?>" data-translate="privacy_policy"><?php echo __t('privacy_policy'); ?></a>
            </div>
        </div>
    </div>
</footer>

<script>
(function(){
    var toggle = document.getElementById('mobile-toggle');
    var menu   = document.getElementById('mobile-menu');
    var header = document.getElementById('site-header');
    if(toggle && menu){
        toggle.addEventListener('click', function(){
            var open = menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open);
            toggle.innerHTML = open ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });
    }
    if(header){
        window.addEventListener('scroll', function(){
            header.classList.toggle('scrolled', window.scrollY > 20);
        }, {passive:true});
    }
    document.querySelectorAll('.faq-item__q').forEach(function(btn){
        btn.addEventListener('click', function(){
            var item = btn.closest('.faq-item');
            item.classList.toggle('open');
        });
    });
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
