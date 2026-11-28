<?php
/**
 * Title: Hero
 * Slug: zaitouna/hero
 * Categories: zaitouna-sections
 * Description: Full-width hero with background image, headline, actions and stats.
 *
 * @package Zaitouna
 */
?>
<!-- wp:group {"className":"zt-hero","layout":{"type":"constrained","contentSize":"100%"}} -->
<section class="wp-block-group zt-hero">
	<div class="zt-hero__media">
		<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/hero.jpg" alt="مشويات زيتونة على الفحم" loading="eager" />
	</div>
	<div class="zt-wrap">
		<div class="zt-hero__inner">
			<span class="zt-hero__kicker zt-anim">مفتوحين كل يوم من 12 ظهرًا لـ 2 بعد منتصف الليل</span>
			<h1 class="zt-anim zt-anim--d1">طعم <em>المشويات المصرية</em> الأصلي على الفحم الطبيعي</h1>
			<p class="zt-hero__lead zt-anim zt-anim--d2">لحوم طازة بتتقطع كل يوم، تتبيلة سر العيلة، وشوي هادي على فحم طبيعي 100%. من 2005 وإحنا بنعمل الأكل اللي يجمع العيلة على ترابيزة واحدة.</p>
			<div class="zt-hero__actions zt-anim zt-anim--d3">
				<a class="zt-btn" href="#reserve">احجز ترابيزتك دلوقتي</a>
				<a class="zt-btn zt-btn--ghost" href="#menu">شوف قائمة الأكل</a>
			</div>
			<div class="zt-hero__stats zt-anim zt-anim--d3">
				<div class="zt-hero__stat"><strong>+20</strong><span>سنة خبرة في المشويات</span></div>
				<div class="zt-hero__stat"><strong>4.9</strong><span>متوسط تقييم عملائنا</span></div>
				<div class="zt-hero__stat"><strong>+50</strong><span>طبق في القائمة</span></div>
			</div>
		</div>
	</div>
</section>
<!-- /wp:group -->
