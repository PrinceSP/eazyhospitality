<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');
// API Endpoints
$config['api_url'] = $_ENV['API_URL'] ?? getenv('API_URL') ?: "https://admin.eazyproperty.co.id/api/v1/";
$config['api_img'] = $_ENV['API_IMG'] ?? getenv('API_IMG') ?: "https://admin.eazyproperty.co.id/images/project/";

// Security & API Keys
$config['google_maps_api_key'] = $_ENV['GOOGLE_MAPS_API_KEY'] ?? getenv('GOOGLE_MAPS_API_KEY') ?: "AIzaSyBf6UW-RlV6Hp8N0TN8-5vD_vsc1sM3z84";
$config['encryption_secret_key'] = $_ENV['ENCRYPTION_SECRET_KEY'] ?? getenv('ENCRYPTION_SECRET_KEY') ?: "ini rahasia aku kunci";
$config['encryption_secret_iv'] = $_ENV['ENCRYPTION_SECRET_IV'] ?? getenv('ENCRYPTION_SECRET_IV') ?: "dan ini rahasia aku iv";

// Feature Flags
// Set to false once the Anagata Villa booking API is fully ready
$config['villa_coming_soon'] = true;

