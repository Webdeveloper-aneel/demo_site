<?php
  /**
  * Plugin Name: Site Customizer
  * Description: Adds [site_year] shortcode, a custom footer message and a settings page to edit the footer text.
  * Version: 1.0
  * Author: Aneel Khan
  * Text Domain: site-customizer
  */

  /**
   * Shortcode: [site_year]
   */
  function sc_display_current_year() {
      return date( 'Y' );
  }
  add_shortcode( 'site_year', 'sc_display_current_year' );

  /**
   * Footer message (uses option 'sc_footer_text')
   */
  function sc_footer_message() {
      // get saved footer text (default if not set)
      $footer_text = get_option( 'sc_footer_text', '© 2025 Designed by Aneel Khan' );

      // escape before output
      echo '<p class="sc-footer-text" style="text-align:center;margin:20px 0;">' . esc_html( $footer_text ) . '</p>';
  }
  add_action( 'wp_footer', 'sc_footer_message' );

  /**
   * Filter example: modify post titles on front end only
   */
  function sc_modify_post_title( $title, $id = null ) {
      // only change on front-end (not in admin) and only for singular title outputs
      if ( is_admin() ) {
          return $title;
      }

      // avoid changing menu items or other contexts by checking global loop or post type if needed
      // Keep it simple: prefix only if not empty
      if ( ! empty( $title ) ) {
          return '★ ' . $title;
      }
      return $title;
  }
  // the_title filter passes 2 args in some WP versions; ensure priority and accepted args
  add_filter( 'the_title', 'sc_modify_post_title', 10, 2 );

  /**
   * Admin menu / settings page
   */
  function sc_add_admin_menu() {
      add_menu_page(
          'Site Customizer Settings',  // page title
          'Site Customizer',           // menu title
          'manage_options',            // capability
          'site-customizer',           // menu slug
          'sc_settings_page_html',     // callback
          'dashicons-admin-generic',   // icon
          100                          // position
      );
  }
  add_action( 'admin_menu', 'sc_add_admin_menu' );


  /**
   * Settings page HTML and save handler
   */
  function sc_settings_page_html() {
      // capability check
      if ( ! current_user_can( 'manage_options' ) ) {
          return;
      }
    
      // handle POST save
      if ( isset( $_POST['sc_footer_text'] ) ) {
          // verify nonce
          if ( ! isset( $_POST['sc_nonce_field'] ) || ! wp_verify_nonce( $_POST['sc_nonce_field'], 'sc_save_settings' ) ) {
              echo '<div class="notice notice-error"><p>Security check failed. Settings not saved.</p></div>';
          } else {
              // sanitize and save
              $footer_text = sanitize_text_field( wp_unslash( $_POST['sc_footer_text'] ) );
              update_option( 'sc_footer_text', $footer_text );
              echo '<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>';
          }
      }
    
      // get current value
      $saved_text = get_option( 'sc_footer_text', 'Thank you for visiting our site!' );
      ?>
      <div class="wrap">
          <h1>Site Customizer Settings</h1>
          <form method="post" action="">
              <?php wp_nonce_field( 'sc_save_settings', 'sc_nonce_field' ); ?>
              <table class="form-table" role="presentation">
                  <tr>
                      <th scope="row"><label for="sc_footer_text">Footer Text</label></th>
                      <td>
                          <input name="sc_footer_text" type="text" id="sc_footer_text" value="<?php echo esc_attr( $saved_text ); ?>" class="regular-text" />
                          <p class="description">Yahan footer mein jo text show karwana hai woh likho.</p>
                      </td>
                  </tr>
              </table>
              <?php submit_button( 'Save Changes' ); ?>
          </form>
          <h2>How to use</h2>
          <p>Use the shortcode <code>[site_year]</code> anywhere in posts/pages to show the current year.</p>
      </div>
      <?php
  }
?>