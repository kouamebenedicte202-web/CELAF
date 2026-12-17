<?php

namespace RSAddons\Classes;

use WPCF7_TagGenerator;
use WPCF7_TagGeneratorGenerator;

defined( 'ABSPATH' ) || die();

class CF7_Extender {

	public function __construct() {
		add_action( 'wpcf7_init', array( $this, 'register_form_tag' ) );
		add_action( 'admin_init', array( $this, 'tag_generator' ), 20 );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
	}

	public function register_form_tag(): void {
		wpcf7_add_form_tag(
			[ 'rs_timepicker', 'rs_timepicker*' ],
			array( $this, 'tag_handler' ),
			array( 'name-attr' => true )
		);

		wpcf7_add_form_tag(
			array( 'rs_datepicker', 'rs_datepicker*' ),
			array( $this, 'tag_handler' ),
			array( 'name-attr' => true )
		);

		// Date & Time picker
		wpcf7_add_form_tag(
			array( 'rs_datetimepicker', 'rs_datetimepicker*' ),
			array( $this, 'tag_handler' ),
			array( 'name-attr' => true )
		);

		// Icon picker
		wpcf7_add_form_tag(
			array( 'rs_iconpicker', 'rs_iconpicker*' ),
			array( $this, 'tag_handler' ),
			array( 'name-attr' => false )
		);
	}

	public function tag_handler( $tag ) {
		$type              = $tag->type;
		$is_timepicker     = strpos( $type, 'timepicker' ) !== false && strpos( $type, 'datetimepicker' ) === false;
		$is_datepicker     = strpos( $type, 'datepicker' ) !== false && strpos( $type, 'datetimepicker' ) === false;
		$is_datetimepicker = strpos( $type, 'datetimepicker' ) !== false;
		$is_iconpicker     = strpos( $type, 'iconpicker' ) !== false;

		$class = wpcf7_form_controls_class( $type );
		if ( $is_timepicker ) {
			$class .= ' rs-timepicker';
		} elseif ( $is_datepicker ) {
			$class .= ' rs-datepicker';
		} elseif ( $is_datetimepicker ) {
			$class .= ' rs-datetimepicker';
		} elseif ( $is_iconpicker ) {
			$class .= ' rs-iconpicker';
		}

		if ( $is_iconpicker ) {
			$icon_class = 'ri-time-line';
			if ( ! empty( $tag->values[ 0 ] ) ) {
				$icon_class = sanitize_html_class( $tag->values[ 0 ] );
			}

			return '<i class="' . esc_attr( $icon_class ) . '"></i>';
		} else {
			if ( empty( $tag->name ) ) {
				return '';
			}
			$atts = array(
				'class' => $tag->get_class_option( $class ),
				'id'    => $tag->get_id_option(),
				'name'  => $tag->name,
				'type'  => 'text',
			);

			$placeholder = $tag->get_option( 'placeholder', '', true );
			if ( $placeholder ) {
				$atts[ 'placeholder' ] = esc_attr( $placeholder );
			} elseif ( ! empty( $tag->values ) ) {
				$atts[ 'placeholder' ] = esc_attr( $tag->values[ 0 ] );
			}

			if ( $tag->is_required() ) {
				$atts[ 'aria-required' ] = 'true';
			}
			$atts[ 'aria-invalid' ] = wpcf7_get_validation_error( $tag->name ) ? 'true' : 'false';

			// Extra config options
			$config        = [];
			$extra_options = [];

			if ( $is_timepicker ) {
				$extra_options = [ 'mode', 'time_format', 'interval', 'min_time', 'max_time', 'default_time', 'start_time' ];
			} elseif ( $is_datepicker ) {
				$extra_options = [ 'mode', 'date_format', 'min_date', 'max_date', 'default_date' ];
			} elseif ( $is_datetimepicker ) {
				$extra_options = [ 'mode', 'date_format', 'time_format', 'interval', 'min_date', 'max_date', 'default_date', 'start_time' ];
			}

			foreach ( $extra_options as $key ) {
				$val = '';
				if ( ! empty( $tag->options ) ) {
					foreach ( $tag->options as $opt ) {
						if ( strpos( $opt, ':' ) !== false ) {
							list( $k, $v ) = explode( ':', $opt, 2 );
							if ( trim( $k ) === $key ) {
								$val = trim( $v );
								break;
							}
						}
					}
				}
				$config[ $key ] = $val;
			}

			// Attach JSON config
			$atts[ 'data-config' ] = esc_attr( wp_json_encode( $config ) );

			$atts = wpcf7_format_atts( $atts );

			return '<span class="wpcf7-form-control-wrap ' . esc_attr( $tag->name ) . ' rs-cf7-field-extender-wrapper">
                <input ' . $atts . ' />
            </span>';
		}
	}

