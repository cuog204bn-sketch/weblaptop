<div class="container">
    <div class="card">
        <div class="card-header">
            Thêm
        </div>

        <div class="card-body">
            <a href="<?php echo base_url('brand/list') ?>" class="btn btn-success">Danh Sách Thương Hiệu</a>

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

            <form action="<?php echo base_url('brand/store') ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="exampleInputEmail1">Danh Mục Thương Hiệu</label>
                    <input type="text" name="title" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp">
                    <?php echo '<span class="text text-danger">' . form_error('title') . '</span>' ?>

                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Slug</label>
                    <input type="text" name="slug" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp">
                    <?php echo '<span class="text text-danger">' . form_error('slug') . '</span>' ?>

                </div>
                <div class="form-group">
                    <label for="exampleInputPassword1">Mô Tả</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" name="mota">
                    <?php echo '<span class="text text-danger">' . form_error('mota') . '</span>' ?>

                </div>
                <div class="form-group">
                    <label for="exampleInputPassword1">Hình Ảnh</label>
                    <input type="file" class="form-control-file" id="exampleInputPassword1" name="image">
                    <small><?php if (isset($error)) {
                                echo $error;
                            } ?></small>
                </div>
                <div class="form-group">
                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Tình Trạng</label>
                        <select class="form-control" id="exampleFormControlSelect1" name="status">
                            <option value="1">Hiển Thị</option>
                            <option value="0">Ẩn</option>

                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Add</button>
            </form>

        </div>
    </div>
</div>