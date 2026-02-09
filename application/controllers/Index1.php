<?php
class Index1 extends CI_Controller{

    function indexweb()
    {
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->view('/web/index1');
    }



}