<section id="cart_items">
    <div class="container">
        <div class="breadcrumbs">
            <ol class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">CheckOut</li>
            </ol>
        </div>
        <div class="table-responsive cart_info">
            <?php
            if ($this->cart->contents()) {
            ?>
                <table class="table table-condensed">
                    <thead>
                        <tr class="cart_menu">
                            <td class="description">Image</td>
                            <td class="image">Item</td>
                            <td class="price">Giá</td>
                            <td class="quantity">Số Lượng</td>
                            <td class="total">Tổng</td>
                            <td></td>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $subtotal = 0;
                        $total = 0;
                        foreach ($this->cart->contents() as $items) {
                            $subtotal = $items['qty'] * $items['price'];
                            $total += $subtotal;

                        ?>

                            <tr>
                                <td class="cart_product">
                                    <a href=""><img
                                            src="<?php echo base_url('uploads/sanpham/' . $items['options']['image']) ?>"
                                            width="150" height="150" alt="<?php echo $items['name'] ?>"></a>
                                </td>
                                <td class="cart_description">
                                    <h4><a href=""><?php echo $items['name'] ?></a></h4>
                                </td>
                                <td class="cart_price">
                                    <p><?php echo number_format($items['price'], 0, ',', '.') ?>VND</p>
                                </td>
                                <td class="cart_quantity">
                                    <form action="<?php echo base_url('update-cart-item') ?>" method="POST">

                                        <div class="cart_quantity_button">
                                            <input type="hidden" name="rowid" value="<?php echo $items['rowid'] ?>">
                                            <!-- <a class="cart_quantity_up" href=""> + </a> -->
                                            <input class="cart_quantity_input" type="number" min="1" name="quantity"
                                                value="<?php echo $items['qty'] ?>" autocomplete="off" size="2"><br><br>
                                            <!-- <a class="cart_quantity_down" href=""> - </a> -->
                                            <input type="submit" name="capnhat" class="btn btn-primary" value="Cập Nhật">

                                            </input>
                                        </div>
                                    </form>
                                </td>
                                <td class="cart_total">
                                    <p class="cart_total_price"><?php echo number_format($subtotal, 0, ',', '.') ?>VND</p>
                                </td>

                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="5"><b>Tổng Tiền :</b>
                                <p class="cart_total_price" q>
                                    <?php echo number_format($total, 0, ',', '.') ?>VND</p>

                            </td>
                            </td>
                        </tr>

                    </tbody>
                </table>
            <?php
            } else {
                echo '<span class="text text-danger">Giỏ Hàng Của Bạn Trống Hãy Thêm Sản Phẩm Vào</span>';
            }
            ?>
        </div>
        <section>
            <!--form-->
            <div class="container">
                <div class="row">
                    <div class="col-sm-10 col-sm-offset-1">
                        <div class="login-form">
                            <!--login form-->
                            <h2>Điền Thông Tin Thanh Toán</h2>
                            <?php
                            if ($this->session->flashdata('success')) {
                            ?>
                                <div class="alert alert-success">
                                    <?php echo $this->session->flashdata('success') ?>
                                </div>
                            <?php
                            } elseif ($this->session->flashdata('error')) {

                            ?>
                                <div class="alert alert-danger">
                                    <?php echo $this->session->flashdata('error') ?>
                                </div>
                            <?php
                            }

                            ?>

                            <form action="<?php echo base_url('confirm-checkout') ?>"
                                onsubmit="return confirm('Xác Nhận Đặt Hàng ?')" method="POST">
                                <label for="">Name</label>
                                <?php echo form_error('name'); ?>
                                <input type="text" placeholder="Name" name="name" />
                                <label for="">Địa Chỉ</label>
                                <?php echo form_error('address'); ?>
                                <input type="text" placeholder="Địa Chỉ" name="address" />
                                <label for="">Số Điện Thoại</label>
                                <?php echo form_error('phone'); ?>
                                <input type="text" placeholder="Số Điện Thoại" name="phone" />
                                <label for="">Email</label>
                                <?php echo form_error('email'); ?>
                                <input type="text" placeholder="Email" name="email" />
                                <label for="">Hình Thức Thanh Toán</label>
                                <select name="hinhthucthanhtoan" id="">
                                    <option value="cod">COD</option>
                                    <option value="vnpay">VNPAY</option>
                                </select>

                                <button type="submit" class="btn btn-default">Xác Nhận</button>
                            </form>
                        </div>
                        <!--/login form-->
                    </div>


                </div>
            </div>
        </section>
        <!--/form-->

    </div>
</section>
<!--/#cart_items-->