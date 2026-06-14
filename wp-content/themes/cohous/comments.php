<?php
/**
 * The template for displaying Comments.
 *
 * The area of the page that contains comments and the comment form.
 * If the current post is protected by a password and the visitor has not yet
 * entered the password we will return early without loading the comments.
 */
if ( post_password_required() )
    return;
?>

<?php if ( have_comments() ) : ?>
  <div id="blog-comment">
      <h5><span><?php comments_number( esc_html__(' 0 Comments', 'cohous'), esc_html__(' 1 Comment', 'cohous'), esc_html__('% Comments', 'cohous') ); ?></span></h5>
      <ul>
         <li>
           <?php wp_list_comments('callback=cohous_theme_comment'); ?>
         </li>
       </ul>
  </div>
<div class="col-md-12"> 
<!-- START PAGINATION -->
<?php
if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
?>
<div class="pagination_area">
     <nav>
          <ul class="pagination">
               <li> <?php paginate_comments_links( 
              array(
              'prev_text' => wp_specialchars_decode(esc_html__( '<i class="fa fa-angle-left"></i>', 'cohous' ),ENT_QUOTES),
              'next_text' => wp_specialchars_decode(esc_html__( '<i class="fa fa-angle-right"></i>', 'cohous' ),ENT_QUOTES),
              ));  ?>
                </li>
          </ul>
     </nav>
</div>                                       
<?php endif; ?>
<!-- END PAGINATION --> 
</div>
<?php endif; ?>     
<?php
    if ( is_singular() ) wp_enqueue_script( "comment-reply" );
$aria_req = ( $req ? " aria-required='true'" : '' );
$comment_args = array(
        'id_form' => 'commentform',        
        'class_form' => 'comment-form',                         
        'title_reply'=> wp_specialchars_decode(esc_html__( 'Leave A Comment', 'cohous' ),ENT_QUOTES),
        'fields' => apply_filters( 'comment_form_default_fields', array(
              
            'author' => ' <p class="comment-form-author">
                            <label for="author">'.esc_attr__('Name', 'cohous').'</label>
                            <span class="required">'.esc_attr__('*', 'cohous').'</span>
                            <input id="author" name="author" type="text" value="" size="30" required="'.esc_attr__('required', 'cohous').'" data-error="'.esc_attr__('Name is required.', 'cohous').'">
                          </p>',
            'email' => '<p class="comment-form-email">
                            <label for="email">'.esc_attr__('Email', 'cohous').'</label>
                            <span class="required">*</span>
                            <input id="email" name="email" type="text" value="" size="30" required="'.esc_attr__('required', 'cohous').'" data-error="'.esc_attr__('Valid email is required.', 'cohous').'">
                        </p>',
            ) ),   
            'comment_field' => '<p class="comment-form-comment">
                                    <label for="comment">'.esc_attr__('Write A Comment', 'cohous').'</label>
                                    <textarea id="comment" name="comment" cols="10" rows="10" aria-required="true" data-error="'.esc_attr__('Please,leave us a message.', 'cohous').'"></textarea>
                                        <div class="help-block with-errors"></div>
                                </p>
                                ', 
                
         'label_submit' => esc_html__( 'Post A Comment', 'cohous' ),
         'comment_notes_before' => '',
         'comment_notes_after' => '',               
)
?>

<?php if ( comments_open() ) : ?>
    <?php comment_form($comment_args); ?>
<?php endif; ?> 