	public function tag_generator() {
		$tg = WPCF7_TagGenerator::get_instance();
		$tg->add( 'rs_timepicker', __( 'RS Time Picker', 'univet-addons' ), array( $this, 'tag_generator_time_panel' ), array( 'version' => '2' ) );
		$tg->add( 'rs_datepicker', __( 'RS Date Picker', 'univet-addons' ), array( $this, 'tag_generator_date_panel' ), array( 'version' => '2' ) );
		$tg->add( 'rs_datetimepicker', __( 'RS Date & Time Picker', 'univet-addons' ), array( $this, 'tag_generator_datetime_panel' ), array( 'version' => '2' ) );
		$tg->add( 'rs_iconpicker', __( 'RS Icon Picker', 'univet-addons' ), array( $this, 'tag_generator_icon_panel' ), array( 'version' => '2' ) );
	}

	// ----------------- Icon Picker Panel -----------------
	public function tag_generator_icon_panel( $contact_form, $options ) {
		$tgg = new WPCF7_TagGeneratorGenerator( $options[ 'content' ] ); ?>

        <header class="description-box">
            <h3><?php esc_html_e( 'Generate an Icon Field', 'univet-addons' ); ?></h3>
            <p><?php esc_html_e( 'This tag renders a static icon.', 'univet-addons' ); ?></p>
        </header>

        <div class="control-box">
			<?php
			// Field type selector
			$tgg->print( 'field_type', array(
				'select_options' => array( 'rs_iconpicker' => __( 'Icon Picker', 'univet-addons' ) ),
			) );

			// Field name
			$tgg->print( 'field_name' );

			// Predefined icon classes
			$icon_classes = [
				'ri-star-line'            => 'Star Line',
				'ri-star-fill'            => 'Star Fill',
				'ri-heart-line'           => 'Heart Line',
				'ri-heart-fill'           => 'Heart Fill',
				'ri-user-line'            => 'User Line',
				'ri-user-fill'            => 'User Fill',
				'ri-check-line'           => 'Check Line',
				'ri-check-fill'           => 'Check Fill',
				'ri-phone-line'           => 'Phone Line',
				'ri-phone-fill'           => 'Phone Fill',
				'ri-smartphone-line'      => 'Phone Device Line',
				'ri-smartphone-fill'      => 'Phone Device Fill',
				'ri-google-play-line'     => 'Google Play Line',
				'ri-google-play-fill'     => 'Google Play Fill',
				'ri-arrow-right-line'     => 'Arrow Right Line',
				'ri-arrow-right-fill'     => 'Arrow Right Fill',
				'ri-arrow-right-up-line'  => 'Arrow Right Up Line',
				'ri-arrow-right-up-fill'  => 'Arrow Right Up Fill',
				'ri-download-line'        => 'Download Line',
				'ri-download-fill'        => 'Download Fill',
				'ri-play-circle-line'     => 'Play Circle Line',
				'ri-play-circle-fill'     => 'Play Circle Fill',
				'ri-play-fill'            => 'Play Fill',
				'ri-play-line'            => 'Play Line',
				'ri-eye-line'             => 'Eye Line',
				'ri-eye-fill'             => 'Eye Fill',
				'ri-download-cloud-line'  => 'Download Cloud Line',
				'ri-download-cloud-fill'  => 'Download Cloud Fill',
				'ri-mail-line'            => 'Mail Line',
				'ri-mail-fill'            => 'Mail Fill',
				'ri-map-pin-line'         => 'Map Pin Line',
				'ri-map-pin-fill'         => 'Map Pin Fill',
				'ri-map-pin-2-line'       => 'Map Pin 2 Line',
				'ri-map-pin-2-fill'       => 'Map Pin 2 Fill',
				'ri-linkedin-line'        => 'LinkedIn Line',
				'ri-linkedin-fill'        => 'LinkedIn Fill',
				'ri-checkbox-circle-line' => 'Checkbox Circle Line',
				'ri-checkbox-circle-fill' => 'Checkbox Circle Fill',
				'ri-briefcase-line'       => 'Briefcase Line',
				'ri-briefcase-fill'       => 'Briefcase Fill',
				'ri-bar-chart-line'       => 'Bar Chart Line',
				'ri-bar-chart-fill'       => 'Bar Chart Fill',
				'ri-hand-coin-line'       => 'Hand Coin Line',
				'ri-hand-coin-fill'       => 'Hand Coin Fill',
				'ri-computer-line'        => 'Computer Line',
				'ri-computer-fill'        => 'Computer Fill',
				'ri-plant-line'           => 'Plant Line',
				'ri-plant-fill'           => 'Plant Fill',
				'ri-twitter-x-line'       => 'Twitter X Line',
				'ri-twitter-x-fill'       => 'Twitter X Fill',
				'ri-user-3-line'          => 'User 3 Line',
				'ri-user-3-fill'          => 'User 3 Fill',
				'ri-calendar-line'        => 'Calendar Line',
				'ri-calendar-fill'        => 'Calendar Fill',
				'ri-calendar-2-line'      => 'Calendar 2 Line',
				'ri-calendar-2-fill'      => 'Calendar 2 Fill',
				'ri-time-line'            => 'Time Line',
				'ri-time-fill'            => 'Time Fill',
				'ri-settings-line'        => 'Settings Line',
				'ri-settings-fill'        => 'Settings Fill',
				'ri-lock-line'            => 'Lock Line',
				'ri-lock-fill'            => 'Lock Fill',
				'ri-unlock-line'          => 'Unlock Line',
				'ri-unlock-fill'          => 'Unlock Fill',
				'ri-bell-line'            => 'Bell Line',
				'ri-bell-fill'            => 'Bell Fill',
				'ri-camera-line'          => 'Camera Line',
				'ri-camera-fill'          => 'Camera Fill',
				'ri-search-line'          => 'Search Line',
				'ri-search-fill'          => 'Search Fill',
				'ri-shopping-cart-line'   => 'Shopping Cart Line',
				'ri-shopping-cart-fill'   => 'Shopping Cart Fill',
				'ri-folder-line'          => 'Folder Line',
				'ri-folder-fill'          => 'Folder Fill',
				'ri-github-line'          => 'GitHub Line',
				'ri-github-fill'          => 'GitHub Fill',
				'ri-dribble-line'         => 'Dribble Line',
				'ri-dribble-fill'         => 'Dribble Fill',
				'ri-instagram-line'       => 'Instagram Line',
				'ri-instagram-fill'       => 'Instagram Fill',
				'ri-facebook-line'        => 'Facebook Line',
				'ri-facebook-fill'        => 'Facebook Fill',
				'ri-whatsapp-line'        => 'WhatsApp Line',
				'ri-whatsapp-fill'        => 'WhatsApp Fill',
				'ri-youtube-line'         => 'YouTube Line',
				'ri-youtube-fill'         => 'YouTube Fill',
				'ri-link-line'            => 'Link Line',
				'ri-link-fill'            => 'Link Fill',
				'ri-download-2-line'      => 'Download 2 Line',
				'ri-download-2-fill'      => 'Download 2 Fill',
				'ri-upload-line'          => 'Upload Line',
				'ri-upload-fill'          => 'Upload Fill',
			];

			?>

            <fieldset>
                <legend><?php esc_html_e( 'Select Icon Class', 'univet-addons' ); ?></legend>
                <select data-tag-part="value">
                    <option value="" disabled selected><?php esc_html_e( 'Choose an icon', 'univet-addons' ); ?></option>
					<?php foreach ( $icon_classes as $class => $label ): ?>
                        <option value="<?php echo esc_attr( $class ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
                </select>
            </fieldset>
        </div>

        <footer class="insert-box">
			<?php $tgg->print( 'insert_box_content' ); ?>
        </footer>
	<?php }


