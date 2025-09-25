<section>
    <div class="container">
        <div class="row">
            <div class="col-sm-3">
                <div class="left-sidebar">
                    <h2>Danh Mục</h2>
                    <div class="panel-group category-products" id="accordian">
                        <!--category-productsr-->

                        <?php foreach ($danhmucs as $key => $dmuc) { ?>


                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title"><a
                                            href="<?php echo base_url('danh-muc/' . $dmuc->id) ?>"><?php echo $dmuc->title; ?></a>
                                    </h4>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <!--/category-products-->

                    <div class=" brands_products">
                        <!--brands_products-->
                        <h2>Thương Hiệu</h2>
                        <div class="brands-name">
                            <ul class="nav nav-pills nav-stacked">
                                <?php foreach ($brand as $key => $bra) { ?>

                                    <li><a
                                            href="<?php echo base_url('thuong-hieu/' . $bra->id) ?>"><?php echo $bra->title ?></a>
                                    </li>
                                <?php
                                }
                                ?>
                            </ul>
                        </div>

                    </div>
                    <!--/brands_products-->

                    <div class="price-range">
                        <!--price-range-->
                        <h2>Price Range</h2>
                        <div class="well text-center">
                            <input type="text" class="span2" value="" data-slider-min="0" data-slider-max="600"
                                data-slider-step="5" data-slider-value="[250,450]" id="sl2"><br />
                            <b class="pull-left">$ 0</b> <b class="pull-right">$ 600</b>
                        </div>
                    </div>
                    <!--/price-range-->

                    <div class="shipping text-center">
                        <!--shipping-->
                        <img src="images/home/shipping.jpg" alt="" />
                    </div>
                    <!--/shipping-->

                </div>
            </div>

            <div class="col-sm-9 padding-right">
                <div class="features_items">
                    <!--features_items-->
                    <h2 class="title text-center"><?php echo $title ?></h2>
                    <?php foreach ($brand_sanpham as $key => $allsp) { ?>
                        <div class="col-sm-4">
                            <div class="product-image-wrapper">
                                <form action="<?php echo base_url('add-gio-hang') ?>" method="POST">

                                    <div class="single-products">

                                        <div class="productinfo text-center">
                                            <input type="hidden" value="<?php echo $allsp->id ?>" name="sp_id">
                                            <input type="hidden" value="1" name="slg">

                                            <img src="<?php echo base_url('uploads/sanpham/' . $allsp->image) ?>"
                                                alt="<?php echo $allsp->title ?>" />
                                            <h2><?php echo number_format($allsp->price, 0, ',', '.') ?>VND</h2>
                                            <p><?php echo $allsp->title ?></p>
                                            <a href="<?php echo base_url('san-pham/' . $allsp->id) ?>"
                                                class="btn btn-default add-to-cart"><i class="fa fa-eye"></i>Chi
                                                Tiết
                                            </a>
                                            <button type="submit" class="btn btn-fefault cart">
                                                <i class="fa fa-shopping-cart"></i>
                                                Thêm Vào Giỏ Hàng
                                            </button>
                                        </div>

                                    </div>
                                </form>
                                <div class="choose">
                                    <!-- <ul class="nav nav-pills nav-justified">
                                    <li><a href="#"><i class="fa fa-plus-square"></i>Add to wishlist</a></li>
                                    <li><a href="#"><i class="fa fa-plus-square"></i>Add to compare</a></li>
                                </ul> -->
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>

                </div>
                <!--features_items-->
            </div>
        </div>
    </div>
</section>