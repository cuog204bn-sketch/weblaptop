<div class="container">
    <div class="card">
        <div class="card-header">
            Sửa Sản Phẩm
        </div>

        <div class="card-body">
            <a href="<?php echo base_url('sanpham/list') ?>" class="btn btn-success">Danh Sách Sản Phẩm</a>
            <a href="<?php echo base_url('sanpham/create') ?>" class="btn btn-success">Thêm Sản Phẩm</a>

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

            <form action="<?php echo base_url('sanpham/update/' . $sanphams->id) ?>" method="POST"
                enctype="multipart/form-data">
                <div class="form-group">
                    <label for="exampleInputEmail1">Tên Sản Phẩm</label>
                    <input type="text" name="title" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" value="<?php echo $sanphams->title ?>">
                    <?php echo '<span class="text text-danger">' . form_error('title') . '</span>' ?>

                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Giá</label>
                    <input type="text" name="price" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" value="<?php echo $sanphams->price ?>">
                    <?php echo '<span class="text text-danger">' . form_error('price') . '</span>' ?>

                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Số Lượng</label>
                    <input type="text" name="soluong" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" value="<?php echo $sanphams->soluong ?>">
                    <?php echo '<span class="text text-danger">' . form_error('soluong') . '</span>' ?>

                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Slug</label>
                    <input type="text" name="slug" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp" value="<?php echo $sanphams->slug ?>">
                    <?php echo '<span class="text text-danger">' . form_error('slug') . '</span>' ?>

                </div>
                <div class="form-group">
                    <label for="exampleInputPassword1">Mô Tả</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" name="mota"
                        value="<?php echo $sanphams->mota ?>">
                    <?php echo '<span class="text text-danger">' . form_error('mota') . '</span>' ?>

                </div>
                <div class="form-group">
                    <label for="exampleInputPassword1">Hình Ảnh</label>
                    <input type="file" class="form-control-file" id="exampleInputPassword1" name="image"
                        value="<?php echo $sanphams->image ?>">
                    <img src="<?php echo base_url('uploads/sanpham/' . $sanphams->image) ?>" alt="" width="150"
                        height="150">
                    <small><?php if (isset($error)) {
                                echo $error;
                            } ?></small>
                </div>
                <div class="form-group">
                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Danh Mục</label>
                        <select class="form-control" id="exampleFormControlSelect1" name="danhmuc_id">
                            <?php foreach ($danhmucs as $key => $dmuc) { ?>
                            <option <?php echo $dmuc->id == $sanphams->danhmuc_id ? 'selected' : '' ?>
                                value="<?php echo $dmuc->id ?>"><?php echo $dmuc->title ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Thương Hiệu</label>
                        <select class="form-control" id="exampleFormControlSelect1" name="brand_id">
                            <?php foreach ($brands as $key => $bra) { ?>
                            <option <?php echo $bra->id == $sanphams->brand_id ? 'selected' : '' ?>
                                value="<?php echo $bra->id ?>"><?php echo $bra->title ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Tình Trạng</label>
                        <select class="form-control" id="exampleFormControlSelect1" name="status">
                            <?php

                            if ($sanphams->status == 1) {
                            ?>
                            <option selected value="1">Hiển Thị</option>
                            <option value="0">Ẩn</option>
                            <?php
                            } else {
                            ?>
                            <option value="1">Hiển Thị</option>
                            <option selected value="0">Ẩn</option>
                            <?php
                            }
                            ?>

                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Cập Nhật</button>
            </form>

        </div>
    </div>
</div>