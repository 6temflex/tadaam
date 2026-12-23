<?php

/**
 * Fired during plugin activation
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/includes
 * @author     6tem9 <contact@6tem9.com>
 */
class Activator6tem9pcn
{

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate()
	{

		# Init adminstrator capabilities
	    $role = 'administrator';

	    $tabAllCapabilities = array(
			'6tem9_add_existing_user',
			'6tem9_advanced_admin_options',
			'6tem9_advanced_options',
			'6tem9_can_access_wp-admin',
			'6tem9_can_hide_admin_page',
			'6tem9_carousel',
			'6tem9_carousel_options',
			'6tem9_create_post_type',
			'6tem9_custom_admin_header',
			'6tem9_desc_keywords_seo',
			'6tem9_edit_theme_options_manage_menu',
			'6tem9_edit_theme_options_manage_customization',
			'6tem9_edit_theme_options_manage_widgets',
			'6tem9_favicon',
			'6tem9_manage_billing',
			'6tem9_manage_custom_roles',
			'6tem9_membership',
			'6tem9_menu',
			'6tem9_menu_location',
			'6tem9_private_area_access',
			'6tem9_reseller_info',
			'6tem9_sharing_bar',
			'6tem9_sidebar',
			'6tem9_smtp_settings',
			'6tem9_under_construction',
			'6tem9_update_post_type_options',
			'6tem9_website_manager',
			'assign_product_terms',
			'assign_shop_coupon_terms',
			'assign_shop_order_terms',
			'assign_shop_webhook_terms',
			'copy_posts',
			'delete_others_products',
			'delete_others_shop_coupons',
			'delete_others_shop_orders',
			'delete_others_shop_webhooks',
			'delete_private_products',
			'delete_private_shop_coupons',
			'delete_private_shop_orders',
			'delete_private_shop_webhooks',
			'delete_product',
			'delete_product_terms',
			'delete_products',
			'delete_published_products',
			'delete_published_shop_coupons',
			'delete_published_shop_orders',
			'delete_published_shop_webhooks',
			'delete_shop_coupon',
			'delete_shop_coupon_terms',
			'delete_shop_coupons',
			'delete_shop_order',
			'delete_shop_order_terms',
			'delete_shop_orders',
			'delete_shop_webhook',
			'delete_shop_webhook_terms',
			'delete_shop_webhooks',
			'edit-user',
			'edit_others_products',
			'edit_others_shop_coupons',
			'edit_others_shop_orders',
			'edit_others_shop_webhooks',
			'edit_private_products',
			'edit_private_shop_coupons',
			'edit_private_shop_orders',
			'edit_private_shop_webhooks',
			'edit_product',
			'edit_product_terms',
			'edit_products',
			'edit_published_products',
			'edit_published_shop_coupons',
			'edit_published_shop_orders',
			'edit_published_shop_webhooks',
			'edit_shop_coupon',
			'edit_shop_coupon_terms',
			'edit_shop_coupons',
			'edit_shop_order',
			'edit_shop_order_terms',
			'edit_shop_orders',
			'edit_shop_webhook',
			'edit_shop_webhook_terms',
			'edit_shop_webhooks',
			'edit_user',
			'gravityforms_create_form',
			'gravityforms_delete_entries',
			'gravityforms_delete_forms',
			'gravityforms_edit_entries',
			'gravityforms_edit_entry_notes',
			'gravityforms_edit_forms',
			'gravityforms_edit_settings',
			'gravityforms_export_entries',
			'gravityforms_preview_forms',
			'gravityforms_uninstall',
			'gravityforms_view_addons',
			'gravityforms_view_entries',
			'gravityforms_view_entry_notes',
			'gravityforms_view_settings',
			'gravityforms_view_updates',
			'manage_bookings',
			'manage_product_terms',
			'manage_shop_coupon_terms',
			'manage_shop_order_terms',
			'manage_shop_webhook_terms',
			'manage_woocommerce',
			'publish_products',
			'publish_shop_coupons',
			'publish_shop_orders',
			'publish_shop_webhooks',
			'read_private_products',
			'read_private_shop_coupons',
			'read_private_shop_orders',
			'read_private_shop_webhooks',
			'read_product',
			'read_shop_coupon',
			'read_shop_order',
			'read_shop_webhook',
			'ure_create_capabilities',
			'ure_create_roles',
			'ure_delete_capabilities',
			'ure_delete_roles',
			'ure_edit_roles Aide',
			'ure_manage_options',
			'ure_reset_roles',
			'view_all_aryo_activity_log',
			'view_woocommerce_reports',
			'wpseo_bulk_edit',
			'wysija_config',
			'wysija_newsletters',
			'wysija_stats_dashboard',
			'wysija_style_tab',
			'wysija_subscribers',
			'wysija_theme_tab',
			'woo-poly-integration'
	    );
		
		foreach ( $tabAllCapabilities as $cap )
			fAjouterCap( 'administrator', $cap );

		# Init editor capabilities
		$role = 'editor';

	    $tabAllCapabilities = array(
	    	'6tem9_can_access_wp-admin',
			'delete_posts',
			'edit_posts',
			'delete_published_posts',
			'publish_posts',
			'upload_files',
			'edit_published_posts',
			'unfiltered_html',
			'read_private_pages',
			'edit_private_pages',
			'delete_private_pages',
			'read_private_posts',
			'edit_private_posts',
			'delete_private_posts',
			'delete_others_posts',
			'delete_others_pages',
			'delete_pages',
			'publish_pages',
			'edit_published_pages',
			'edit_others_pages',
			'edit_pages',
			'edit_others_posts',
			'manage_links',
			'manage_categories',
			'moderate_comments',
			'assign_shop_coupon_terms',
			'assign_shop_order_terms',
			'assign_shop_webhook_terms',
			'copy_posts',
			'delete_others_products',
			'delete_others_shop_coupons',
			'delete_others_shop_orders',
			'delete_others_shop_webhooks',
			'delete_private_products',
			'delete_private_shop_coupons',
			'delete_private_shop_orders',
			'delete_private_shop_webhooks',
			'delete_product',
			'delete_product_terms',
			'delete_products',
			'delete_published_products',
			'delete_published_shop_coupons',
			'delete_published_shop_orders',
			'delete_published_shop_webhooks',
			'delete_shop_coupon',
			'delete_shop_coupon_terms',
			'delete_shop_coupons',
			'delete_shop_order',
			'delete_shop_order_terms',
			'delete_shop_orders',
			'delete_shop_webhook',
			'delete_shop_webhook_terms',
			'delete_shop_webhooks',
			'edit-user',
			'edit_others_products',
			'edit_others_shop_coupons',
			'edit_others_shop_orders',
			'edit_others_shop_webhooks',
			'edit_private_products',
			'edit_private_shop_coupons',
			'edit_private_shop_orders',
			'edit_private_shop_webhooks',
			'edit_product',
			'edit_product_terms',
			'edit_products',
			'edit_published_products',
			'edit_published_shop_coupons',
			'edit_published_shop_orders',
			'edit_published_shop_webhooks',
			'edit_shop_coupon',
			'edit_shop_coupon_terms',
			'edit_shop_coupons',
			'edit_shop_order',
			'edit_shop_order_terms',
			'edit_shop_orders',
			'edit_shop_webhook',
			'edit_shop_webhook_terms',
			'edit_shop_webhooks',
			'edit_user',
			// 'manage_options',
			'manage_product_terms',
			'manage_shop_coupon_terms',
			'manage_shop_order_terms',
			'manage_shop_webhook_terms',
			'manage_woocommerce',
			'publish_products',
			'publish_shop_coupons',
			'publish_shop_orders',
			'publish_shop_webhooks',
			'read_private_products',
			'read_private_shop_coupons',
			'read_private_shop_orders',
			'read_private_shop_webhooks',
			'read_product',
			'read_shop_coupon',
			'read_shop_order',
			'read_shop_webhook',
			'wysija_config',
			'wysija_newsletters',
			'wysija_stats_dashboard',
			'wysija_style_tab',
			'wysija_subscribers',
			'wysija_theme_tab'
		);

		foreach ( $tabAllCapabilities as $cap )
			fAjouterCap( 'editor', $cap );
		    
	}

}
