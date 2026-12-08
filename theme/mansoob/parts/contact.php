<?php
/** The request form: on the home page, and on the contact page with that page's own text beside it. */
defined( 'ABSPATH' ) || exit;
$beside = isset( $args['beside'] ) ? $args['beside'] : '';
$state  = isset( $_GET['request'] ) ? sanitize_key( $_GET['request'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
?>
<section id="contact" class="mz-section mz-contact" aria-label="طلب استشارة">
	<div class="wrap mz-contact__grid">
		<div>
			<?php if ( $beside ) : ?>
				<div class="mz-prose"><?php echo $beside; // phpcs:ignore WordPress.Security.EscapeOutput -- the page's own filtered content ?></div>
			<?php else : ?>
				<h2 class="mz-title"><?php mansoob_text( 'contact_title' ); ?></h2>
				<p class="mz-lead"><?php mansoob_text( 'contact_lead' ); ?></p>
				<ul class="mz-tips">
					<li>جهّز صورة الصك أو الكروكي إن وجدت.</li>
					<li>اذكر المدينة والحي ومساحة الأرض.</li>
					<li>لا التزام مالي قبل عرض مكتوب توافق عليه.</li>
				</ul>
			<?php endif; ?>
		</div>
		<form class="mz-form on-light" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php
			if ( 'sent' === $state ) {
				echo '<p role="status" class="notice-ok mz-wide">وصل طلبك. سنتواصل معك لتحديد الموعد.</p>';
			} elseif ( 'error' === $state ) {
				echo '<p role="alert" class="notice-error mz-wide">لم يُرسل الطلب. تأكد من الاسم والمدينة ورقم جوال يبدأ بـ05 ثم أعد المحاولة.</p>';
			}
			wp_nonce_field( 'mansoob_request', 'mansoob_nonce' );
			?>
			<input type="hidden" name="action" value="mansoob_request">
			<input type="text" name="website" class="sr-only" tabindex="-1" autocomplete="off" aria-hidden="true">
			<label>الاسم<input class="field" name="full_name" autocomplete="name" maxlength="80" required></label>
			<label>رقم الجوال<input class="field" name="mobile" type="tel" autocomplete="tel" placeholder="05XXXXXXXX" dir="ltr" maxlength="20" required></label>
			<label>نوع المشروع
				<select class="field" name="project_type" required>
					<?php foreach ( ( function_exists( 'mansoob_project_types' ) ? mansoob_project_types() : array() ) as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>المدينة<input class="field" name="city" autocomplete="address-level2" maxlength="60" required></label>
			<label class="mz-wide">ماذا تحتاج؟ (اختياري)<textarea class="field" name="message" maxlength="600" rows="4"></textarea></label>
			<p class="mz-wide"><button type="submit" class="mz-btn">أرسل الطلب</button></p>
		</form>
	</div>
</section>
