<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Article extends CI_Controller {
	public function index()
	{
		$api_url = $this->config->item('api_url');
		$url = $api_url."booking/get_project";
		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($ch, CURLOPT_POST, 0);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray = json_decode($resultJson);
		$datares = $resultArray->data;
		$data['project'] = $datares;
		$data['content'] = $this->load->view("view_article", $data, TRUE);
		$this->load->view("template", $data);
		$this->session->set_userdata('previous_page', $_SERVER['HTTP_REFERER']);
	}
}
