<div class="container">
    <div class="card">
        <div class="card-header">
            Danh Sách Thương Hiệu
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
            <a href="<?php echo base_url('brand/create') ?>" class="btn btn-primary">Thêm Thương Hiệu</a>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Danh Mục Thương Hiệu</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Mô Tả</th>
                        <th scope="col">Image</th>
                        <th scope="col">Tình Trạng</th>
                        <th scope="col">Quản Lý</th>
                    </tr>
                </thead>

                <?php
                foreach ($brands as $key => $bra) {
                ?>
                    <tr>
                        <th scope="row"><?php echo $key ?></th>
                        <td><?php echo $bra->title ?></td>
                        <td><?php echo $bra->slug ?></td>
                        <td><?php echo $bra->mota ?></td>
                        <td>
                            <img src="<?php echo base_url('uploads/brand/' . $bra->image) ?>" alt="" width="150"
                                height="150">
                        </td>
                        <td>
                            <?php
                            if ($bra->status == 1) {
                                echo 'Hiển Thị';
                            } else {
                                echo 'Ẩn';
                            }

                            ?>
                        </td>
                        <td><a onclick="return confirm('Bạn chắc chắn muốn xóa cái này?')"
                                href="<?php echo base_url('brand/delete/' . $bra->id) ?>" class="btn btn-danger">Xóa</a>
                            <a href="<?php echo base_url('brand/edit/' . $bra->id) ?>" class="btn btn-warning">Sửa</a>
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