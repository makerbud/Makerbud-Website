<?php
/**
 * Template Name: Privacy Policy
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
                <span data-translate="privacy_policy"><?php echo __t('privacy_policy'); ?></span>
            </div>
            <h1 class="page-banner__title" data-translate="privacy_policy"><?php echo __t('privacy_policy'); ?></h1>
            <p class="page-banner__subtitle" style="font-size:.9rem;opacity:.75;">
                <?php echo $lang==='es' ? 'Última actualización: Enero 2025' : 'Last updated: January 2025'; ?>
            </p>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container--narrow">
        <div class="content-shell">
            <div class="page-content">
                <?php if ($lang === 'es') : ?>
                <h2>1. Información que Recopilamos</h2>
                    <p>Recopilamos información que nos proporcionas directamente al crear una cuenta, incluyendo tu nombre, dirección de correo electrónico, información de contacto opcional, y datos de facturación si te suscribes a un plan de pago.</p>
                    <h2>2. Cómo Usamos Tu Información</h2>
                    <p>Utilizamos tu información para proporcionar, mantener y mejorar nuestros servicios, procesar transacciones y pagos, comunicarnos contigo sobre tu cuenta, y enviar notificaciones importantes.</p>
                    <h2>3. Compartir de Datos</h2>
                    <p>No vendemos tus datos personales. No compartimos tu información con terceros para fines de marketing. Solo compartimos tu información con proveedores de servicios necesarios para operar nuestra plataforma (como procesadores de pagos) bajo estrictos acuerdos de confidencialidad. También podemos divulgar información cuando sea requerido por ley.</p>
                    <h2>4. Seguridad de Datos</h2>
                    <p>Implementamos medidas de seguridad técnicas y organizativas para proteger tu información contra acceso no autorizado, alteración o destrucción. Utilizamos encriptación SSL/TLS para todas las transmisiones de datos, cifrado de bases de datos, y controles de acceso restringidos. Realizamos auditorías de seguridad regulares para mantener la protección de tu información.</p>
                    <h2>5. Retención de Datos</h2>
                    <p>Conservamos tus datos personales solo mientras sea necesario para proporcionar nuestros servicios y cumplir con nuestras obligaciones legales. Después de cancelar tu membresía, puedes solicitar que tus datos se envíen en formato de tabla si lo necesitas. 45 días después de la cancelación de la membresía, todos los datos personales se eliminarán permanentemente de nuestros servidores, excepto lo requerido por ley.</p>
                    <h2>6. Tus Derechos (GDPR/CCPA)</h2>
                    <p>Según el GDPR, tienes derecho a acceder, corregir, eliminar, restringir el procesamiento, y portar tus datos personales. También tienes derecho a objetar al procesamiento y retirar tu consentimiento. Según la CCPA, tienes derecho a saber qué datos recopilamos, solicitar eliminación, y optar por no vender tus datos (aunque no vendemos datos). Puedes ejercer estos derechos a través de tu cuenta de usuario o contactándonos directamente.</p>
                    <h2>7. Cookies y Tecnologías Similares</h2>
                    <p>Utilizamos cookies y tecnologías similares para mejorar tu experiencia y recordar tus preferencias. Puedes configurar tu navegador para rechazar cookies, pero esto puede afectar la funcionalidad del sitio. Utilizamos cookies esenciales para el funcionamiento del sitio y cookies de funcionalidad para recordar tus preferencias.</p>
                    <h2>8. Transferencias Internacionales</h2>
                    <p>Tu información puede ser transferida y procesada en países diferentes del tuyo. Aseguramos que cualquier transferencia internacional cumpla con las leyes de protección de datos aplicables y se realice con las salvaguardas adecuadas para proteger tus derechos.</p>
                    <h2>9. Cambios a Esta Política</h2>
                    <p>Nos reservamos el derecho de modificar esta política de privacidad en cualquier momento. Te notificaremos sobre cambios significativos mediante email o un aviso destacado en la plataforma al menos 30 días antes de que los cambios entren en vigencia. El uso continuado de la plataforma después de dichos cambios constituye tu aceptación de la política actualizada.</p>
                    <h2>10. Contacto</h2>
                    <p>Para preguntas sobre esta política de privacidad, ejercer tus derechos de datos, o reportar una violación de seguridad, contáctanos en <a href="mailto:support@makerbud.net">support@makerbud.net</a>. Responderemos a tu solicitud dentro de los 30 días de recepción.</p>
                    <?php else : ?>
                    <h2>1. Information We Collect</h2>
                    <p>We collect information you provide directly when creating an account, including your name, email address, optional contact information, and billing data if you subscribe to a paid plan.</p>
                    <h2>2. How We Use Your Information</h2>
                    <p>We use your information to provide, maintain, and improve our services, process transactions and payments, communicate with you about your account, and send important notifications.</p>
                    <h2>3. Data Sharing</h2>
                    <p>We do not sell your personal data. We do not share your information with third parties for marketing purposes. We only share your information with service providers necessary to operate our platform (such as payment processors) under strict confidentiality agreements. We may also disclose information when required by law.</p>
                    <h2>4. Data Security</h2>
                    <p>We implement technical and organizational security measures to protect your information against unauthorized access, alteration, or destruction. We use SSL/TLS encryption for all data transmissions, database encryption, and restricted access controls. We conduct regular security audits to maintain the protection of your information.</p>
                    <h2>5. Data Retention</h2>
                    <p>We retain your personal data only as long as necessary to provide our services and comply with our legal obligations. After cancelling your membership, you may request your data to be sent in table format if needed. 45 days after membership cancellation, all personal data will be permanently removed from our servers, except as required by law.</p>
                    <h2>6. Your Rights (GDPR/CCPA)</h2>
                    <p>Under GDPR, you have the right to access, correct, delete, restrict processing, and port your personal data. You also have the right to object to processing and withdraw consent. Under CCPA, you have the right to know what data we collect, request deletion, and opt-out of data sales (though we do not sell data). You can exercise these rights through your user account or by contacting us directly.</p>
                    <h2>7. Cookies and Similar Technologies</h2>
                    <p>We use cookies and similar technologies to improve your experience and remember your preferences. You can configure your browser to reject cookies, but this may affect site functionality. We use essential cookies for site operation and functionality cookies to remember your preferences.</p>
                    <h2>8. International Transfers</h2>
                    <p>Your information may be transferred to and processed in countries other than your own. We ensure that any international transfer complies with applicable data protection laws and is conducted with adequate safeguards to protect your rights.</p>
                    <h2>9. Changes to This Policy</h2>
                    <p>We reserve the right to modify this privacy policy at any time. We will notify you of significant changes via email or a prominent notice on the platform at least 30 days before the changes take effect. Continued use of the platform after such changes constitutes your acceptance of the updated policy.</p>
                    <h2>10. Contact</h2>
                    <p>For questions about this privacy policy, to exercise your data rights, or to report a security breach, contact us at <a href="mailto:support@makerbud.net">support@makerbud.net</a>. We will respond to your request within 30 days of receipt.</p>
                    <?php endif; ?>
                </div>
        </div>
    </div>
</div>

</main>
<?php get_footer(); ?>
