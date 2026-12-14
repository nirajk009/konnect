<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">
        <!-- Title -->
        <title><?php echo ucwords(!empty($this->page_title) ? $this->page_title : $this->config->item('project_name')); ?> - Admin</title>

        <!-- Favicon Icon -->
        <link rel="shortcut icon" href="<?php echo base_url(); ?>images/favicon.ico" type="image/x-icon">
        <link rel="icon" href="<?php echo base_url(); ?>images/favicon.ico" type="image/x-icon">
        <link rel="icon" href="<?php echo base_url(); ?>images/favicon.ico" type="image/icon">

        <!-- google font -->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700,900" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,600,700,900" rel="stylesheet">

        <!--JS -->
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>jquery-3.2.1.min.js"></script>
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>bootstrap.min.js"></script>
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>jquery.validate.min.js"></script>
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>jquery.blockUI.js"></script>
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>jquery.confirm.js"></script>
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>common.js"></script>
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>custom.js"></script>
        <!--CSS -->
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>bootstrap.min.css" type="text/css">
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>font-awesome.min.css" type="text/css">
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>dist.css" type="text/css">
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>responsive.css" type="text/css">
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>jquery.confirm.css" type="text/css">
        
        <!-- ADDED CSS AND JS FOR DATETIMEPICKER -->
        <script type="text/javascript" src="<?= $this->config->item('js_path') ?>jquery.datetimepicker.js"></script>
        <link rel="stylesheet" href="<?= $this->config->item('css_path') ?>jquery.datetimepicker.css" type="text/css">
    </head>
    <body>
        <div class="wrapper">
            