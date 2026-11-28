<?php
/**
 * Title: Reservation
 * Slug: zaitouna/reservation
 * Categories: zaitouna-sections
 * Description: Reservation band with phone numbers and a booking form (Contact Form 7 when seeded, static fallback otherwise).
 *
 * @package Zaitouna
 */

$zt_form_id = (int) get_option( 'zaitouna_reservation_form' );
?>
<!-- wp:group {"className":"zt-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group zt-section" id="reserve">
	<div class="zt-wrap">
		<div class="zt-reserve">
			<div>
				<span class="zt-eyebrow" style="color:#EAD9A0;">الحجز</span>
				<h2>احجز ترابيزتك في دقيقة</h2>
				<p>سيب بياناتك وهنتصل بيك نأكد الحجز، أو كلمنا على طول على التليفون. الحجز متاح للأفراد والعزومات لحد 30 فرد.</p>
				<div class="zt-reserve__phones">
					<a href="tel:+201000000000" dir="ltr">0100 000 0000</a>
					<a href="tel:+20233300000" dir="ltr">02 3330 0000</a>
				</div>
			</div>
			<div class="zt-reserve__card">
				<h3>بيانات الحجز</h3>
				<?php
				if ( $zt_form_id ) {
					echo do_shortcode( sprintf( '[contact-form-7 id="%d" title="Reservation"]', $zt_form_id ) );
				} else {
					?>
				<form class="zt-form" action="#" method="post">
					<div class="zt-form__row">
						<input type="text" name="name" placeholder="الاسم بالكامل" required />
						<input type="tel" name="phone" placeholder="رقم الموبايل" required />
					</div>
					<div class="zt-form__row">
						<input type="date" name="date" required />
						<input type="time" name="time" required />
					</div>
					<div class="zt-form__row">
						<select name="guests" required>
							<option value="" disabled selected>عدد الأفراد</option>
							<option>1 - 2</option>
							<option>3 - 4</option>
							<option>5 - 8</option>
							<option>عزومة (أكتر من 8)</option>
						</select>
						<select name="area">
							<option value="" disabled selected>المكان المفضل</option>
							<option>ركن العائلات</option>
							<option>ترابيزة جنب الشباك</option>
							<option>مكان هادي</option>
						</select>
					</div>
					<textarea name="notes" rows="3" placeholder="أي طلبات خاصة؟ (مناسبة، عيد ميلاد...)"></textarea>
					<button type="submit" class="zt-btn">أكد الحجز</button>
				</form>
					<?php
				}
				?>
			</div>
		</div>
	</div>
</section>
<!-- /wp:group -->
