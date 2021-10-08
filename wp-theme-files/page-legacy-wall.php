<?php get_header(); ?>
<main id="main">
  <div class="container">
    <article class="main-content" data-aos="fade-in">
      <?php
        if(have_posts()){
          while(have_posts()){
            the_post();
            the_content();
          }
        }
      ?>
    </article>
  </div>


  <section id="legacy-wall" class="container-fluid">
    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Banner_LegacyWall.jpeg" class="w-100 my-5" alt="Legacy Wall" />
    <div class="wall-filters">
      <select class="sort-by form-control">
        <option value="">Sort By</option>
        <option value="name">A - Z</option>
        <option value="nameDesc">Z - A</option>
        <option value="date">Newest</option>
        <option value="dateDesc">Oldest</option>
      </select>

      <?php 
        $companies = get_terms(array(
          'taxonomy' => 'company',
          'hide_empty' => true
        ));
      ?>
      <select class="branch-filters form-control">
        <option value="">Filter By Branch/Company</option>
        <option value="*">All</option>
        <?php foreach($companies as $company): ?>
          <option value=".<?php echo esc_attr($company->slug); ?>"><?php echo esc_html($company->name); ?></option>
        <?php endforeach; ?>
      </select>

      <select class="alpha-filters form-control">
        <option value="">Filter By Alpha</option>
        <option value="*">All</option>
        <?php foreach(range('a', 'z') as $letter): ?>
          <option value=".<?php echo $letter; ?>"><?php echo $letter; ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="wall">
      <?php
        $bricks = new WP_Query(array(
          'post_type' => 'brick',
          'posts_per_page' => -1,
          'post_status' => 'publish',
          'meta_key' => 'last_name',
          'orderby' => 'meta_value',
          'order' => 'ASC'
        ));

        if($bricks->have_posts()){
          while($bricks->have_posts()){
            $bricks->the_post();

            $last_name = get_field('last_name');
            $letter = strtolower($last_name[0]);

            $company = get_the_terms(get_the_ID(), 'company');
            $company_slug = '';
            $company_name = '';
            $company_logo_url = '';

            if($company && !is_wp_error($company) && $company[0]->slug !== 'other'){
              $company_slug = $company[0]->slug;
              $company_name = $company[0]->name;

              $logo = get_field('company_logo', 'company_' . $company[0]->term_id);
              $company_logo_url = $logo['sizes']['wall-logo'];
            }
            else{
              //they couldn't find their company in the list, or they selected other
              // and added their own
              $other_company = get_field('company_name');
              $other_company_logo = get_field('company_logo');

              if($other_company){
                $company_name = $other_company;
                //$company_slug = sanitize_title($other_company);
                $company_slug = 'other';
              }

              if($other_company_logo){
                $company_logo_url = $other_company_logo;
              }
            }

            $photo_bio = get_field('photo_bio');
            $bio = '';
            $photo_url = get_stylesheet_directory_uri() . '/images/bio-img-placeholder.jpg';

            if($photo_bio == 'yes'){
              $bio = get_field('bio');
              $photo = get_field('photo');
              if($photo){
                $photo_url = $photo;
              }
            }

            $in_memoriam = '';
            if(get_field('in_memoriam') == 'yes'){
              $in_memoriam = esc_html__('In Memoriam', 'afspacemuseum');
            }

            $brick_info = array(
              'in_memoriam' => $in_memoriam,
              'name' => get_the_title(),
              'last_name' => $last_name,
              'letter' => $letter,
              'date' => get_the_date('mdY'),
              'company_slug' => $company_slug,
              'company_name' => $company_name,
              'company_logo_url' => $company_logo_url,
              'photo_bio' => $photo_bio,
              'photo_url' => $photo_url,
              'bio' => $bio
            );

            if(get_field('tile_size') == 'small'){
              get_template_part('partials/brick', 'small', $brick_info);
            }
            else{
              get_template_part('partials/brick', 'large', $brick_info);
            }
          }
        }
        wp_reset_postdata();
      ?>
    </div>
  </section>
</main>
<?php get_footer();