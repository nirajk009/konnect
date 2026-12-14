<?php 
/*
    @Description: header / footer common tamplate
    @Author: Samkit Kanadia
    @Date: 16-10-2017
   */

echo view('mail/include/header');  

//echo view('include/left');  
echo view($main_content);

echo view('mail/include/footer');  
