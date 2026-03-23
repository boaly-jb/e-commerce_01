<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ecommerce Website
  </title>
  <!-- Bootstrap css Link  -->
  <link rel="stylesheet" href="./assets/css/bootstrap.min.css">


  <!-- my Custome Css Link  -->
  <link rel="stylesheet" href="./assets/css/app.css" />
  <link rel="stylesheet" href="./assets/css/responsive" />
</head>

<body>
  <!-- Header Section End From Here  -->




  <!-- main Section Start From Here  -->

  <nav class="navbar navbar-expand-xl text-center  shadow-sm navStyle">
    <div class="container">
      <a class="navbar-brand myBrand" href="#">E-commerce</a>
      <!-- sm menu Three Dote Button  -->
      <button class="navbar-toggler d-xl-none " type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse sm-mt-4" id="navbarSupportedContent">

        <form class="d-flex mx-auto " role="search">
          <input class="form-control me-2 " type="search" placeholder="Search Your Product" aria-label="Search" />
          <button class="btn " type="submit">Search</button>
        </form>

        <ul class="navbar-nav   mb-lg-0 text-start">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Link</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Dropdown
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Action</a></li>
              <li><a class="dropdown-item" href="#">Another action</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="#">Something else here</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link disabled" aria-disabled="true">Disabled</a>
          </li>
        </ul>

      </div>
    </div>
  </nav>


  <section id="navBarBottom" class="navBarBottom">
    <div class="container">
      <div class="row menuContainer">
        <!-- This is menu Category   -->
        <div class="col-lg-3">
          <div class="dropdown">
            <button class="btn  dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              Dropdown button
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Action</a></li>
              <li><a class="dropdown-item" href="#">Another action</a></li>
              <li><a class="dropdown-item" href="#">Something else here</a></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-6"></div>
        <div class="col-lg-3"></div>
      </div>
    </div>
  </section>

  <!-- man section Start  -->
  <main>