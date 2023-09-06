<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{

		$api_url = $this->config->item('api_url');

		$url = $api_url."booking/get_project";
//		$data_string = array("email" => '3578225603640001', "password" => 'password');

		$ch=curl_init($url);

		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
		curl_setopt($ch, CURLOPT_POST, 0);
//		curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

		$resultJson = curl_exec($ch);
		$httpCode = curl_getinfo($ch);
		curl_close($ch);

		$resultArray = json_decode($resultJson);
		$datares = $resultArray->data;
/*		$projectid = $this->uri->segment('3');

		$project_data = "";
		for ($i=0; $i < count($datares); $i++)
		{
			if($datares[$i]->id == $projectid)
			{
				$project_data = $datares[$i];
			}
		}*/
		$data['project'] = $datares;

//		print "<pre>";	print_r($datares);	print "</pre>"; die();

		$data['content'] = $this->load->view("view_home", $data, TRUE);
		$this->load->view("template", $data);


	}
}
