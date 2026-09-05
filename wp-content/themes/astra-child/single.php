<?php
/**
 * Modern Single Post Template for Astra Child Theme
 */

get_header(); ?>

<div class="single-post-wrapper">
    <main id="primary" class="content-area">

        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('tech-post-article'); ?>>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="tech-post-thumbnail">
                        <?php the_post_thumbnail( 'full' ); ?>
                    </div>
                <?php endif; ?>

                <div class="tech-post-content">
                    <header class="entry-header">
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                        <div class="entry-meta">
                            <span class="date">Published on: <time datetime="<?php echo get_the_date(); ?>"><?php echo get_the_date(); ?></time></span>
                        </div>
                    </header>

                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>

                    <!-- <footer class="entry-footer">
                        <?php // the_tags('<div class="tags">Tags: ', ', ', '</div>'); ?>
                    </footer> -->
                </div>
            </article>

            <?php // if ( comments_open() || get_comments_number() ) :
                // comments_template();
            // endif; ?>

        <?php endwhile; ?>
    </main>

    <!-- Sidebar -->
    <aside class="sidebar-area">
        <?php get_sidebar(); ?>
    </aside>
</div>

<?php get_footer(); ?>