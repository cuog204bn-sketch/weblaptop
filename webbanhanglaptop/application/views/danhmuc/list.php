<div class="container">
    <div class="card">
        <div class="card-header">
            Danh Sách Danh Mục
        </div>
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
        <div class="card-body">
            <a href="<?php echo base_url('danhmuc/create') ?>" class="btn btn-primary">Thêm Danh Mục</a>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Danh Mục</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Mô Tả</th>
                        <th scope="col">Image</th>
                        <th scope="col">Tình Trạng</th>
                        <th scope="col">Quản Lý</th>
                    </tr>
                </thead>

                <?php
                foreach ($danhmucs as $key => $dmuc) {
                ?>
                <tr>
                    <th scope="row"><?php echo $key ?></th>
                    <td><?php echo $dmuc->title ?></td>
                    <td><?php echo $dmuc->slug ?></td>
                    <td><?php echo $dmuc->mota ?></td>
                    <td>
                        <img src="<?php echo base_url('uploads/danhmuc/' . $dmuc->image) ?>" alt="" width="150"
                            height="150">
                    </td>
                    <td>
                        <?php
                            if ($dmuc->status == 1) {
                                echo 'Hiển Thị';
                            } else {
                                echo 'Ẩn';
                            }

                            ?>
                    </td>
                    <td><a onclick="return confirm('Bạn chắc chắn muốn xóa cái này?')"
                            href="<?php echo base_url('danhmuc/delete/' . $dmuc->id) ?>" class="btn btn-danger">Xóa</a>
                        <a href="<?php echo base_url('danhmuc/edit/' . $dmuc->id) ?>" class="btn btn-warning">Sửa</a>
                    </td>
                </tr>
                <?php
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>