	// ----------------- Time Picker Panel -----------------
	public function tag_generator_time_panel( $contact_form, $options ) {
		$tgg = new WPCF7_TagGeneratorGenerator( $options[ 'content' ] );
		?>
        <header class="description-box">
            <h3><?php esc_html_e( 'Generate a Time Picker Field', 'univet-addons' ); ?></h3>
            <p><?php esc_html_e( 'This tag generates a text input field with class "rs-timepicker".', 'univet-addons' ); ?></p>
        </header>

        <div class="control-box">
			<?php
			$tgg->print( 'field_type', array(
				'with_required'  => true,
				'select_options' => array( 'rs_timepicker' => __( 'Time Picker', 'univet-addons' ) ),
			) );
			$tgg->print( 'field_name' );
			$tgg->print( 'class_attr' );
			$tgg->print( 'placeholder' );
			$this->print_extra_options_time( $tgg );
			?>
        </div>

        <footer class="insert-box">
			<?php $tgg->print( 'insert_box_content' );
			$tgg->print( 'mail_tag_tip' ); ?>
        </footer>
		<?php
	}

	// ----------------- Date Picker Panel -----------------
	public function tag_generator_date_panel( $contact_form, $options ) {
		$tgg = new WPCF7_TagGeneratorGenerator( $options[ 'content' ] );
		?>
        <header class="description-box">
            <h3><?php esc_html_e( 'Generate a Date Picker Field', 'univet-addons' ); ?></h3>
            <p><?php esc_html_e( 'This tag generates a text input field with class "rs-datepicker".', 'univet-addons' ); ?></p>
        </header>

        <div class="control-box">
			<?php
			$tgg->print( 'field_type', array(
				'with_required'  => true,
				'select_options' => array( 'rs_datepicker' => __( 'Date Picker', 'univet-addons' ) ),
			) );
			$tgg->print( 'field_name' );
			$tgg->print( 'class_attr' );
			$tgg->print( 'placeholder' );
			$this->print_extra_options_date( $tgg );
			?>
        </div>

        <footer class="insert-box">
			<?php $tgg->print( 'insert_box_content' );
			$tgg->print( 'mail_tag_tip' ); ?>
        </footer>
		<?php
	}

