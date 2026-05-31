<?php
if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
    <h3 class="comments-title">
        <?php
        printf(
            _nx('One comment', '%1$s comments', get_comments_number(), 'comments title', 'rr-gifts'),
            number_format_i18n(get_comments_number())
        );
        ?>
    </h3>

    <ol class="comment-list">
        <?php
        wp_list_comments(array(
            'style'       => 'ol',
            'short_ping'  => true,
            'avatar_size' => 50,
        ));
        ?>
    </ol>

    <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
    <nav class="comment-navigation">
        <?php
        previous_comments_link('<i class="fas fa-chevron-left"></i> Older Comments');
        next_comments_link('Newer Comments <i class="fas fa-chevron-right"></i>');
        ?>
    </nav>
    <?php endif; ?>
    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
    <p class="no-comments"><?php _e('Comments are closed.', 'rr-gifts'); ?></p>
    <?php endif; ?>

    <?php
    comment_form(array(
        'title_reply'          => __('Leave a Reply', 'rr-gifts'),
        'title_reply_to'       => __('Leave a Reply to %s', 'rr-gifts'),
        'cancel_reply_link'    => __('Cancel Reply', 'rr-gifts'),
        'label_submit'         => __('Post Comment', 'rr-gifts'),
        'comment_field'        => '<div class="form-group"><label for="comment">' . _x('Comment', 'noun', 'rr-gifts') . '</label><textarea id="comment" name="comment" rows="5" required></textarea></div>',
        'fields'               => array(
            'author' => '<div class="form-group"><label for="author">' . __('Name', 'rr-gifts') . '</label><input id="author" name="author" type="text" required></div>',
            'email'  => '<div class="form-group"><label for="email">' . __('Email', 'rr-gifts') . '</label><input id="email" name="email" type="email" required></div>',
        ),
    ));
    ?>
</div>
