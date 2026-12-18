<?php
defined('BASEPATH') or exit('No direct script access allowed');

// API Endpoints
$config['api_url'] = $_ENV['API_URL'] ?? getenv('API_URL') ?: 'https://admin.eazyproperty.co.id/api/v1/';
$config['api_img'] = $_ENV['API_IMG'] ?? getenv('API_IMG') ?: 'https://admin.eazyproperty.co.id/images/project/';

// Third-Party & Security Keys (must be configured via environment / .env — no hardcoded secrets)
$config['google_maps_api_key'] = $_ENV['GOOGLE_MAPS_API_KEY'] ?? getenv('GOOGLE_MAPS_API_KEY') ?: '';
$config['encryption_secret_key'] = $_ENV['ENCRYPTION_SECRET_KEY'] ?? getenv('ENCRYPTION_SECRET_KEY') ?: '';
$config['encryption_secret_iv'] = $_ENV['ENCRYPTION_SECRET_IV'] ?? getenv('ENCRYPTION_SECRET_IV') ?: '';