	// ----------------- Date & Time Picker Panel -----------------
	public function tag_generator_datetime_panel( $contact_form, $options ) {
		$tgg = new WPCF7_TagGeneratorGenerator( $options[ 'content' ] );
		?>
        <header class="description-box">
            <h3><?php esc_html_e( 'Generate a Date & Time Picker Field', 'univet-addons' ); ?></h3>
            <p><?php esc_html_e( 'This tag generates a text input field with class "rs-datetimepicker".', 'univet-addons' ); ?></p>
        </header>

        <div class="control-box">
			<?php
			$tgg->print( 'field_type', array(
				'with_required'  => true,
				'select_options' => array( 'rs_datetimepicker' => __( 'Date & Time Picker', 'univet-addons' ) ),
			) );
			$tgg->print( 'field_name' );
			$tgg->print( 'class_attr' );
			$tgg->print( 'placeholder' );

			$this->print_extra_options_date( $tgg );
			$this->print_extra_options_time( $tgg );
			?>
        </div>

        <footer class="insert-box">
			<?php $tgg->print( 'insert_box_content' );
			$tgg->print( 'mail_tag_tip' ); ?>
        </footer>
		<?php
	}

	// --------------- Common Functions for date -----------------
	private function print_extra_options_date( $tgg ) {
		$extra_fields = [
			'mode'         => __( 'Mode', 'univet-addons' ),
			'date_format'  => __( 'Date Format', 'univet-addons' ),
			'min_date'     => __( 'Min Date', 'univet-addons' ),
			'max_date'     => __( 'Max Date', 'univet-addons' ),
			'default_date' => __( 'Default Date', 'univet-addons' ),
		];

		// Common date formats
		$date_formats = [
			'd-m-Y' => '21-09-2025 (d-m-Y)',
			'Y-m-d' => '2025-09-21 (Y-m-d)',
			'm/d/Y' => '09/21/2025 (m/d/Y)',
			'd/m/Y' => '21/09/2025 (d/m/Y)',
		];
		echo '<h4 class="rs-cf7-extender-control-title">' . esc_html__( 'Extra Options (Date):', 'univet-addons' ) . '</h4>';
		foreach ( $extra_fields as $key => $label ) {
			if ( $key === 'min_date' ) {
				$desc = 'DD-MM-YYYY (earliest date)';
				$type = 'date';
			} elseif ( $key === 'max_date' ) {
				$desc = 'DD-MM-YYYY (latest date)';
				$type = 'date';
			} elseif ( $key === 'default_date' ) {
				$desc = 'DD-MM-YYYY (default date)';
				$type = 'date';
			} else {
				$placeholder = '';
				$type        = 'text';
				$desc        = '';
			}
			?>
            <fieldset>
                <legend><?php echo esc_html( $label ); ?></legend>

				<?php if ( $key === 'mode' ): ?>
                    <select data-tag-part="option" data-tag-option="<?php echo esc_attr( $key ); ?>:">
                        <option value="single"><?php esc_html_e( 'Single', 'univet-addons' ); ?></option>
                        <option value="multiple"><?php esc_html_e( 'Multiple', 'univet-addons' ); ?></option>
                        <option value="range"><?php esc_html_e( 'Range', 'univet-addons' ); ?></option>
                    </select>
				<?php elseif ( $key === 'date_format' ): ?>
                    <select data-tag-part="option" data-tag-option="<?php echo esc_attr( $key ); ?>:">
						<?php foreach ( $date_formats as $format => $label_format ): ?>
                            <option value="<?php echo esc_attr( $format ); ?>"><?php echo esc_html( $label_format ); ?></option>
						<?php endforeach; ?>
                    </select>
				<?php else: ?>
                    <input type="<?php echo esc_attr( $type ); ?>" data-tag-part="option" data-tag-option="<?php echo esc_attr( $key ); ?>:" placeholder="<?php echo esc_attr( $placeholder ); ?>"/>
					<?php if ( $desc ) {
						echo '<p class="description">' . esc_html( $desc ) . '</p>';
					} ?>
				<?php endif; ?>
            </fieldset>
			<?php
		}
	}

