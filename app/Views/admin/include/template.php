<?php 
echo view('admin/include/header');  
echo view('admin/include/left');  

if (!empty($main_content)) {
    echo view($main_content);  
}
echo view('admin/include/footer');  
if (!empty($footer_content)) {
    echo view($footer_content);
}