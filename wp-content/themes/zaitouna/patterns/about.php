<?php
/**
 * Title: About
 * Slug: zaitouna/about
 * Categories: zaitouna-sections
 * Description: Story section with photo, badge and bullet points.
 *
 * @package Zaitouna
 */
?>
<!-- wp:group {"className":"zt-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group zt-section" id="about">
	<div class="zt-wrap">
		<div class="zt-about">
			<div class="zt-about__media">
				<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/about.jpg" alt="جو مطعم زيتونة العائلي" loading="lazy" />
				<div class="zt-about__badge"><strong>+20</strong><span>سنة من الطعم الأصلي</span></div>
			</div>
			<div>
				<span class="zt-eyebrow">حكايتنا</span>
				<h2 class="zt-section-title">عيلة زيتونة.. من فرن صغير لأحلى سفرة في الدقي</h2>
				<p class="zt-section-lead">بدأنا سنة 2005 بفرن بلدي صغير وشواية واحدة. النهارده بقينا المكان اللي العيلة بتختاره لما تحب تاكل أكل بيتي بطعم المطاعم الكبيرة، من غير ما تدفع أسعار مبالغ فيها.</p>
				<ul class="zt-about__points">
					<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z"/></svg>وصفات عائلية متوارثة</li>
					<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z"/></svg>عيش بلدي من فرننا</li>
					<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z"/></svg>ركن عائلات هادي</li>
					<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z"/></svg>أسعار عادلة وكميات تشبع</li>
				</ul>
				<a class="zt-btn zt-btn--dark" href="#menu">اعرف أكتر عن أكلنا</a>
			</div>
		</div>
	</div>
</section>
<!-- /wp:group -->
