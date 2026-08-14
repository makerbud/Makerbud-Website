<?php
/**
 * Template Name: Contact Page
 * @package MakerBud
 */
if (!defined('ABSPATH')) { exit; }
get_header();
$lang = makerbud_determine_language();
?>
<main id="main-content">

<div class="page-banner">
    <div class="container">
        <div class="page-banner__inner">
            <div class="page-banner__breadcrumb">
                <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/'))); ?>" data-translate="nav_home"><?php echo __t('nav_home'); ?></a>
                <i class="fas fa-chevron-right" style="font-size:.7rem;"></i>
                <span data-translate="nav_contact"><?php echo __t('nav_contact'); ?></span>
            </div>
            <h1 class="page-banner__title" data-translate="contact_title"><?php echo __t('contact_title'); ?></h1>
            <p class="page-banner__subtitle" data-translate="contact_subtitle"><?php echo __t('contact_subtitle'); ?></p>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div class="contact-grid">

            <div class="contact-info">
                <div class="content-shell" style="padding:28px 26px;">
                    <h2 style="font-size:1.2rem;margin-bottom:20px;" data-translate="contact_info_title"><?php echo __t('contact_info_title'); ?></h2>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <p class="contact-info-label"><?php echo $lang==='es' ? 'Correo' : 'Email'; ?></p>
                            <p class="contact-info-value"><a href="mailto:support@makerbud.net">support@makerbud.net</a></p>
                        </div>
                    </div>
                    <div class="contact-info-item" style="margin-top:16px;">
                        <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <p class="contact-info-label" data-translate="contact_response_time"><?php echo __t('contact_response_time'); ?></p>
                            <p class="contact-info-value" data-translate="contact_response_value"><?php echo __t('contact_response_value'); ?></p>
                        </div>
                    </div>
                    <div class="contact-info-item" style="margin-top:16px;">
                        <div class="contact-info-icon"><i class="fas fa-globe"></i></div>
                        <div>
                            <p class="contact-info-label"><?php echo $lang==='es' ? 'Plataforma' : 'Platform'; ?></p>
                            <p class="contact-info-value"><a href="https://app.makerbud.net" target="_blank" rel="noopener">app.makerbud.net</a></p>
                        </div>
                    </div>
                    <div class="contact-info-item" style="margin-top:16px;">
                        <div class="contact-info-icon"><i class="fas fa-question-circle"></i></div>
                        <div>
                            <p class="contact-info-label"><?php echo $lang==='es' ? 'Ayuda' : 'Help'; ?></p>
                            <p class="contact-info-value">
                                <a href="<?php echo esc_url(makerbud_preserve_lang_in_url(home_url('/help-videos/'))); ?>" data-translate="help_center"><?php echo __t('help_center'); ?></a>
                            </p>
                        </div>
                    </div>
                    <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--clr-border);">
                        <p style="font-size:.82rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--clr-muted);margin-bottom:12px;">
                            <?php echo $lang==='es' ? 'Síguenos' : 'Follow Us'; ?>
                        </p>
                        <div style="display:flex;gap:10px;">
                            <a href="https://twitter.com/makerbud" class="footer-social" aria-label="Twitter" rel="noopener" target="_blank"><i class="fab fa-twitter"></i></a>
                            <a href="https://instagram.com/makerbud" class="footer-social" aria-label="Instagram" rel="noopener" target="_blank"><i class="fab fa-instagram"></i></a>
                            <a href="https://linkedin.com/company/makerbud" class="footer-social" aria-label="LinkedIn" rel="noopener" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-shell">
                <?php
                if (function_exists('wpforms_display')) {
                    echo do_shortcode('[wpforms id="contact"]');
                } else {
                    $form_sent = false;
                    $form_error = '';
                    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

                    // --- Rate limiting: max 3 submissions per IP per hour ---
                    $rate_limit_file = sys_get_temp_dir() . '/mb_contact_rate_' . md5($ip);
                    $rate_count = 0;
                    if (file_exists($rate_limit_file)) {
                        $data = json_decode(file_get_contents($rate_limit_file), true);
                        if ($data && (time() - $data['start'] < 3600)) {
                            $rate_count = $data['count'];
                        }
                    }

                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mb_contact_nonce'])) {
                        // --- Honeypot check: if hidden field is filled, it's a bot ---
                        $honeypot = sanitize_text_field($_POST['mb_website'] ?? '');
                        if (!empty($honeypot)) {
                            // Bot caught - pretend success but don't send anything
                            $form_sent = true;
                        } elseif ($rate_count >= 3) {
                            $form_error = $lang === 'es' ? 'Demasiados envíos. Inténtalo más tarde.' : 'Too many submissions. Please try again later.';
                        } elseif (wp_verify_nonce(sanitize_text_field($_POST['mb_contact_nonce']), 'mb_contact_form')) {
                            $to      = 'support@makerbud.net';
                            $subject = sanitize_text_field($_POST['mb_subject'] ?? 'MakerBud Contact Form');
                            $name    = sanitize_text_field($_POST['mb_name'] ?? '');
                            $email   = sanitize_email($_POST['mb_email'] ?? '');
                            $msg     = sanitize_textarea_field($_POST['mb_message'] ?? '');

                            // --- Content spam filtering ---
                            $spam_keywords = ['casino', 'viagra', 'cialis', 'seo service', 'backlink', 'link building',
                                'cryptocurrency', 'bitcoin', 'investment', 'loan', 'lottery', 'winner', 'prize',
                                'porn', 'adult', 'escort', 'dating', 'gambling'];
                            $content_lower = strtolower($name . ' ' . $subject . ' ' . $msg);
                            $is_spam = false;
                            foreach ($spam_keywords as $kw) {
                                if (strpos($content_lower, $kw) !== false) {
                                    $is_spam = true;
                                    break;
                                }
                            }
                            // Check for gibberish: high ratio of random characters
                            if (!$is_spam && preg_match('/[bcdfghjklmnpqrstvwxyz]{8,}/i', $msg)) {
                                $is_spam = true;
                            }
                            // Check for URLs in message (common in spam)
                            if (!$is_spam && preg_match_all('/https?:\/\//i', $msg) > 2) {
                                $is_spam = true;
                            }

                            if ($is_spam) {
                                // Log silently, pretend success to confuse bots
                                error_log("[Contact Form Spam Blocked] IP: $ip, Name: $name, Email: $email");
                                $form_sent = true;
                            } elseif ($name && $email && $msg && wp_mail($to, $subject, "Name: $name\nEmail: $email\n\nMessage:\n$msg", array('Content-Type: text/plain; charset=UTF-8', "Reply-To: $name <$email>"))) {
                                $form_sent = true;
                                // Increment rate counter
                                file_put_contents($rate_limit_file, json_encode(['start' => time(), 'count' => $rate_count + 1]));
                            } else {
                                $form_error = $lang === 'es' ? 'Error al enviar. Inténtalo de nuevo.' : 'Failed to send. Please try again.';
                            }
                        }
                    }
                    if ($form_sent) : ?>
                        <div class="pmpro_success" style="margin:0;">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $lang==='es' ? '¡Mensaje enviado! Te responderemos pronto.' : 'Message sent! We\'ll get back to you soon.'; ?>
                        </div>
                    <?php elseif ($form_error) : ?>
                        <div class="pmpro_error"><i class="fas fa-exclamation-circle"></i> <?php echo esc_html($form_error); ?></div>
                    <?php endif; ?>
                    <form method="post" action="<?php echo esc_url(add_query_arg('lang', $lang, $_SERVER['REQUEST_URI'])); ?>" novalidate>
                        <?php wp_nonce_field('mb_contact_form', 'mb_contact_nonce'); ?>
                        <!-- Honeypot field: hidden from humans, bots fill it automatically -->
                        <div style="position:absolute;left:-9999px;top:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                            <label>Website (leave empty)<input type="text" name="mb_website" tabindex="-1" autocomplete="off"></label>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="mb_name" data-translate="contact_name"><?php echo __t('contact_name'); ?></label>
                                <input type="text" id="mb_name" name="mb_name" class="form-control" required placeholder="<?php echo esc_attr($lang==='es'?'Tu nombre':'Your name'); ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="mb_email" data-translate="contact_email_field"><?php echo __t('contact_email_field'); ?></label>
                                <input type="email" id="mb_email" name="mb_email" class="form-control" required placeholder="you@email.com">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="mb_subject" data-translate="contact_subject"><?php echo __t('contact_subject'); ?></label>
                            <input type="text" id="mb_subject" name="mb_subject" class="form-control" placeholder="<?php echo esc_attr($lang==='es'?'¿En qué podemos ayudarte?':'How can we help?'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="mb_message" data-translate="contact_message"><?php echo __t('contact_message'); ?></label>
                            <textarea id="mb_message" name="mb_message" class="form-control" rows="6" required placeholder="<?php echo esc_attr($lang==='es'?'Cuéntanos sobre tu proyecto o pregunta...':'Tell us about your project or question...'); ?>"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" data-translate="contact_send">
                            <i class="fas fa-paper-plane"></i> <?php echo __t('contact_send'); ?>
                        </button>
                    </form>
                <?php } ?>
            </div>

        </div>
    </div>
</div>

</main>
<?php get_footer(); ?>
