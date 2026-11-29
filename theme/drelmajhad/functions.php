<?php
/**
 * Thème Dr Amine El Majhad — chargeur des modules.
 */
defined( 'ABSPATH' ) || exit;

define( 'ELM_DIR', get_template_directory() );
define( 'ELM_URI', get_template_directory_uri() );
define( 'ELM_VER', (string) filemtime( ELM_DIR . '/style.css' ) );

foreach ( array( 'i18n', 'helpers', 'setup', 'customizer', 'security', 'polylang', 'schema' ) as $elm_module ) {
	require_once ELM_DIR . '/inc/' . $elm_module . '.php';
}
