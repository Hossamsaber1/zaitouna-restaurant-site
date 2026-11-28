<?php
/**
 * Title: Featured dishes
 * Slug: zaitouna/dishes
 * Categories: zaitouna-sections
 * Description: Grid of four featured dishes with photos, tags and prices.
 *
 * @package Zaitouna
 */
?>
<!-- wp:group {"className":"zt-section zt-section--tinted","layout":{"type":"constrained"}} -->
<section class="wp-block-group zt-section zt-section--tinted" id="menu">
	<div class="zt-wrap">
		<div class="zt-section__head zt-section__head--center">
			<span class="zt-eyebrow">من القائمة</span>
			<h2 class="zt-section-title">أطباق بتحبها قلوب زبايننا</h2>
			<p class="zt-section-lead" style="margin-inline:auto;">دي أكتر الأطباق اللي بتتطلب كل يوم. كل طبق بيتعمل بالطلب وبيوصل لترابيزتك سخن.</p>
		</div>
		<div class="zt-dishes__grid">
			<article class="zt-dish">
				<div class="zt-dish__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/dish-mashawi.jpg" alt="مشكل مشاوي زيتونة" loading="lazy" />
					<span class="zt-dish__tag">الأكثر طلبًا</span>
				</div>
				<div class="zt-dish__body">
					<div class="zt-dish__row">
						<h3>مشكل مشاوي</h3>
						<span class="zt-dish__price">380 ج.م</span>
					</div>
					<p>كفتة بلدي، شيش طاووق متبل، وريش ضاني على الفحم، مع عيش بلدي وسلطات.</p>
					<span class="zt-dish__stars">★★★★★</span>
				</div>
			</article>
			<article class="zt-dish">
				<div class="zt-dish__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/dish-molokhia.jpg" alt="طاجن ملوخية بالأرانب" loading="lazy" />
					<span class="zt-dish__tag">بلدي على أصوله</span>
				</div>
				<div class="zt-dish__body">
					<div class="zt-dish__row">
						<h3>ملوخية بالأرانب</h3>
						<span class="zt-dish__price">165 ج.م</span>
					</div>
					<p>ملوخية خضرا بالشوربة البلدي وأرنب مستوي ببطء، مع أرز أبيض وصلصة.</p>
					<span class="zt-dish__stars">★★★★★</span>
				</div>
			</article>
			<article class="zt-dish">
				<div class="zt-dish__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/dish-hamam.jpg" alt="حمام محشي بالفريك" loading="lazy" />
					<span class="zt-dish__tag">طبق العيلة</span>
				</div>
				<div class="zt-dish__body">
					<div class="zt-dish__row">
						<h3>حمام محشي فريك</h3>
						<span class="zt-dish__price">240 ج.م</span>
					</div>
					<p>زوج حمام بلدي محشي فريك ومتبل بتتبيلة العيلة، مستوي في الفرن لحد ما يقرمش.</p>
					<span class="zt-dish__stars">★★★★★</span>
				</div>
			</article>
			<article class="zt-dish">
				<div class="zt-dish__media">
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/dish-kunafa.jpg" alt="كنافة بالمانجا" loading="lazy" />
					<span class="zt-dish__tag">الحلو</span>
				</div>
				<div class="zt-dish__body">
					<div class="zt-dish__row">
						<h3>كنافة بالمانجا</h3>
						<span class="zt-dish__price">95 ج.م</span>
					</div>
					<p>كنافة ناعمة بالكريمة وقطع المانجا الطازة، بتتعمل قدامك وتتاكل سخنة.</p>
					<span class="zt-dish__stars">★★★★★</span>
				</div>
			</article>
		</div>
		<div class="zt-dishes__more">
			<a class="zt-btn zt-btn--dark" href="#reserve">احجز واطلب اللي يعجبك</a>
		</div>
	</div>
</section>
<!-- /wp:group -->
