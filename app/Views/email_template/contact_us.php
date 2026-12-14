<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>
  <?= $this->config->item('sitename'); ?>
  </title>
</head>
<body>
  <div style="width:90%; height:auto; float:left; border:1px solid #27aae1;">
    <div style="width:100%; height:auto; float:left;  border-bottom:1px solid #27aae1;">
      <div style="width:100%; height:auto; float:left;margin:10px; color:#27aae1; font-weight:bold;"> <img width="150px" src="<?php echo $this->config->item('front_img_path').'logo.png' ?>"/> </div>
    </div >
   
    <div style="width:100%; height:auto; float:left;">
      <div style="font-family:Verdana, Geneva, sans-serif; font-size:14px; color:#333; line-height:25px; margin:10px;">
        <p>
          New Inquiry Added.
          <table width="40%" style="font-family:Verdana, Geneva, sans-serif; font-size:14px; color:#333;"> 
            <tr>
              <td colspan="2" style="font-family:Verdana, Geneva, sans-serif; font-size:14px; color:#333;">Inquiry informations are below, </td>
            </tr>
            <tr>
              <td>Name : </td>
              <td><?= !empty($userData['name']) ? $userData['name'] : ''  ?> </td>
            </tr>
            <tr>
              <td>Email : </td>
              <td><?= !empty($userData['email']) ? $userData['email'] : ''  ?> </td>
            </tr>
            <tr>
              <td>Phone : </td>
              <td><?= !empty($userData['phone']) ? $userData['phone'] : ''  ?> </td>
            </tr>
            <tr>
              <td>Subject : </td>
              <td><?= !empty($userData['subject']) ? $userData['subject'] : ''  ?> </td>
            </tr>
            <tr>
              <td>Message : </td>
              <td><?= !empty($userData['message']) ? $userData['message'] : ''  ?> </td>
            </tr>
          </table>
        </p>
        
      </div>
    </div>
    <div style="width:100%; height:auto; float:left; background:#27aae1;">
      <div style="font-family:Verdana, Geneva, sans-serif; font-size:14px; color:#fff; font-weight:bold; width:100%; height:auto; line-height:20px;margin:10px;"> Thank you,<br />
        <?= $this->config->item('sitename'); ?>
        <br />
      </div>
    </div >
  </div>
</body>
</html>
