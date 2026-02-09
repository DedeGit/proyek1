<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Email extends CI_Controller {

  public function index(){
    $this->load->view('email');
  }

  public function send()
  {
    $this->load->library('email');
    $response = false;
    $mail = new CI_Email();
 
    // SMTP configuration
    $mail->protocol = 'smtp';
    $mail->smtp_host     = 'smtp.gmail.com';
    $mail->_smtp_authenticate = true;
    $mail->smtp_user = 'PatinAsma@gmail.com'; // user email
    $mail->smtp_pass = '123456789x@'; // password email
    $mail->smtp_crypto = 'ssl';
    $mail->smtp_port     = 465;

    $mail->from('PatinAsma@gmail.com', 'PATIN ASMA'); // user email
    $mail->reply_to('PatinAsma@gmail.com', ''); //user email

    // Add a recipient
    $mail->to('dfadillah45@gmail.com'); //email tujuan pengiriman email

    // Add a recipient
    $mail->to($this->input->post('email')); //email tujuan pengiriman email
 
    // Set email format to HTML
    $mail->set_mailtype('html');
 
    // Email body content

    $subjek = $this->input->post('subjek');
    $pesan = $this->input->post('pesan');
    $mailContent =  $this->load->view('content', array('pesan'=>$pesan), true); // Ambil isi file content.php dan masukan ke variabel $content
    $sendmail = array(

      'subjek'=>$subjek,
      'content'=>$mailContent,

    );
    // Send email
    if($this->email->send($sendmail )){
      echo 'Message could not be sent.';
      echo "<br /><a href='".base_url("index.php/Email")."'>Kembali ke Form</a>";
    }else{
      echo 'Message has been sent';
    }

    
  }

  public function send1(){
    $this->load->library('email');
    $email_penerima = $this->input->post('email_penerima');
    $subjek = $this->input->post('subjek');
    $pesan = $this->input->post('pesan');
    $attachment = $_FILES['attachment'];
    $content = $this->load->view('content', array('pesan'=>$pesan), true); // Ambil isi file content.php dan masukan ke variabel $content
    $sendmail = array(
      'email_penerima'=>$email_penerima,
      'subjek'=>$subjek,
      'content'=>$content,
      'attachment'=>$attachment
    );
    if(empty($attachment['name'])){ // Jika tanpa attachment
      $send = $this->email->send($sendmail); // Panggil fungsi send yang ada di librari Mailer
    }else{ // Jika dengan attachment
      $send = $this->email->send_with_attachment($sendmail); // Panggil fungsi send_with_attachment yang ada di librari Mailer
    }
    // echo "<b>".$send['status']."</b><br />";
    // echo $send['message'];
    echo "<br /><a href='".base_url("index.php/Email")."'>Kembali ke Form</a>";
  }
}