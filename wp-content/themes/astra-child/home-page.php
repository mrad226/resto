<?php
/**
 * Template Name: Home Page
 * Description: Home page template
 */

get_header(); ?>

<main id="home-page" class="bg-gray-50 text-gray-800 w-full">

  <!-- Hero Section -->
  <section class="bg-gradient-to-r from-green-400 to-lime-500 text-white py-24 text-center">
    <div class="max-w-3xl mx-auto px-6">
      <h1 class="text-5xl font-bold mb-4"><?php bloginfo('name'); ?></h1>
      <p class="text-xl mb-6"><?php bloginfo('description'); ?></p>
      <a href="#features" class="bg-white text-green-700 px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
        Découvrir
      </a>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="py-20">
    <div class="max-w-6xl mx-auto px-6 text-center">
      <h2 class="text-3xl font-bold mb-12 text-abdou">Nos Atouts</h2>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-2xl shadow hover:shadow-lg transition">
          <h3 class="text-xl font-semibold mb-3">Qualité Supérieure</h3>
          <p>Des produits et services d’excellence pour nos clients.</p>
        </div>
        <div class="bg-white p-8 rounded-2xl shadow hover:shadow-lg transition">
          <h3 class="text-xl font-semibold mb-3 text-abdou">Prix Abordables</h3>
          <p>Des offres accessibles sans compromis sur la qualité.</p>
        </div>
        <div class="bg-white p-8 rounded-2xl shadow hover:shadow-lg transition">
          <h3 class="text-xl font-semibold mb-3">Support Fiable</h3>
          <p>Une assistance rapide et disponible 24/7 pour nos clients.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Latest Posts -->
  <section class="bg-gray-100 py-20">
    <div class="max-w-6xl mx-auto px-6 text-center">
      <h2 class="text-3xl font-bold mb-10">Derniers Articles</h2>
      <div class="grid md:grid-cols-3 gap-8">
        <?php
        $latest = new WP_Query(array('posts_per_page' => 3));
        if ($latest->have_posts()):
          while ($latest->have_posts()): $latest->the_post(); ?>
            <article class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition text-left">
              <?php if (has_post_thumbnail()): ?>
                <a href="<?php the_permalink(); ?>">
                  <?php the_post_thumbnail('medium', ['class' => 'rounded-xl mb-4 w-full h-48 object-cover']); ?>
                </a>
              <?php endif; ?>
              <h3 class="text-xl font-semibold mb-2">
                <a href="<?php the_permalink(); ?>" class="hover:text-green-600">
                  <?php the_title(); ?>
                </a>
              </h3>
              <p class="text-gray-600"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
            </article>
          <?php endwhile;
          wp_reset_postdata();
        else: ?>
          <p>Aucun article pour le moment.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>