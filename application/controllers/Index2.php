<?php
class Index2 extends CI_Controller{

    function indexweb()
    {
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->view('/web/index2');
    }



}