	// --------------- Common Functions for time -----------------
	private function print_extra_options_time( $tgg ) {
		$extra_fields = [
			'format'       => __( 'Time Format', 'univet-addons' ),
			'interval'     => __( 'Interval (minutes)', 'univet-addons' ),
			'min_time'     => __( 'Min Time', 'univet-addons' ),
			'max_time'     => __( 'Max Time', 'univet-addons' ),
			'default_time' => __( 'Default Time', 'univet-addons' ),
			'start_time'   => __( 'Start Time', 'univet-addons' ),
		];

		// Time format options
		$time_formats = [
			'H:i'   => __( '24-hour (HH:mm)', 'univet-addons' ),
			'H:i:s' => __( '24-hour with seconds (HH:mm:ss)', 'univet-addons' ),
		];
		echo '<h4 class="rs-cf7-extender-control-title">' . esc_html__( 'Extra Options (Time):', 'univet-addons' ) . '</h4>';
		foreach ( $extra_fields as $key => $label ) {
			if ( $key === 'format' ) {
				$type = 'select';
				$desc = '(h:mm a) or (HH:mm:ss)';
			} elseif ( $key === 'interval' ) {
				$type = 'number';
				$desc = 'Step in minutes for the picker';
			} else {
				$type = 'time'; // HTML5 time input
				$desc = '';
			}
			?>
            <fieldset>
                <legend><?php echo esc_html( $label ); ?></legend>

				<?php if ( $type === 'select' ): ?>
                    <select data-tag-part="option" data-tag-option="<?php echo esc_attr( $key ); ?>:">
						<?php foreach ( $time_formats as $value => $label_format ): ?>
                            <option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label_format ); ?></option>
						<?php endforeach; ?>
                    </select>
					<?php if ( $desc ) {
						echo '<p class="description">' . esc_html( $desc ) . '</p>';
					} ?>
				<?php else: ?>
                    <input type="<?php echo esc_attr( $type ); ?>" data-tag-part="option" data-tag-option="<?php echo esc_attr( $key ); ?>:"/>
					<?php if ( $desc ) {
						echo '<p class="description">' . esc_html( $desc ) . '</p>';
					} ?>
				<?php endif; ?>
            </fieldset>
			<?php
		}
	}

	public function enqueue_admin_assets( $hook ) {
		if ( 'toplevel_page_wpcf7' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'rs-cf7-extender',
			RSADDONS_ASSETS . 'admin/css/cf7-extender.min.css',
			[],
			RSADDONS_VERSION
		);
	}
}