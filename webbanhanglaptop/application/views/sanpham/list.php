<div class="container">
    <div class="card">
        <div class="card-header">
            Danh Sách Sản Phẩm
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
            <a href="<?php echo base_url('sanpham/create') ?>" class="btn btn-primary">Thêm Sản Phẩm</a>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Tên Sản Phẩm</th>
                        <th scope="col">Giá</th>
                        <th scope="col">Số Lượng</th>
                        <th scope="col">Danh Mục</th>
                        <th scope="col">Thương Hiệu</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Mô Tả</th>
                        <th scope="col">Image</th>
                        <th scope="col">Tình Trạng</th>
                        <th scope="col">Quản Lý</th>
                    </tr>
                </thead>

                <?php
                foreach ($sanphams as $key => $sp) {
                ?>
                <tr>
                    <th scope="row"><?php echo $key ?></th>
                    <td><?php echo $sp->title ?></td>
                    <td><?php echo number_format($sp->price, 0, ',', '.') ?>VND</td>
                    <td><?php echo $sp->soluong ?></td>
                    <td><?php echo $sp->tendanhmuc ?></td>
                    <td><?php echo $sp->tenthuonghieu ?></td>
                    <td><?php echo $sp->slug ?></td>
                    <td><?php echo $sp->mota ?></td>
                    <td>
                        <img src="<?php echo base_url('uploads/sanpham/' . $sp->image) ?>" alt="" width="150"
                            height="150">
                    </td>
                    <td>
                        <?php
                            if ($sp->status == 1) {
                                echo 'Hiển Thị';
                            } else {
                                echo 'Ẩn';
                            }

                            ?>
                    </td>
                    <td><a onclick="return confirm('Bạn chắc chắn muốn xóa cái này?')"
                            href="<?php echo base_url('sanpham/delete/' . $sp->id) ?>" class="btn btn-danger">Xóa</a>
                        <a href="<?php echo base_url('sanpham/edit/' . $sp->id) ?>" class="btn btn-warning">Sửa</a>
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