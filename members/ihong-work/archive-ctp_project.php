<?php get_header();
$categories = get_terms( array( 'taxonomy' => 'ctp_project_category', 'hide_empty' => true ) );
$categories = is_wp_error( $categories ) ? array() : $categories;
$all_ids = get_posts( array( 'post_type' => 'ctp_project', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids' ) );
$total = count( $all_ids );
$demo_count = 0; $years = array();
foreach ( $all_ids as $pid ) { $demo_count += count( ctp_project_platforms( $pid ) ); $y = get_post_meta( $pid, '_ctp_project_year', true ); if ( $y ) { $years[] = (int) $y; } }
$year_label = $years ? ( min( $years ) === max( $years ) ? (string) min( $years ) : min( $years ) . '–' . max( $years ) ) : '';
?>
<main id="main-content" class="work-archive">
  <section class="page-hero archive-hero"><div class="container">
    <p class="section-label"><?php esc_html_e( 'Work', 'uncrown-portfolio' ); ?></p>
    <h1 class="page-title"><?php echo ctp_split_words( __( 'Every project we have made.', 'uncrown-portfolio' ) ); // phpcs:ignore ?></h1>
    <p class="page-intro"><?php esc_html_e( 'Research, prototypes and finished systems from our team. Each one comes with live demos and a full case study.', 'uncrown-portfolio' ); ?></p>
    <dl class="archive-stats" data-reveal>
      <div><dt><?php esc_html_e( 'Projects', 'uncrown-portfolio' ); ?></dt><dd data-count-to="<?php echo (int) $total; ?>"><?php echo (int) $total; ?></dd></div>
      <div><dt><?php esc_html_e( 'Demo videos', 'uncrown-portfolio' ); ?></dt><dd data-count-to="<?php echo (int) $demo_count; ?>"><?php echo (int) $demo_count; ?></dd></div>
      <?php if ( $categories ) : ?><div><dt><?php esc_html_e( 'Categories', 'uncrown-portfolio' ); ?></dt><dd><?php echo (int) count( $categories ); ?></dd></div><?php endif; ?>
      <?php if ( $year_label ) : ?><div><dt><?php esc_html_e( 'Built in', 'uncrown-portfolio' ); ?></dt><dd><?php echo esc_html( $year_label ); ?></dd></div><?php endif; ?>
    </dl>
  </div></section>
  <section class="section archive-section"><div class="container">
    <?php if ( count( $categories ) >= 2 ) : ?>
      <div class="work-toolbar archive-toolbar" data-reveal><div class="project-filters" role="group" aria-label="<?php esc_attr_e( 'Filter projects by category', 'uncrown-portfolio' ); ?>"><button class="project-filter is-active" type="button" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'uncrown-portfolio' ); ?> <span class="filter-count"><?php echo (int) $total; ?></span></button><?php foreach ( $categories as $category ) : ?><button class="project-filter" type="button" data-filter="<?php echo esc_attr( $category->slug ); ?>" aria-pressed="false"><?php echo esc_html( $category->name ); ?> <span class="filter-count"><?php echo (int) ( isset( $category->count ) ? $category->count : 0 ); ?></span></button><?php endforeach; ?></div></div>
    <?php endif; ?>
    <?php if ( have_posts() ) : ?>
      <div class="project-rows"><?php $n = 0; while ( have_posts() ) : the_post(); $n++; get_template_part( 'template-parts/project-row', null, array( 'index' => $n ) ); endwhile; ?></div>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <div class="empty-state"><h3><?php esc_html_e( 'No projects published yet.', 'uncrown-portfolio' ); ?></h3><p><?php esc_html_e( 'Published projects will appear here.', 'uncrown-portfolio' ); ?></p></div>
    <?php endif; ?>
  </div></section>
</main>
<?php get_footer(); ?>
