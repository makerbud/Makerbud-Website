<?php
/**
 * Template Name: Terms & Conditions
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
                <span data-translate="terms_of_service"><?php echo __t('terms_of_service'); ?></span>
            </div>
            <h1 class="page-banner__title" data-translate="terms_of_service"><?php echo __t('terms_of_service'); ?></h1>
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
                <h2>1. Aceptación de los Términos</h2>
                    <p>Al acceder y usar MakerBud, aceptas estos Términos del Servicio. Si no estás de acuerdo con alguno de estos términos, no debes usar el servicio.</p>
                    <h2>2. Descripción del Servicio</h2>
                    <p>MakerBud es una plataforma de gestión empresarial en línea diseñada para fabricantes y creadores. Proporciona herramientas para gestión de clientes, proyectos, finanzas, inventario de materiales y máquinas.</p>
                    <h2>3. Cuentas de Usuario</h2>
                    <p>Para usar MakerBud, debes crear una cuenta. Eres responsable de mantener la confidencialidad de tus credenciales y de todas las actividades que ocurran bajo tu cuenta.</p>
                    <h2>4. Planes y Facturación</h2>
                    <p>MakerBud ofrece planes de suscripción gratuitos y de pago. Los cargos por planes de pago se facturan mensualmente. Puedes cancelar tu suscripción en cualquier momento desde la página de tu cuenta.</p>
                    <h2>5. Privacidad de los Datos</h2>
                    <p>Tus datos son tuyos. No vendemos ni compartimos tu información personal con terceros para fines de marketing. Todos los documentos están debidamente cifrados para garantizar su seguridad.</p>
                    <h2>6. Cancelación de Membresía</h2>
                    <p>Todas las membresías pueden cancelarse en cualquier momento. No hay contratos a largo plazo ni penalizaciones por cancelación.</p>
                    <h2>7. Retención de Datos</h2>
                    <p>Después de cancelar tu membresía, puedes solicitar que tus datos se envíen en formato de tabla si lo necesitas. 45 días después de la cancelación de la membresía, todos los datos se eliminarán de nuestros servidores.</p>
                    <h2>8. Limitación de Responsabilidad</h2>
                    <p>MakerBud se proporciona "tal cual". No somos responsables de ningún daño indirecto, incidental o consecuente derivado del uso del servicio.</p>
                    <h2>9. Modificaciones</h2>
                    <p>Nos reservamos el derecho de modificar estos términos en cualquier momento. Te notificaremos sobre cambios significativos mediante email o un aviso en la plataforma.</p>
                    <h2>10. Contacto</h2>
                    <p>Para preguntas sobre estos términos, contáctanos en <a href="mailto:support@makerbud.net">support@makerbud.net</a>.</p>
                    <?php else : ?>
                    <h2>1. Acceptance of Terms</h2>
                    <p>By accessing and using MakerBud, you accept these Terms of Service. If you do not agree with any of these terms, you must not use the service.</p>
                    <h2>2. Description of Service</h2>
                    <p>MakerBud is an online business management platform designed for makers and fabricators. It provides tools for client management, project management, finance, materials inventory, and machine management.</p>
                    <h2>3. User Accounts</h2>
                    <p>To use MakerBud, you must create an account. You are responsible for maintaining the confidentiality of your credentials and for all activities occurring under your account.</p>
                    <h2>4. Plans and Billing</h2>
                    <p>MakerBud offers free and paid subscription plans. Charges for paid plans are billed monthly. You may cancel your subscription at any time from your account page.</p>
                    <h2>5. Data Privacy</h2>
                    <p>Your data is yours. We do not sell or share your personal information with third parties for marketing purposes. All documents are properly encrypted to ensure security.</p>
                    <h2>6. Membership Cancellation</h2>
                    <p>All memberships can be cancelled at any time. There are no long-term contracts or cancellation penalties.</p>
                    <h2>7. Data Retention</h2>
                    <p>After cancelling your membership, you may request your data to be sent in table format if needed. 45 days after membership cancellation, all data will be removed from our servers.</p>
                    <h2>8. Limitation of Liability</h2>
                    <p>MakerBud is provided "as is." We are not liable for any indirect, incidental, or consequential damages arising from use of the service.</p>
                    <h2>9. Modifications</h2>
                    <p>We reserve the right to modify these terms at any time. We will notify you of significant changes via email or a notice on the platform.</p>
                    <h2>10. Contact</h2>
                    <p>For questions about these terms, contact us at <a href="mailto:support@makerbud.net">support@makerbud.net</a>.</p>
                    <?php endif; ?>
                </div>
        </div>
    </div>
</div>

</main>
<?php get_footer(); ?>
