@extends('layouts.main')
@section('title', 'Features')
@section('slider')
    <!--Main Slider Start-->
    <div class="inner-banner-header wf100">
        <h1 data-generated="Shop Online">Shop Online</h1>
        <div class="gt-breadcrumbs">
            <ul>
                <li> <a href="#" class="active"> <i class="fas fa-home"></i> Home </a> </li>
                <li> <a href="#"> Features </a> </li>
                <li> <a href="#"> Shop </a> </li>
                <li> <a href="#"> products Style One</a></li>
            </ul>
        </div>
    </div>
    <!--Main Slider Start-->
@endsection

@section('content')
    <!--Main Content Start-->
    <div class="main-content innerpagebg wf100">
        <!--Product Page Start-->
        <div class="shop wf100 p80">
            <!--Banners Start-->
            <div class="shop-banners">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-6"><img src="images/adbanner7.jpg" alt=""></div>
                        <div class="col-sm-6"><img src="images/adbanner8.jpg" alt=""></div>
                    </div>
                </div>
            </div>
            <!--Banners End-->
            <!--Products Filter Start-->
            <div class="shop-products shop-filter">
                <div class="container">
                    <div class="row mb-30">
                        <div class="col-sm-8">
                            <ul>
                                <li><strong>View By:</strong></li>
                                <li><a href="#"><i class="fas fa-th"></i></a> <a href="#"><i
                                            class="fas fa-th-list"></i></a> </li>
                                <li>Showing 1-8 of 20 Results</li>
                            </ul>
                        </div>
                        <div class="col-sm-4">
                            <div class="sorting">
                                <i class="fas fa-angle-down"></i>
                                <select name="orderby" class="orderby">
                                    <option value="popularity" selected="selected">Sort by popularity</option>
                                    <option value="rating">Sort by average rating</option>
                                    <option value="date">Sort by latest</option>
                                    <option value="price">Sort by price: low to high</option>
                                    <option value="price-desc">Sort by price: high to low</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <!--Product Start-->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="pro-box">
                                <div class="pro-thumb"> <a href="#"><i class="fas fa-link"></i></a> <img
                                        src="images/pro1.jpg" alt=""> </div>
                                <div class="pro-txt">
                                    <h4> <a href="#">Sports Team T-Shirt</a> </h4>
                                    <p class="price"> <del>£20.00</del> <strong>£17.50</strong> </p>
                                    <a href="#" class="add2cart">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        <!--Product End-->
                        <!--Product Start-->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="pro-box">
                                <div class="pro-thumb"> <a href="#"><i class="fas fa-link"></i></a> <img
                                        src="images/pro2.jpg" alt=""> </div>
                                <div class="pro-txt">
                                    <h4> <a href="#">Soccer Gloves</a> </h4>
                                    <p class="price"> <del>£20.00</del> <strong>£17.50</strong> </p>
                                    <a href="#" class="add2cart">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        <!--Product End-->
                        <!--Product Start-->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="pro-box">
                                <div class="pro-thumb"> <a href="#"><i class="fas fa-link"></i></a> <img
                                        src="images/pro3.jpg" alt=""> </div>
                                <div class="pro-txt">
                                    <h4> <a href="#">Practice T-Shirt</a> </h4>
                                    <p class="price"> <del>£20.00</del> <strong>£17.50</strong> </p>
                                    <a href="#" class="add2cart">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        <!--Product End-->
                        <!--Product Start-->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="pro-box">
                                <div class="pro-thumb"> <a href="#"><i class="fas fa-link"></i></a> <img
                                        src="images/pro4.jpg" alt=""> </div>
                                <div class="pro-txt">
                                    <h4> <a href="#">Sports Shoes</a> </h4>
                                    <p class="price"> <del>£20.00</del> <strong>£17.50</strong> </p>
                                    <a href="#" class="add2cart">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        <!--Product End-->
                        <!--Product Start-->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="pro-box">
                                <div class="pro-thumb"> <a href="#"><i class="fas fa-link"></i></a> <img
                                        src="images/pro5.jpg" alt=""> </div>
                                <div class="pro-txt">
                                    <h4> <a href="#">Sports Team T-Shirt</a> </h4>
                                    <p class="price"> <del>£20.00</del> <strong>£17.50</strong> </p>
                                    <a href="#" class="add2cart">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        <!--Product End-->
                        <!--Product Start-->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="pro-box">
                                <div class="pro-thumb"> <a href="#"><i class="fas fa-link"></i></a> <img
                                        src="images/pro6.jpg" alt=""> </div>
                                <div class="pro-txt">
                                    <h4> <a href="#">Soccer Gloves</a> </h4>
                                    <p class="price"> <del>£20.00</del> <strong>£17.50</strong> </p>
                                    <a href="#" class="add2cart">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        <!--Product End-->
                        <!--Product Start-->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="pro-box">
                                <div class="pro-thumb"> <a href="#"><i class="fas fa-link"></i></a> <img
                                        src="images/pro7.jpg" alt=""> </div>
                                <div class="pro-txt">
                                    <h4> <a href="#">Practice T-Shirt</a> </h4>
                                    <p class="price"> <del>£20.00</del> <strong>£17.50</strong> </p>
                                    <a href="#" class="add2cart">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        <!--Product End-->
                        <!--Product Start-->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="pro-box">
                                <div class="pro-thumb">
                                    <span class="sale-tag">Sale</span>
                                    <a href="#"><i class="fas fa-link"></i></a> <img src="images/pro8.jpg"
                                        alt="">
                                </div>
                                <div class="pro-txt">
                                    <h4> <a href="#">Sports Shoes</a> </h4>
                                    <p class="price"> <del>£20.00</del> <strong>£17.50</strong> </p>
                                    <a href="#" class="add2cart">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                        <!--Product End-->
                    </div>
                    <div class="row">
                        <div class="gt-pagination">
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item"> <a class="page-link" href="#" tabindex="-1"
                                            aria-disabled="true"><i class="fas fa-angle-left"></i></a> </li>
                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item active"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"> <a class="page-link" href="#"><i
                                                class="fas fa-angle-right"></i></a> </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <!--Products Filter End-->
        </div>
        <!--Product Page End-->
    </div>
    <!--Main Content End-->
@endsection
