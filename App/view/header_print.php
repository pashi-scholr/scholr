
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="Hugo 0.88.1">
    <title><?php echo $pageTitle;?></title>

    <link rel="icon" href="">
    <link rel="canonical" href="https://getbootstrap.com/docs/5.1/examples/dashboard/">

	

    <!-- Datatables CSS -->
	<link href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css" rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.css rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.foundation.css rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.foundation.min.css rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.jqueryui.css rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.jqueryui.min.css rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.semanticui.css rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.semanticui.min.css rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/common.scss rel="stylesheet" />
	<link href="https://cdn.datatables.net/buttons/1.7.1/css/mixins.scss rel="stylesheet" />
	
	
    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="<?php //echo url_for('assets/css/main.css');?>" rel="stylesheet">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

  </head>
  <body>
<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow d-print-none" data-abc="true">
<a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 d-none d-md-block" href=""></a>
<a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 d-md-none" href=""><?php echo 'Scholr';?></a>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="navbar-nav">
    <div class="nav-items text-nowrap">
      <a class="nav-link px-3" href=""><i class="bi bi-box-arrow-right"></i> Sign out</a>
    </div>
  </div>
</header>
<div class="container-fluid">
  <div class="row">
